<?php

/**
 * @file
 * Lastfort Tailwind のテーマ設定フォーム。
 *
 * Edu X の設定画面（全般／レイアウト／ヘッダー／Homepage Slider／サイドバー／
 * フッター／Typography／Theme Color／Insert Codes／Custom CSS）を参考に、
 * Drupal 標準のテーマ設定フォームへ details セクションとして実装している。
 * ロゴ画像とファビコン（お気に入りアイコン）は、info.yml の features で
 * 有効化したコア標準の設定がこのフォームの上部に表示される。
 *
 * ここで追加した項目は Form API の #tree 無効によりフラットに保存され、
 * theme_get_setting('項目名', 'lastfort_tailwind') で取得できる。
 */

use Drupal\Core\Form\FormStateInterface;

/**
 * Implements hook_form_system_theme_settings_alter().
 */
function lastfort_tailwind_form_system_theme_settings_alter(array &$form, FormStateInterface $form_state, $form_id = NULL) {
  // 対象テーマが自分でない場合は何もしない（他テーマの設定画面への混入防止）。
  $theme = $form_state->getBuildInfo()['args'][0] ?? NULL;
  if ($theme !== NULL && $theme !== 'lastfort_tailwind') {
    return;
  }
  $s = static fn (string $key, $default = NULL) => theme_get_setting($key, 'lastfort_tailwind') ?? $default;

  // 注意書きは markup 要素で出す（item 要素だと設定保存時に値として
  // 設定へ混入し、スキーマ違反になるため）。
  $form['lastfort_note'] = [
    '#type' => 'markup',
    '#markup' => '<p><strong>Lastfort Tailwind 設定</strong> ― ロゴ／ファビコンは上部の標準設定、下記はこのテーマ独自の設定です。保存後、キャッシュを再構築すると反映されます。</p>',
  ];


  // ---------- レイアウト（Edu X: Layout） ----------
  $form['lf_layout'] = [
    '#type' => 'details',
    '#title' => t('レイアウト'),
    '#open' => TRUE,
  ];
  $form['lf_layout']['container_width'] = [
    '#type' => 'number',
    '#title' => t('Container width (px)'),
    '#default_value' => $s('container_width', 1400),
    '#min' => 960,
    '#max' => 1920,
    '#step' => 10,
    '#description' => t('コンテンツ幅の最大値。デフォルトは 1400（Edu X の初期値 1170 から変更可）。'),
  ];
  $form['lf_layout']['header_layout'] = [
    '#type' => 'select',
    '#title' => t('Header Layout'),
    '#options' => ['full_width' => t('Full Width'), 'contained' => t('Contained（コンテナ幅）')],
    '#default_value' => $s('header_layout', 'full_width'),
  ];
  $form['lf_layout']['main_layout'] = [
    '#type' => 'select',
    '#title' => t('Main Layout'),
    '#options' => ['contained' => t('Contained（コンテナ幅）'), 'full_width' => t('Full Width')],
    '#default_value' => $s('main_layout', 'contained'),
  ];
  $form['lf_layout']['footer_layout'] = [
    '#type' => 'select',
    '#title' => t('Footer Layout'),
    '#options' => ['full_width' => t('Full Width'), 'contained' => t('Contained（コンテナ幅）')],
    '#default_value' => $s('footer_layout', 'full_width'),
  ];

  // ---------- ヘッダー（Edu X: Header） ----------
  $form['lf_header'] = [
    '#type' => 'details',
    '#title' => t('ヘッダー'),
  ];
  $form['lf_header']['sticky_header'] = [
    '#type' => 'checkbox',
    '#title' => t('ヘッダーを上部に固定する（Sticky）'),
    '#default_value' => $s('sticky_header', TRUE),
  ];
  $form['lf_header']['header_style'] = [
    '#type' => 'select',
    '#title' => t('ヘッダーの配色'),
    '#options' => ['dark' => t('濃色（サイトカラー背景）'), 'light' => t('白背景')],
    '#default_value' => $s('header_style', 'dark'),
  ];
  $form['lf_header']['show_top_bar'] = [
    '#type' => 'checkbox',
    '#title' => t('トップバー（Top bar リージョン）を表示する'),
    '#default_value' => $s('show_top_bar', TRUE),
  ];
  $form['lf_header']['top_bar_text'] = [
    '#type' => 'textfield',
    '#title' => t('トップバーのテキスト（ブロック未配置時に表示）'),
    '#default_value' => $s('top_bar_text', ''),
    '#description' => t('例：平日 9:00–18:00 ／ 03-5284-8670'),
  ];

  // ---------- ヒーロー（Edu X: Homepage Slider） ----------
  $form['lf_hero'] = [
    '#type' => 'details',
    '#title' => t('ヒーロー（トップページ）'),
    '#description' => t('Hero リージョンにブロックが無い場合に、フロントページへ組み込みヒーローを表示します。'),
  ];
  $form['lf_hero']['show_hero'] = [
    '#type' => 'checkbox',
    '#title' => t('組み込みヒーローを表示する'),
    '#default_value' => $s('show_hero', TRUE),
  ];
  $form['lf_hero']['hero_title'] = [
    '#type' => 'textfield',
    '#title' => t('ヒーローの見出し'),
    '#default_value' => $s('hero_title', 'Accelerate Your Business with Our Drupal Solutions.'),
  ];
  $form['lf_hero']['hero_subtitle'] = [
    '#type' => 'textarea',
    '#rows' => 2,
    '#title' => t('ヒーローのサブテキスト'),
    '#default_value' => $s('hero_subtitle', 'Drupalは、個人、企業、コミュニティ、組織がウェブサイト上でコンテンツを公開するためのプラットフォームです。'),
  ];
  $form['lf_hero']['hero_button_text'] = [
    '#type' => 'textfield',
    '#title' => t('ボタンの文言'),
    '#default_value' => $s('hero_button_text', '事業内容を見る'),
  ];
  $form['lf_hero']['hero_button_url'] = [
    '#type' => 'textfield',
    '#title' => t('ボタンのリンク先'),
    '#default_value' => $s('hero_button_url', '/services'),
    '#description' => t('サイト内パス（/services）または完全な URL。'),
  ];
  $form['lf_hero']['hero_align'] = [
    '#type' => 'select',
    '#title' => t('ヒーローの配置'),
    '#options' => ['left' => t('左寄せ'), 'center' => t('中央寄せ')],
    '#default_value' => $s('hero_align', 'left'),
  ];

  // ---------- サイドバー ----------
  $form['lf_sidebar'] = [
    '#type' => 'details',
    '#title' => t('サイドバー'),
  ];
  $form['lf_sidebar']['sidebar_first_width'] = [
    '#type' => 'select',
    '#title' => t('Sidebar first の幅'),
    '#options' => ['quarter' => t('1/4'), 'third' => t('1/3')],
    '#default_value' => $s('sidebar_first_width', 'quarter'),
  ];

  // ---------- フッター（Edu X: Footer） ----------
  $form['lf_footer'] = [
    '#type' => 'details',
    '#title' => t('フッター'),
  ];
  $form['lf_footer']['copyright_text'] = [
    '#type' => 'textfield',
    '#title' => t('コピーライト表記'),
    '#default_value' => $s('copyright_text', '© [year] LASTFORT Co., Ltd.'),
    '#description' => t('[year] は現在の年に置き換わります。'),
  ];
  $form['lf_footer']['footer_note'] = [
    '#type' => 'textarea',
    '#rows' => 2,
    '#title' => t('フッターの補足テキスト'),
    '#default_value' => $s('footer_note', ''),
  ];

  // ---------- Typography（Edu X: Typography） ----------
  $form['lf_typography'] = [
    '#type' => 'details',
    '#title' => t('Typography（フォント）'),
  ];
  $form['lf_typography']['font_family'] = [
    '#type' => 'select',
    '#title' => t('本文フォント'),
    '#options' => [
      'noto_sans_jp' => t('Noto Sans JP（Google Fonts）'),
      'zen_kaku_gothic_new' => t('Zen Kaku Gothic New（Google Fonts）'),
      'm_plus_1p' => t('M PLUS 1p（Google Fonts）'),
      'system' => t('システムフォント（外部読み込みなし）'),
      'custom' => t('カスタム（下記で指定）'),
    ],
    '#default_value' => $s('font_family', 'noto_sans_jp'),
  ];
  $form['lf_typography']['custom_font_family'] = [
    '#type' => 'textfield',
    '#title' => t('カスタムフォント名'),
    '#default_value' => $s('custom_font_family', ''),
    '#description' => t('例： "Zen Old Mincho", serif のように font-family の値そのものを入力。'),
    '#states' => ['visible' => [':input[name="font_family"]' => ['value' => 'custom']]],
  ];
  $form['lf_typography']['custom_font_stylesheet_url'] = [
    '#type' => 'url',
    '#title' => t('カスタムフォントの CSS URL'),
    '#default_value' => $s('custom_font_stylesheet_url', ''),
    '#description' => t('Google Fonts 等の css2 URL。カスタム選択時に読み込みます。'),
    '#states' => ['visible' => [':input[name="font_family"]' => ['value' => 'custom']]],
  ];
  $form['lf_typography']['heading_font_family'] = [
    '#type' => 'select',
    '#title' => t('見出しフォント'),
    '#options' => [
      'inherit' => t('本文と同じ'),
      'noto_sans_jp' => t('Noto Sans JP'),
      'zen_kaku_gothic_new' => t('Zen Kaku Gothic New'),
      'm_plus_1p' => t('M PLUS 1p'),
      'system' => t('システムフォント'),
    ],
    '#default_value' => $s('heading_font_family', 'inherit'),
    '#description' => t('見出し用に別の Google Fonts を選ぶと、その CSS も追加で読み込みます。'),
  ];
  $form['lf_typography']['base_font_size'] = [
    '#type' => 'number',
    '#title' => t('基本フォントサイズ (px)'),
    '#default_value' => $s('base_font_size', 16),
    '#min' => 14,
    '#max' => 20,
  ];
  $form['lf_typography']['base_line_height'] = [
    '#type' => 'select',
    '#title' => t('行間（line-height）'),
    '#options' => ['1.6' => '1.6', '1.7' => '1.7', '1.8' => '1.8', '1.9' => '1.9', '2.0' => '2.0'],
    '#default_value' => $s('base_line_height', '1.8'),
  ];
  $form['lf_typography']['heading_weight'] = [
    '#type' => 'select',
    '#title' => t('見出しの太さ'),
    '#options' => ['500' => '500', '700' => '700', '900' => '900'],
    '#default_value' => $s('heading_weight', '700'),
  ];
  $form['lf_typography']['enable_fontawesome'] = [
    '#type' => 'checkbox',
    '#title' => t('FontAwesome 6（CDN）を読み込む'),
    '#default_value' => $s('enable_fontawesome', TRUE),
    '#description' => t('メニューや見出しで <code>&lt;i class="fa-solid fa-house"&gt;</code> のようなアイコンが使えます。'),
  ];

  // ---------- Theme Color（Edu X: Theme Color） ----------
  $form['lf_color'] = [
    '#type' => 'details',
    '#title' => t('Theme Color（色）'),
  ];
  $colors = [
    'primary_color' => ['プライマリカラー', '#1f2350'],
    'accent_color' => ['アクセントカラー', '#f2b705'],
    'header_bg_color' => ['ヘッダー背景色', '#1f2350'],
    'header_text_color' => ['ヘッダー文字色', '#ffffff'],
    'footer_bg_color' => ['フッター背景色', '#17193d'],
    'footer_text_color' => ['フッター文字色', '#e5e7eb'],
    'link_color' => ['リンク色', '#2563eb'],
  ];
  foreach ($colors as $key => [$label, $default]) {
    $form['lf_color'][$key] = [
      '#type' => 'color',
      '#title' => t($label),
      '#default_value' => $s($key, $default),
    ];
  }

  // ---------- SNS ----------
  $form['lf_social'] = [
    '#type' => 'details',
    '#title' => t('SNSリンク（フッターに表示）'),
  ];
  foreach ([
    'social_x' => 'X',
    'social_facebook' => 'Facebook',
    'social_instagram' => 'Instagram',
    'social_linkedin' => 'LinkedIn',
    'social_youtube' => 'YouTube',
    'social_github' => 'GitHub',
  ] as $key => $label) {
    $form['lf_social'][$key] = [
      '#type' => 'url',
      '#title' => $label,
      '#default_value' => $s($key, ''),
    ];
  }

  // ---------- Insert Codes（Edu X: Insert Codes） ----------
  $form['lf_codes'] = [
    '#type' => 'details',
    '#title' => t('Insert Codes（コード挿入）'),
    '#description' => t('解析タグ等をそのまま出力します。管理者だけが編集できる前提で、入力は無害化されません。'),
  ];
  $form['lf_codes']['head_code'] = [
    '#type' => 'textarea',
    '#rows' => 4,
    '#title' => t('&lt;head&gt; 内に出力するコード'),
    '#default_value' => $s('head_code', ''),
  ];
  $form['lf_codes']['body_begin_code'] = [
    '#type' => 'textarea',
    '#rows' => 3,
    '#title' => t('&lt;body&gt; 直後に出力するコード'),
    '#default_value' => $s('body_begin_code', ''),
  ];
  $form['lf_codes']['body_end_code'] = [
    '#type' => 'textarea',
    '#rows' => 3,
    '#title' => t('&lt;/body&gt; 直前に出力するコード'),
    '#default_value' => $s('body_end_code', ''),
  ];

  // ---------- Custom CSS（Edu X: Custom CSS） ----------
  $form['lf_custom_css'] = [
    '#type' => 'details',
    '#title' => t('Custom CSS'),
  ];
  $form['lf_custom_css']['enable_custom_css'] = [
    '#type' => 'checkbox',
    '#title' => t('Enable or disable custom CSS'),
    '#default_value' => $s('enable_custom_css', FALSE),
  ];
  $form['lf_custom_css']['custom_css'] = [
    '#type' => 'textarea',
    '#rows' => 12,
    '#title' => t('Custom CSS'),
    '#default_value' => $s('custom_css', "/* 例：Edu X で使っていたような微調整をここへ */\n.menu-wrap .submenu {\n  padding-left: 12px;\n}\n.breadcrumb-item + .breadcrumb-item::before {\n  content: none !important;\n}\n"),
    '#description' => t('全ページの &lt;head&gt; 内に style として出力されます。恒常的な調整は src/css/main.css 側へ移すのがおすすめです。'),
  ];
}
