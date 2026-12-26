<?php
// 制作実績のカード（一覧ページで使う）
?>
<li class="work-card">
  <a class="work-card-link" href="<?php the_permalink(); ?>">
    <!-- トップと同じ、PCとスマホのモックアップ -->
    <div class="work-card-visual">
      <?php get_template_part('template-parts/works-visual', null, array('lazy' => true)); ?>
    </div>
    <div class="work-card-body">
      <p class="work-card-num"><?php echo esc_html(riku_work_num()); ?></p>
      <p class="work-card-category"><?php riku_category(); ?></p>
      <h2 class="work-card-title"><?php echo esc_html(riku_field('short_title') ?: get_the_title()); ?></h2>
      <p class="work-card-text"><?php echo esc_html(riku_field('summary')); ?></p>
    </div>
  </a>
</li>
