<?php
global $term_id;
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
    setPostViews(get_the_ID());


    if (!empty($term_id)) {
      if (is_tax('column_category') or is_singular('column')) {
        $c_name = 'column_category';
      } else {
        $c_name = 'column_tag';
      }
      $args = array(
        'post_type' => 'column',
        'post_status' => 'publish',
        'meta_key' => 'post_views_count',
        'orderby' => 'meta_value_num',
        'tax_query'  => array(
          'relation'  => 'AND',
          array(
            'taxonomy' => $c_name,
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
  <?php if (!empty($tag_arr)) : ?>
    <div class="tagList">
      <h3 class="ttl-tertiary">タグ</h3>
      <ul class="flex fS item">
        <?php foreach ($tag_arr as $tag) : ?>
          <li><a href="<?php echo esc_url(get_term_link($tag)); ?>"><?php echo esc_html($tag->name); ?></a></li>
        <?php endforeach; ?>
        <!-- <li><a href="">RFID</a></li>
        <li><a href="">QRコード</a></li>
        <li><a href="">オフラインパソコン</a></li>
        <li><a href="">バーコード</a></li>
        <li><a href="">個人情報漏えい対策</a></li>
        <li><a href="">パソコンの盗難・紛失</a></li>
        <li><a href="">データの消去・破棄</a></li> -->
      </ul>
    </div>
  <?php endif; ?>

</aside>