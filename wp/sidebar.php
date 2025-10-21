<?php

$args = array(
  'taxonomy' => 'column_category',
);
$categories = get_categories($args);
$args = array(
  'taxonomy' => 'column_tag',
);
$tag_arr = get_categories($args);
?>
<aside class="side-nav">

  <div class="popularList">
    <h3 class="ttl-tertiary">人気記事</h3>
    <?php
    // views post metaで記事のPV情報を取得する
    if (is_tax()) {
      $args = array(
        'post_type' => 'column',
        'post_status' => 'publish',
        'meta_key' => 'post_views_count',
        'orderby' => 'meta_value_num',
        'tax_query'  => array(
          'relation'  => 'AND',
          array(
            'taxonomy' => 'column_category',
            'field' => 'term_id',
            'terms' => array($term_id),
            'operator' => 'IN',
          ),
        ),
        'order' => 'DESC',
        'posts_per_page' => 5 // ← 5件取得
      );
    } else {
      $args = array(
        'post_type' => 'column',
        'post_status' => 'publish',
        'meta_key' => 'post_views_count',
        'orderby' => 'meta_value_num',
        'order' => 'DESC',
        'posts_per_page' => 5 // ← 5件取得
      );
    }


    // WP_Queryによるループ
    $query = new WP_Query($args);
    if ($query->have_posts()) :
      while ($query->have_posts()) :
        $query->the_post();
    ?>
        <a href="<?php the_permalink(); ?>" class="flex aiC inherit item">
          <div class="item__img"><?php the_post_thumbnail('thumbnail'); ?></div>
          <div class="item__ttl"><?php the_title(); ?></div>
        </a>
    <?php
      endwhile;
    endif;
    wp_reset_postdata();
    ?>

  </div>
  <?php if (!empty($categories)) : ?>
    <div class="catList">
      <h3 class="ttl-tertiary">部門向けお役立ちコラム</h3>
      <ul class="catList__list">
        <?php foreach ($categories as $category) : ?>
          <li><a href="<?php echo esc_url(get_term_link($category)); ?>" class="cat"><?php echo esc_html($category->name); ?></a></li>
        <?php endforeach; ?>
      </ul>
    </div>
  <?php endif; ?>

  <?php if (!empty($tag_arr)) : ?>
    <div class="tagList">
      <h3 class="ttl-tertiary">タグ</h3>
      <ul class="flex fS item">
        <?php foreach ($tag_arr as $tag) : ?>
          <li><a href="<?php echo esc_url(get_term_link($tag)); ?>"><?php echo esc_html($tag->name); ?></a></li>
        <?php endforeach; ?>
      </ul>
    </div>
  <?php endif; ?>
  <!-- <div class="blogList">
    <h3 class="ttl-tertiary">社内ブログ</h3>
    <ul class="blogList__list">
      <li><a href="<?php echo esc_url(home_url('/')); ?>about/">Assetment Neoのこと</a></li>
      <li><a href="<?php echo esc_url(home_url('/')); ?>casestudy/">企業活動紹介</a></li>
    </ul>
  </div> -->

</aside>