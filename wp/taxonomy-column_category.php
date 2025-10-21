<?php
$term_object = get_queried_object();
global $term_id;
// print_r($term_object);
?>
<?php if (!empty($_SESSION['site_view'])) : ?>
  <?php get_header($_SESSION['site_view']); ?>
<?php else : ?>
  <?php get_header(); ?>
<?php endif; ?>

<main class="">

  <?php if (empty($term_object->parent)) : ?>
    <section class="hero-lower core">
      <div class="containers">
        <div class="breadcrumb">
          <ul class="flex fS">
            <li><a href="<?php echo esc_url(home_url('/')); ?>">TOP</a></li>
            <li><a href="<?php echo esc_url(home_url('/')); ?>column/">お役立ちコラム</a></li>
            <!-- <li><a href="<?php echo esc_url(home_url('/')); ?>is/column/">情報システム部門向け</a></li> -->
            <li><?php esc_html(single_cat_title()); ?></li>
          </ul>
        </div>
        <h1 class="ttl-primary-lower"><?php esc_html(single_cat_title()); ?><br>お役立ちコラム</h1>
        <div class="hero-lower__lead"><?php echo category_description(); ?></div>
      </div>
    </section>
  <?php endif; ?>

  <?php if (!empty($term_object->parent)) : ?>
    <section class="hero-non">
      <div class="containers">
        <div class="breadcrumb">
          <ul class="flex fS">
            <li><a href="<?php echo esc_url(home_url('/')); ?>">TOP</a></li>
            <li><a href="<?php echo esc_url(home_url('/')); ?>column/">お役立ちコラム</a></li>
            <li><a href="<?php echo esc_url(home_url('/')); ?>is/column/">情報システム部門向け</a></li>
            <li><?php esc_html(single_cat_title()); ?></li>
          </ul>
        </div>
      </div>
    </section>
  <?php endif; ?>

  <section class="column">
    <div class="containers flex">

      <!-- タクソノミー -->
      <section class="main-conts article">
        <?php if (!empty($term_object->parent)) : ?>
          <h1 class="article__ttl"><?php esc_html(single_cat_title()); ?></h1>

          <div class="article__lead"><?php echo category_description(); ?></div>

          <div class="ctabtn">
            <div class="balloon"><span class="balloon__txt">オフラインPCに潜むセキュリティリスクを防止</span></div>
            <a href="#" class="more">Assetment Neo for 情シスとは</a>
          </div>
        <?php endif; ?>

        <?php
        $queried_object = get_queried_object();
        $term_id = esc_html($queried_object->term_id);
        $paged = get_query_var('paged') ? get_query_var('paged') : 1;
        $args = array(
          'post_type' => 'column',
          'posts_per_page' => 10,
          'paged' => $paged,
          'order' => 'DESC',
          'orderby' => 'post_date',
          'tax_query'  => array(
            'relation'  => 'AND',
            array(
              'taxonomy' => 'column_category',
              'field' => 'term_id',
              'terms' => array($term_id),
              'operator' => 'IN',
            ),
          ),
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

      </section>

      <!-- サイドメニュー -->
      <?php get_sidebar("is"); ?>

    </div>
  </section>

</main>

<?php get_footer(); ?>