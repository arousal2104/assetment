<?php
$key = esc_html($s);
$args = array(
  'post_type' => 'any',
  'posts_per_page' => 10, //表示数
  'paged' => get_query_var('paged', 1), //ページングする場合には記載
  'order' => 'DESC', //降順
  'orderby' => 'date', //日付でソート
  's' => get_search_query() //name=”s”のです
);
$allsearch = new WP_Query($args);
?>

<?php if (!empty($_SESSION['site_view'])) : ?>
  <?php get_header($_SESSION['site_view']); ?>
<?php else : ?>
  <?php get_header(); ?>
<?php endif; ?>

<main class="retrieval">

  <section class="hero-non">
    <div class="containers">
      <div class="breadcrumb">
        <ul class="flex fS">
          <li><a href="/">TOP</a></li>
          <li>検索結果</li>
        </ul>
      </div>
    </div>
  </section>

  <section class="output">
    <div class="containers-s">

      <h1 class="ttl-primary-lower">検索結果</h1>

      <?php
      if ($allsearch->have_posts()) :
      ?>
        <?php while ($allsearch->have_posts()) : $allsearch->the_post();
          $post_id = get_the_ID();
        ?>

          <a class="local" href="<?php the_permalink(); ?>">
            <h2 class="local__ttl"><?php the_title(); ?></h2>
            <div class="flex aic inherit local__box gap30">
              <figure class="local__box--img <?php echo (get_post_type() === 'page' && !has_post_thumbnail()) ? 'hidden' : ''; ?>">
                <?php
                if (has_post_thumbnail()) {
                  the_post_thumbnail();
                } else {
                  echo '<img src="' . esc_url(get_template_directory_uri() . '/assets/img/common/no-image.webp') . '" alt="No Image">';
                }
                ?>
              </figure>
              <div class="local__box--txt">
                <?php
                // All in One SEO のディスクリプションを取得
                global $post;
                if (function_exists('aioseo_get_description')) {
                  $description = aioseo_get_description();
                } else {
                  $description = ''; // プラグインが無効な場合のフォールバック
                }

                // ディスクリプションが存在する場合はそれを出力
                if (!empty($description)) {
                  echo wp_kses_post($description);
                } else {
                  // 固定ページの場合
                  if (get_post_type() === 'page') {
                    if (has_excerpt()) {
                      echo wp_kses_post(get_the_excerpt());
                    } else {
                      echo 'このページには説明がありません。';
                    }
                  } else {
                    // その他の投稿タイプの場合
                    if (function_exists('CFS') && CFS()->get('lead')) {
                      echo wp_kses(CFS()->get('lead'), $allowed_html);
                    } else {
                      echo wp_kses_post(get_the_excerpt());
                    }
                  }
                }
                ?>
              </div>
            </div>
          </a>

        <?php endwhile; ?>
      <?php endif; ?>

      <?php
      $GLOBALS['wp_query']->max_num_pages = $allsearch->max_num_pages;
      the_posts_pagination(array(
        'mid_size' => 1,
        'prev_text' => '<span></span>',
        'next_text' => '<span></span>'
      ));
      wp_reset_postdata();
      ?>

    </div>
  </section>

</main>

<?php get_footer(); ?>