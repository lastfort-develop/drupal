# Lastfort Tailwind ― Drupal 11 / 12 カスタムテーマ骨組み

Tailwind CSS v4 ベースのカスタムテーマの雛形です。Edu X のテーマ設定画面を参考に、
**ブロックレイアウト（リージョン）** と **細かく指定できるテーマ設定** を備えています。

- 対応コア: Drupal ^11 || ^12（`core_version_requirement`）
- ベーステーマ: なし（`base theme: false` の単独テーマ。Drupal 12 でコアを離れる Olivero / Claro / Stable 9 に依存しません）
- ビルド: Vite 8 + Tailwind CSS v4（検証時点: Tailwind 4.3.5 で `style.css` 約 26 KB / gzip 5.5 KB）

## 導入

```bash
# テーマを配置
cp -r lastfort_tailwind /path/to/drupal/web/themes/custom/

# 有効化してデフォルトに
drush theme:enable lastfort_tailwind -y
drush config:set system.theme default lastfort_tailwind -y
drush cr
```

`assets/dist/` にビルド済み CSS/JS が同梱されているので、**置くだけでも表示されます**。
テンプレートや CSS を変更したときだけ再ビルドしてください。

## ビルド（手元で実行し、完成品だけをサーバーへ）

```bash
cd web/themes/custom/lastfort_tailwind
npm install
npm run build   # assets/dist/style.css と main.js を生成
npm run dev     # 開発時: watch モード
```

- サーバー側に Node.js は不要です（さくらのレンタルサーバ等の共用サーバーでも、
  ビルド済みファイルをアップロードするだけで動きます）。`node_modules/` はアップロード不要です。
- 色・フォント・コンテナ幅などのテーマ設定は CSS 変数（`--lf-*`）経由で反映されるため、
  **設定変更のたびに再ビルドする必要はありません**。

## ブロックレイアウト（リージョンと推奨ブロック）

管理 > サイト構築 > ブロックレイアウト で配置します。

| リージョン | 推奨ブロック |
|---|---|
| Top bar | テキストブロック（営業時間・電話番号など）※未配置時は設定の「トップバーのテキスト」を表示 |
| Header | サイトブランディング（ロゴ・サイト名・スローガン） |
| Primary menu | メインナビゲーション |
| Secondary menu | ユーザーアカウントメニュー等（トップバー右側に表示） |
| Search | 検索フォーム |
| Hero / Homepage slider | ヒーロー用カスタムブロック／スライダー ※未配置＋フロントページでは設定の組み込みヒーローを表示 |
| Breadcrumb | パンくず |
| Highlighted | ハイライト表示用ブロック |
| Help | ヘルプブロック |
| Content top | ビューのヘッダー的ブロック等 |
| Content | ページタイトル、ローカルタスク、メインコンテンツ（必須） |
| Sidebar first | 目次、カテゴリ、バナー等 |
| Sidebar second | 関連情報、バナー等 |
| Content bottom | 関連記事ビュー等 |
| Footer top | CTA（お問い合わせ誘導）等 |
| Footer first〜fourth | 会社情報、メニュー、事業内容、SNS 等（4カラム） |
| Footer | フッターメニュー等 |
| Footer bottom | 小さな注意書き等（コピーライト行の下に表示） |

## テーマ設定（管理 > テーマ > Lastfort Tailwind の「設定」）

上部にはコア標準の設定が出ます（Edu X 画面と同じ並び）:

- ページ要素の表示: 投稿／コメントのユーザーアバター、コメントの承認状況、ショートカットアイコン
- ロゴ画像: テーマ標準ロゴの使用／カスタムロゴのパス／アップロード
- お気に入りアイコン: 標準ファビコンの使用／カスタムアイコンのパス／アップロード

独自設定（セクションごと）:

| セクション | 項目 |
|---|---|
| 業種プリセット | 使わない／クリニック（医院）／飲食店（居酒屋）／経営コンサルティング／デザイン・広告制作／医薬品メーカー。選んで保存すると、配色・ヘッダー配色・ヒーロー・トップバーテキスト・コピーライトが一括でその業種の値に書き換わる（定義は `lastfort_tailwind.theme` の `lastfort_tailwind_industry_presets()`） |
| レイアウト | Container width (px)（初期値 1400）、Header / Main / Footer Layout（Full Width / Contained） |
| ヘッダー | Sticky 固定、配色（濃色／白）、トップバー表示、トップバーのテキスト |
| ヒーロー | 表示 ON/OFF、見出し、サブテキスト、ボタン文言・リンク先、配置（左／中央） |
| サイドバー | Sidebar first の幅（1/4 / 1/3） |
| フッター | コピーライト表記（`[year]` が当年に置換）、補足テキスト |
| Typography | 本文フォント（Noto Sans JP / Zen Kaku Gothic New / M PLUS 1p / システム / カスタム名＋CSS URL）、見出しフォント、基本サイズ、行間、見出しの太さ、FontAwesome 6 (CDN) ON/OFF |
| Theme Color | プライマリ、アクセント、ヘッダー背景・文字、フッター背景・文字、リンク色（カラーピッカー） |
| SNSリンク | X / Facebook / Instagram / LinkedIn / YouTube / GitHub（フッターにアイコン表示） |
| Insert Codes | `<head>` 内、`<body>` 直後、`</body>` 直前へのコード挿入（解析タグ用。そのまま出力されるので管理者のみ編集すること） |
| Custom CSS | 有効／無効トグル＋CSS テキストエリア（全ページに style として出力） |

## ファイル構成

```
lastfort_tailwind/
├── lastfort_tailwind.info.yml       # 対応コア、features、リージョン定義
├── lastfort_tailwind.libraries.yml  # global / fontawesome ライブラリ
├── lastfort_tailwind.breakpoints.yml
├── lastfort_tailwind.theme          # 設定 → CSS変数・テンプレート変数への橋渡し
├── theme-settings.php               # 設定フォーム（上表の独自設定）
├── config/
│   ├── install/lastfort_tailwind.settings.yml  # 設定の初期値
│   └── schema/lastfort_tailwind.schema.yml     # 設定スキーマ
├── templates/                       # Twig（layout / navigation / content / block / field / misc）
├── components/card/                 # SDC サンプル（カード）
├── src/css/main.css                 # Tailwind v4 ソース（@theme で --lf-* と接続）
├── src/js/main.js                   # モバイルメニュー、サブメニュー、Sticky の影
├── assets/dist/                     # ビルド成果物（同梱済み）
├── vite.config.js / package.json
└── logo.svg
```

## 注意

- Drupal 12 への移行時は、テーマ側の対応に加えてサーバーの PHP 要件（12 は PHP 8.5 以降）など
  コア側の要件を別途確認してください。このテーマ自体は非推奨 API を使っていません。
- 既存サイトの記事本文で Bootstrap のクラスを使っている場合、その本文には Tailwind は効きません。
  本文側の移行か、Custom CSS での補完を検討してください。
- フォントと FontAwesome は CDN（Google Fonts / cdnjs）から読み込みます。
  閉域環境では `enable_fontawesome` を OFF にし、フォントを「システム」に切り替えてください。
