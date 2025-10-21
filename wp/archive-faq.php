<?php
$args = array(
  'taxonomy' => 'faq_category',
);
$categories = get_categories($args);
?>


<?php if (!empty($_SESSION['site_view'])) : ?>
  <?php get_header($_SESSION['site_view']); ?>
<?php else : ?>
  <?php get_header(); ?>
<?php endif; ?>

<main class="faq">

  <section class="hero-lower md core">
    <div class="containers">
      <div class="breadcrumb">
        <ul class="flex fS">
          <li><a href="<?php echo esc_url(home_url('/')); ?>">TOP</a></li>
          <li>よくある質問</li>
        </ul>
      </div>
      <h1 class="ttl-primary-lower">よくあるご質問</h1>
      <div class="hero-lower__lead">Assetment Neoについて、カテゴリごとによくいただくご質問をまとめました。</div>
    </div>
  </section>

  <?php if (!empty($categories)) : ?>
    <section class="faq-anc">
      <div class="containers">
        <ul class="flex inherit gap30">
          <?php foreach ($categories as $category) : ?>
            <li><a href="#<?php echo esc_html($category->slug); ?>"><?php echo esc_html($category->name); ?></a></li>
          <?php endforeach; ?>
        </ul>
      </div>
    </section>
  <?php endif; ?>
  <section class="faq__box">
    <div class="containers">

      <?php if (!empty($categories)) : ?>
        <?php foreach ($categories as $category) : ?>
          <div id="<?php echo esc_html($category->slug); ?>" class="area">
            <h2 class="area__ttl"><?php echo esc_html($category->name); ?></h2>
            <?php
            $term_id = esc_html($category->term_id);
            $paged = get_query_var('paged') ? get_query_var('paged') : 1;
            $args = array(
              'post_type' => 'faq',
              'posts_per_page' => -1,
              'paged' => $paged,
              'order' => 'DESC',
              'orderby' => 'post_date',
              'post_status' => 'publish',
              'tax_query'  => array(
                'relation'  => 'AND',
                array(
                  'taxonomy' => 'faq_category',
                  'field' => 'term_id',
                  'terms' => array($term_id),
                  'operator' => 'IN',
                ),
              ),
            );
            $the_query = new WP_Query($args);
            if ($the_query->have_posts()) :
            ?>
              <?php
              while ($the_query->have_posts()) : $the_query->the_post();
                $post_id = get_the_ID();
              ?>
                <dl>
                  <dt class="question">
                    <h3 class="question__ttl"><?php the_title(); ?></h3>
                  </dt>
                  <dd class="answer"><?php the_content(); ?></dd>
                </dl>
              <?php endwhile; ?>
            <?php endif; ?>

          </div>
        <?php endforeach; ?>
      <?php endif; ?>

    </div>
  </section>

  <h2 class="ttl-secondary pt100">社内資産管理システムの導入を<br class="sp-only">ご検討中の方へ</h2>
  <?php get_template_part('template-parts/inquiry'); ?>

</main>

<?php get_footer(); ?>