<?php
// 固定ページ（プライバシーポリシーなど）
get_header();
?>
      <?php while (have_posts()) : the_post(); ?>
      <article class="post">
        <div class="l-container post-inner">
          <!-- パンくずリスト -->
          <nav class="work-detail-crumb" aria-label="パンくずリスト">
            <ol>
              <li><a href="<?php echo esc_url(home_url('/')); ?>">HOME</a></li>
              <li aria-current="page"><?php the_title(); ?></li>
            </ol>
          </nav>

          <!-- タイトル -->
          <header class="post-head">
            <h1 class="post-title"><?php the_title(); ?></h1>
          </header>

          <!-- 本文 -->
          <div class="post-content">
            <?php the_content(); ?>
          </div>
        </div>
      </article>
      <?php endwhile; ?>
<?php get_footer(); ?>
