<?php
// ページが見つからないとき（404）
get_header();
?>
      <section class="not-found">
        <div class="l-container">
          <p class="not-found-num" aria-hidden="true">404</p>
          <h1 class="not-found-title">ページが見つかりませんでした</h1>
          <p class="not-found-text">URLが間違っているか、ページが移動・削除された可能性があります。<br class="is-pc-only">お手数ですが、下のボタンからお探しください。</p>
          <div class="not-found-links">
            <a class="btn btn-fill" href="<?php echo esc_url(home_url('/')); ?>">トップへ戻る</a>
            <a class="btn" href="<?php echo esc_url(get_post_type_archive_link('works')); ?>">制作物を見る</a>
            <a class="btn" href="<?php echo esc_url(riku_blog_url()); ?>">ブログを見る</a>
          </div>
        </div>
      </section>
<?php get_footer(); ?>
