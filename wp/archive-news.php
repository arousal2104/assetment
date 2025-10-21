<?php if (!empty($_SESSION['site_view'])) : ?>
  <?php get_header($_SESSION['site_view']); ?>
<?php else : ?>
  <?php get_header(); ?>
<?php endif; ?>

<main class="news">

  <section class="news__box">
    <div class="containers">
      <div class="breadcrumb">
        <ul class="flex fS">
          <li><a href="<?php echo esc_url(home_url('/')); ?>">TOP</a></li>
          <li>ニュース</li>
        </ul>
      </div>
      <h1 class="ttl-primary-lower">ニュース</h1>
      <?php
      $paged = get_query_var('paged') ? get_query_var('paged') : 1;
      $args = array(
        'post_type' => 'news',
        'posts_per_page' => -1,
        'paged' => $paged,
        'orderby' => 'meta_value',
        'meta_key' => 'news_date',
        'order' => 'desc'
      );
      $the_query = new WP_Query($args);
      if ($the_query->have_posts()) :
      ?>
        <?php
        while ($the_query->have_posts()) : $the_query->the_post();
          $post_id = get_the_ID();
          $lead = get_post_meta($post_id, "lead", true);
          $post_terms = get_the_terms($post_id, 'news_category');
        ?>
          <div class="group" id="n<?php echo $post_id; ?>">
            <h2 class="flex aiC fS sp-column group__ttl gap20">
              <time class="time"><?php the_field('news_date'); ?></time>
              <div class="ttl"><?php the_title(); ?></div>
            </h2>
            <div class="group__txt">
              <?php the_content(); ?>
            </div>
          </div>
        <?php endwhile; ?>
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
      <!-- <div class="group">
        <h2 class="flex aiC sp-reverse group__ttl">
          <div class="ttl">冬期休業のお知らせ</div>
          <div class="flex jcE aiC date">
            <time class="time">2024/00/00</time>
            <span class="cat">お役立ちコラム</span>
            <span class="cat">お役立ちコラム</span>
          </div>
        </h2>
        <div class="group__txt">
          <p>誠に勝手ながら、弊社では下記の期間を冬期休業期間とさせていただきます。<br>ご迷惑をおかけいたしますが、何卒ご理解いただきますようお願いいたします。</p>
          <p>期間中にいただいたお問い合わせにつきましては、2025年1月6日（月）より順次回答いたします。</p>
        </div>
      </div> -->
    </div>
  </section>

</main>

<?php get_footer(); ?>