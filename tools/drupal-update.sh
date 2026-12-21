#!/bin/sh
# Drupal セキュリティ更新スクリプト（さくらレンタルサーバ用）
#
# 使い方:
#   ./drupal-update.sh dx1     … lastfort.jp を更新
#   ./drupal-update.sh cx1     … cx1.lastfort.jp を更新
#   ./drupal-update.sh bbs     … bbs.lastfort.jp を更新
#   ./drupal-update.sh all     … 3サイト全部を順に更新
#   ./drupal-update.sh dx1 --check   … 確認だけ（更新しない）
#
# やること（サイトごと）:
#   1. 現在のバージョンと更新可否を確認
#   2. DBとcomposer.json/lockのバックアップ（日時付き）
#   3. メンテナンスモード有効化（Drushがあるサイト）
#   4. composer update（drupal/core-recommended 等のコア関連）
#   5. updatedb → キャッシュ再構築 → メンテナンスモード解除
#   6. トップページが200か確認
#
# 依存関係エラーで失敗した場合は、そのサイトは元の状態に戻ります
# （composerが自動でrevertします）。エラーメッセージを会長に見せてください。

set -u

BASE="$HOME/www"
PHP="/usr/local/php/8.3/bin/php"
[ -x "$PHP" ] || PHP="$(command -v php)"
COMPOSER="$HOME/bin/composer"
[ -x "$COMPOSER" ] || COMPOSER="$(command -v composer)"

site_dir() {
  case "$1" in
    dx1) echo "$BASE/lastfort_hp_dx1" ;;
    cx1) echo "$BASE/lastfort_hp_cx1" ;;
    bbs) echo "$BASE/lastfort_hp_bbs" ;;
    *)   echo "" ;;
  esac
}

site_url() {
  case "$1" in
    dx1) echo "https://lastfort.jp/" ;;
    cx1) echo "https://cx1.lastfort.jp/" ;;
    bbs) echo "https://bbs.lastfort.jp/" ;;
  esac
}

core_version() {
  grep -A1 '"name": "drupal/core"' composer.lock 2>/dev/null \
    | grep '"version"' | head -1 | sed 's/.*: *"//; s/".*//'
}

update_site() {
  name="$1"; check_only="${2:-}"
  dir="$(site_dir "$name")"
  if [ -z "$dir" ] || [ ! -d "$dir" ]; then
    echo "[$name] サイトが見つかりません: $dir"
    return 1
  fi
  cd "$dir" || return 1
  ts="$(date +%Y%m%d-%H%M)"

  echo "========================================"
  echo "[$name] $dir"
  echo "[$name] 現在のDrupal core: $(core_version)"

  if [ "$check_only" = "--check" ]; then
    echo "[$name] 更新可能なパッケージ（drupal/core関連）:"
    "$PHP" "$COMPOSER" outdated 'drupal/core*' 2>/dev/null || true
    return 0
  fi

  # --- バックアップ ---
  echo "[$name] バックアップ中..."
  cp composer.json "composer.json.bak-$ts"
  cp composer.lock "composer.lock.bak-$ts"
  if [ -x ./vendor/bin/drush ]; then
    ./vendor/bin/drush sql:dump --gzip --result-file="db-backup-$ts-pre-update.sql" \
      && echo "[$name] DBバックアップ: db-backup-$ts-pre-update.sql.gz"
  else
    echo "[$name] DrushがないためDBバックアップはスキップ（管理画面で確認してください）"
  fi

  # --- メンテナンスモード ---
  if [ -x ./vendor/bin/drush ]; then
    ./vendor/bin/drush state:set system.maintenance_mode 1 >/dev/null 2>&1
    echo "[$name] メンテナンスモード有効化"
  fi

  # --- 更新 ---
  echo "[$name] composer require（11.5系の最新）実行中..."
  # coreはバージョン固定されていることがあるため、^11.5 で明示指定する
  # （12系へは上がらない。PHP 8.5が必要なため）
  if ! "$PHP" "$COMPOSER" require \
      'drupal/core-recommended:^11.5' \
      'drupal/core-composer-scaffold:^11.5' \
      'drupal/core-project-message:^11.5' \
      --with-all-dependencies; then
    echo "[$name] 更新に失敗しました。composer.json/lockは元に戻っています。"
    if [ -x ./vendor/bin/drush ]; then
      ./vendor/bin/drush state:set system.maintenance_mode 0 >/dev/null 2>&1
      ./vendor/bin/drush cache:rebuild >/dev/null 2>&1
    fi
    return 1
  fi

  # --- DB更新とキャッシュ ---
  if [ -x ./vendor/bin/drush ]; then
    ./vendor/bin/drush updatedb -y
    ./vendor/bin/drush cache:rebuild
    ./vendor/bin/drush state:set system.maintenance_mode 0 >/dev/null 2>&1
    echo "[$name] メンテナンスモード解除"
  elif [ -x ./vendor/bin/dr ]; then
    ./vendor/bin/dr cache:rebuild 2>/dev/null || true
    echo "[$name] updatedbは未実行です。管理画面のステータスレポートで確認してください"
  fi

  echo "[$name] 更新後のDrupal core: $(core_version)"

  # --- 表示確認 ---
  url="$(site_url "$name")"
  code="$(curl -s -o /dev/null -w '%{http_code}' "$url")"
  echo "[$name] $url → HTTP $code"
  [ "$code" = "200" ] && echo "[$name] 完了" || echo "[$name] 警告: 200ではありません。確認してください"
}

case "${1:-}" in
  dx1|cx1|bbs)
    update_site "$1" "${2:-}"
    ;;
  all)
    for s in dx1 cx1 bbs; do
      update_site "$s" "${2:-}" || echo "[$s] 失敗したため次へ進みます"
    done
    ;;
  *)
    echo "使い方: $0 {dx1|cx1|bbs|all} [--check]"
    exit 1
    ;;
esac
