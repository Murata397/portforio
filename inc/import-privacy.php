<?php
// プライバシーポリシーの固定ページを作る（最初の1回だけ使う）
// まだ公開していないときだけ、管理画面にボタンを出す。文章は inc/content-privacy.html

// ページを作って公開し、「設定 → プライバシー」のページにする
function riku_import_privacy() {
  if (!current_user_can('manage_options')) {
    wp_die('権限がありません。');
  }
  check_admin_referer('riku_import_privacy');

  // 2回押しても重複しないようにする
  if (!get_privacy_policy_url()) {
    $page = array(
      'post_type'    => 'page',
      'post_status'  => 'publish',
      'post_title'   => 'プライバシーポリシー',
      'post_name'    => 'privacy-policy',
      'post_content' => trim(file_get_contents(get_theme_file_path('inc/content-privacy.html'))),
    );

    // WordPressが最初に用意した下書きがあれば、それを使う（前の内容はリビジョンに残る）
    $draft = get_post((int) get_option('wp_page_for_privacy_policy'));
    if ($draft && $draft->post_type === 'page' && $draft->post_status === 'draft') {
      $page['ID'] = $draft->ID;
    }

    $page_id = wp_insert_post(wp_slash($page), true);
    if (is_wp_error($page_id)) {
      wp_die('ページを作れませんでした。');
    }
    update_option('wp_page_for_privacy_policy', $page_id);
  }

  wp_safe_redirect(admin_url('edit.php?post_type=page'));
  exit;
}
add_action('admin_post_riku_import_privacy', 'riku_import_privacy');

// 管理画面のボタン
function riku_import_privacy_notice() {
  if (!current_user_can('manage_options') || get_privacy_policy_url()) {
    return;
  }
  ?>
  <div class="notice notice-info">
    <p>「プライバシーポリシー」のページを作って公開しますか？（あとから固定ページで編集できます）</p>
    <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
      <input type="hidden" name="action" value="riku_import_privacy">
      <?php wp_nonce_field('riku_import_privacy'); ?>
      <p><button type="submit" class="button button-primary">プライバシーポリシーを作る</button></p>
    </form>
  </div>
  <?php
}
add_action('admin_notices', 'riku_import_privacy_notice');
