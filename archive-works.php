<?php
// 制作実績の一覧（/works/）
get_header();
?>
      <section class="l-section works-archive">
        <div class="l-container">
          <div class="section-head">
            <h1 class="section-title">WORKS</h1>
            <p class="section-head-note">PC・スマホ両方の表示をひと目で確認できます</p>
          </div>

          <?php if (have_posts()) : ?>
          <ul class="work-list">
            <?php while (have_posts()) : the_post(); ?>
              <?php get_template_part('template-parts/work-card'); ?>
            <?php endwhile; ?>
          </ul>
          <?php endif; ?>
        </div>
      </section>
<?php get_footer(); ?>
