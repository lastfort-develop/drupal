#!/bin/sh
# Drupal scaffold が web/.htaccess を標準版で上書きしたときに、
# セキュリティヘッダーブロックだけを再追加する（冪等）。
# composer.json の post-install-cmd / post-update-cmd から自動実行される。
set -u
cd "$(dirname "$0")/.." || exit 0
f="web/.htaccess"
if [ ! -f "$f" ]; then
  echo "ensure-security-headers: $f がないためスキップ" >&2
  exit 0
fi
need_hsts=1; need_ref=1
grep -q 'Strict-Transport-Security' "$f" && need_hsts=0
grep -q 'Referrer-Policy' "$f" && need_ref=0
if [ "$need_hsts" = 0 ] && [ "$need_ref" = 0 ]; then
  exit 0
fi
{
  echo ""
  echo "# Security headers (added 2026-12-22; auto-restored by scripts/ensure-security-headers.sh)"
  echo "<IfModule mod_headers.c>"
  [ "$need_hsts" = 1 ] && echo '  Header always set Strict-Transport-Security "max-age=31536000; includeSubDomains"'
  [ "$need_ref" = 1 ] && echo '  Header always set Referrer-Policy "strict-origin-when-cross-origin"'
  echo "</IfModule>"
} >> "$f"
echo "ensure-security-headers: $f にセキュリティヘッダーを再追加しました"
