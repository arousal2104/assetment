<?php
$ru = $_SERVER['REQUEST_URI'];
if (preg_match('/\/is\//', $ru)) {
  $column_top = 'category/information_system/';
  $page_term = 'information_system';
} elseif (preg_match('/\/ac\//', $ru)) {
  $column_top = 'category/accounting/';
  $page_term = 'accounting';
} elseif (preg_match('/\/lending\//', $ru)) {
  $column_top = 'category/borrowing/';
  $page_term = 'borrowing';
} else {
  $column_top = '';
  $page_term = '';
}
$paged = get_query_var('paged') ? get_query_var('paged') : 1;
$args = array(
  'post_type' => 'column',
  'posts_per_page' => 3,
  'paged' => $paged,
  'order' => 'DESC',
  'orderby' => 'post_date',
);
if (!empty($page_term)) {
  $args['tax_query'] = array(
    'relation' => 'AND',
    array(
      'taxonomy' => 'column_category',
      'field' => 'slug',
      'terms' => $page_term,
    ),
  );
}
$the_query = new WP_Query($args);
if ($the_query->have_posts()) :
?>

  <div class="flex gap30 card">
    <?php
    while ($the_query->have_posts()) : $the_query->the_post();
      $post_id = get_the_ID();
      $lead = get_post_meta($post_id, "lead", true);
      $post_terms = get_the_terms($post_id, 'column_category');
    ?>
      <a href="<?php the_permalink(); ?>" class="card__box">
        <figure class="card__box--img"><?php the_post_thumbnail(); ?></figure>
        <h3 class="card__box--ttl"><?php the_title(); ?></h3>
      </a>
    <?php endwhile; ?>
  </div>
  <a href="<?php echo esc_url(home_url('/')); ?>column/<?php echo $column_top; ?>" class="more white">コラムの一覧を見る</a>
<?php endif; ?>