<?php
$args = array(
  'taxonomy' => 'column_category',
  'parent' => '0',
);
$taxonomy = get_categories($args);
$args = array(
  'taxonomy' => 'column_tag',
);
$tag = get_categories($args);
?>
<?php if (!empty($_SESSION['site_view'])) : ?>
  <?php get_header($_SESSION['site_view']); ?>
<?php else : ?>
  <?php get_header(); ?>
<?php endif; ?>

<main class="main-column">

  <section class="hero-lower core">
    <div class="containers">
      <div class="breadcrumb">
        <ul class="flex fS">
          <li><a href="<?php echo esc_url(home_url('/')); ?>">TOP</a></li>
          <li>お役立ちコラム</li>
        </ul>
      </div>
      <h1 class="ttl-primary-lower">お役立ちコラム</h1>
      <div class="hero-lower__lead">クラウド型社内資産管理システム「Assetment Neo」を提供する株式会社アセットメントのお役立ちコラムです。<br>社内資産管理の考え方や棚卸ノウハウに関する記事を配信しています。</div>
      <?php if ($taxonomy) : ?>
        <div class="flex jcC gap30 hero-lower__btn">
          <?php foreach ($taxonomy as $category) : ?>
            <a href="<?php echo get_category_link($category->term_id); ?>" class="more white"><?php echo $category->name; ?></a>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  </section>

  <section class="column">
    <div class="containers flex">

      <!-- タクソノミー -->
      <section class="main-conts article">
        <?php
        $paged = get_query_var('paged') ? get_query_var('paged') : 1;
        $args = array(
          'post_type' => 'column',
          'posts_per_page' => 10,
          'paged' => $paged,
          'order' => 'DESC',
          'orderby' => 'post_date',
        );
        $the_query = new WP_Query($args);
        if ($the_query->have_posts()) :
        ?>
          <div class="article__wrap">
            <?php
            while ($the_query->have_posts()) : $the_query->the_post();
              $post_id = get_the_ID();
              $lead = get_post_meta($post_id, "lead", true);
              $post_terms = get_the_terms($post_id, 'column_category');
            ?>
              <a href="<?php the_permalink(); ?>" class="flex item">
                <!-- <figure class="item__img"><img src="<?php echo assets_path() ?>img/common/img01.webp" alt="" loading="lazy" decoding="async" width="320" height="168"></figure> -->
                <figure class="item__img"><?php the_post_thumbnail(); ?></figure>
                <summary class="item__box">
                  <div class="flex fS aiC gap10 item__box--row">
                    <span class="time"><?php echo get_the_date(); ?></span>
                    <?php if ($post_terms) : ?>
                      <?php foreach ($post_terms as $post_term) : ?>
                        <span class="cat"><?php echo esc_html($post_term->name); ?></span>
                      <?php endforeach; ?>
                    <?php endif; ?>
                  </div>
                  <h2 class="item__box--ttl"><?php the_title(); ?></h2>
                </summary>
              </a>
            <?php endwhile; ?>

          </div>
        <?php endif; ?>

        <?php
        $GLOBALS['wp_query']->max_num_pages = $the_query->max_num_pages;
        the_posts_pagination(array(
          'mid_size' => 1,
          'prev_text' => '<span></span>',
          'next_text' => '<span></span>'
        ));
        wp_reset_postdata();
        ?>

        <!-- <nav class="pagination">
          <div class="nav-links">
            <a class="prev page-numbers" href="#"><span></span></a>
            <a class="page-numbers" href="#">1</a>
            <span class="page-numbers current">2</span>
            <a class="page-numbers" href="#">3</a>
            <a class="page-numbers" href="#">4</a>
            <a class="page-numbers" href="#">5</a>
            <a class="next page-numbers" href="#"><span></span></a>
          </div>
        </nav> -->

      </section>

      <!-- サイドメニュー -->
      <?php get_sidebar(); ?>

    </div>
  </section>

</main>

<?php get_footer(); ?>