<?php
global $rec_wp;
global $term_id;
$post_id = $post->ID;
$post_terms = get_the_terms($post_id, 'column_category');
foreach ($post_terms as $post_term) {
  $term_id = $post_term->term_id;
}
$tag_arr = get_the_terms($post_id, 'column_tag');
// print_r($post_terms);
$post_cate = "";
if (!empty($post_terms)) {
  $post_cate = $post_terms[0]->slug;
}
$taxonomy_tag = get_the_terms($post_id, "column_tag");
$args = array(
  'taxonomy' => 'column_category',
);
$taxonomy = get_categories($args);
?>
<?php if (!empty($post_cate) and $post_cate == "information_system") : ?>
  <?php get_header('is'); ?>
<?php elseif (!empty($post_cate) and $post_cate == "accounting") : ?>
  <?php get_header('ac'); ?>
<?php elseif (!empty($post_cate) and $post_cate == "borrowing") : ?>
  <?php get_header('lending'); ?>
<?php else : ?>
  <?php if (!empty($_SESSION['site_view'])) : ?>
    <?php get_header($_SESSION['site_view']); ?>
  <?php else : ?>
    <?php get_header(); ?>
  <?php endif; ?>
<?php endif; ?>
<main>

  <section class="hero-non">
    <div class="containers">
      <div class="breadcrumb">
        <ul class="flex fS">
          <li><a href="<?php echo esc_url(home_url('/')); ?>">TOP</a></li>
          <li><a href="<?php echo esc_url(home_url('/')); ?>/column/">お役立ちコラム</a></li>
          <?php if ($post_terms) :
            // print_r($post_terms);
          ?>
            <?php foreach ($post_terms as $post_term) :
              $relation[] = $post_term->term_id;
              $pan_cate[] = '<a href="' . get_category_link($post_term->term_id) . '">' . esc_html($post_term->name) . '</a>';
            ?>

            <?php endforeach; ?>
            <li><?php echo implode(" / ", $pan_cate); ?></li>
          <?php endif; ?>
          <li><?php echo strip_tags(get_the_title()); ?></li>
        </ul>
      </div>
    </div>
  </section>

  <section class="">
    <div class=" containers flex">

      <!-- 投稿記事詳細メイン -->
      <article class="main-conts single">

        <h1 class="single__h1"><?php the_title(); ?></h1>

        <div class="flex fS aiC gap10 single__time">
          <span class="time public"><?php echo get_the_date('Y.m.d'); ?></span>

          <?php
          $published_date = get_the_date('Y.m.d');
          $modified_date = get_the_modified_date('Y.m.d');

          // 公開日と更新日が異なる場合のみ表示
          if ($published_date !== $modified_date) :
          ?>
            <span class="time update"><?php echo $modified_date; ?></span>
          <?php endif; ?>

          <?php if ($post_terms) : ?>
            <?php foreach ($post_terms as $post_term) :
              $relation[] = $post_term->term_id;
            ?>
              <span class="cat"><?php echo esc_html($post_term->name); ?></span>
            <?php endforeach; ?>
          <?php endif; ?>
        </div>

        <?php get_template_part('template-parts/sns'); ?>

        <div class="single__img">
          <!-- <img src="<?php echo assets_path() ?>img/common/img01.webp" alt="" loading="lazy" decoding="async" width="790" height="415"> -->
          <?php the_post_thumbnail(); ?>
        </div>

        <?php the_content(); ?>


        <?php if (!empty($tag_arr)) : ?>
          <div class="tagList mt60">
            <ul class="flex fS item">
              <?php foreach ($tag_arr as $tag) : ?>
                <li><a href="<?php echo esc_url(get_term_link($tag)); ?>"><?php echo esc_html($tag->name); ?></a></li>
              <?php endforeach; ?>
            </ul>
          </div>
        <?php endif; ?>


        <?php
        // $service_arr = CFS()->get('service');
        $service_arr = get_field('service');
        // print_r($service_arr);
        ?>
        <?php if (!empty($service_arr)) : ?>
          <!-- 記事詳細下部関連コラム -->
          <div class="relation">
            <h2 class="relation__ttl">本記事に関連するサービス</h2>
            <div class="flex item">
              <?php foreach ((array)$service_arr as $val) :
                $url = esc_url(get_post_meta($val->ID, 'url', true));
                $goods_name = esc_html(get_post_meta($val->ID, 'goods_name', true));
              ?>
                <a href="<?php echo $url; ?>" class="item__box">
                  <div class="item__box--sub"><?php echo $goods_name; ?></div>
                  <h3 class="item__box--ttl"><?php echo get_the_title($val); ?></h3>
                  <div class="item__box--txt"><?php echo get_post($val)->post_content; ?></div>
                  <div class="item__box--more">詳しく見る</div>
                </a>
              <?php endforeach; ?>

            </div>
          </div>
        <?php endif; ?>

      </article>

      <!-- サイドメニュー -->
      <?php get_sidebar("is"); ?>

    </div>
  </section>

</main>

<?php get_footer(); ?>