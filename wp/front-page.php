<?php if (!empty($_SESSION['site_view'])) : ?>
  <?php get_header($_SESSION['site_view']); ?>
<?php else : ?>
  <?php get_header(); ?>
<?php endif; ?>
<main class="top">

  <section class="hero">
    <div class="inner">
      <div class="containers">
        <div class="hero__box">
          <h1 class="ttl-primary"><span>社内資産の</span><br>管理業務<span>を</span>効率化</h1>
          <ul class="flex jcC gap20 inherit hero__box--sub">
            <li>社内資産に<br>ラベルを貼って棚卸</li>
            <li>社内の台帳を<br>まとめて一元管理</li>
          </ul>
          <div class="flex jcC gap20 hero__box--btn">
            <a href="<?php echo esc_url(home_url('/')); ?>materials/" class="more">資料ダウンロード</a>
            <a href="<?php echo esc_url(home_url('/')); ?>contact/" class="more red">まずは相談する</a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="regarding">
    <div class="containers-s">
      <h2 class="ttl-secondary">Assetment Neo とは</h2>
      <div class="lead">Assetment Neoは、いろいろなモノにラベル（バーコードやQRコード、RFID）を貼付し、<br class="pc-only">それぞれの台帳を一元管理できる、社内資産管理に特化したクラウドサービスです。</div>
      <div class="flex gap30">
        <dl class="card">
          <dt class="card__ttl">社内のあらゆる資産台帳を一元管理！</dt>
          <dd class="card__box">
            <figure class="card__box--img"><img src="<?php echo assets_path() ?>img/top/img-regarding01.webp" alt="社内のあらゆる資産台帳を一元管理！" loading="lazy" decoding="async" width="420" height="210"></figure>
            <div class="card__box--txt"><b>管理したい内容が異なる複数の資産台帳を、まとめて一元管理できます。</b>すべての資産に共通する棚卸業務においても、複数の台帳をまたいで管理することが可能です。</div>
          </dd>
        </dl>
        <dl class="card">
          <dt class="card__ttl">ラベルを活用した棚卸を実現！</dt>
          <dd class="card__box">
            <figure class="card__box--img"><img src="<?php echo assets_path() ?>img/top/img-regarding02.webp" alt="ラベルを活用した棚卸を実現！" loading="lazy" decoding="async" width="420" height="210"></figure>
            <div class="card__box--txt">社内の資産にラベルを貼り、リーダーでラベルをスキャンする棚卸が行えます。読み取りを効率化することで、<b>棚卸の作業負担を通常の5分の1にまで軽減できます。</b></div>
          </dd>
        </dl>
        <dl class="card">
          <dt class="card__ttl">「資産管理」の専門家集団が開発！</dt>
          <dd class="card__box">
            <figure class="card__box--img">
              <a data-fancybox href="<?php echo assets_path() ?>img/top/img-regarding03.webp" class="image"><img src="<?php echo assets_path() ?>img/top/img-regarding03.webp" alt="「資産管理」の専門家集団が開発！" loading="lazy" decoding="async" width="393" height="262"></a>
            </figure>
            <div class="card__box--txt">表面的な業務機能だけでなく、<b>頻繁に発生する組織変更の対応や、複数拠点における業務への考慮、組織間における責任分解点など、</b>ほかではあまり考慮されない部分についても考え抜かれたシステムです。</div>
          </dd>
        </dl>
        <dl class="card">
          <dt class="card__ttl">資産管理に必要な機能が豊富！</dt>
          <dd class="card__box">
            <figure class="card__box--img"><img src="<?php echo assets_path() ?>img/top/img-regarding04.webp" alt="資産管理に必要な機能が豊富！" loading="lazy" decoding="async" width="420" height="210"></figure>
            <div class="card__box--txt">Assetment Neoは、<b>「情シス部門のパソコン管理」や「経理部門の固定資産管理」など、</b>その業務に特化した管理機能が充実しています。</div>
          </dd>
        </dl>
      </div>
    </div>
  </section>

  <section class="lineup">
    <div class="containers-s">
      <h2 class="ttl-secondary">各部門のニーズと業務に合わせた<br class="sp-only">ラインナップ</h2>
      <div class="flex gap30 item mb0">
        <a href="<?php echo esc_url(home_url('/')); ?>is/" class="item__box">
          <div class="item__box--sub">情報システム部門に</div>
          <h3 class="item__box--ttl">Assetment Neo<br><img src="<?php echo assets_path() ?>img/top/for.svg" alt="for" loading="lazy" decoding="async" width="39" height="29">情シス</h3>
          <div class="item__box--txt">セキュリティ対策につながる物品管理と棚卸を実現</div>
          <div class="item__box--btn">詳しく見る</div>
        </a>
        <a href="<?php echo esc_url(home_url('/')); ?>ac/" class="item__box">
          <div class="item__box--sub">経理部門に</div>
          <h3 class="item__box--ttl">Assetment Neo<br><img src="<?php echo assets_path() ?>img/top/for.svg" alt="for" loading="lazy" decoding="async" width="39" height="29">経理</h3>
          <div class="item__box--txt">正確で効率的な固定資産の棚卸を実現</div>
          <div class="item__box--btn">詳しく見る</div>
        </a>
        <a href="<?php echo esc_url(home_url('/')); ?>lending/" class="item__box">
          <div class="item__box--sub">持出・貸出管理部門に</div>
          <h3 class="item__box--ttl">Assetment Neo<br><img src="<?php echo assets_path() ?>img/top/for.svg" alt="for" loading="lazy" decoding="async" width="39" height="29">貸出</h3>
          <div class="item__box--txt">社内・社外問わず、場所が移動する資産の管理に</div>
          <div class="item__box--btn">詳しく見る</div>
        </a>
      </div>
    </div>
  </section>

  <section class="usage">
    <div class="containers-s">
      <h2 class="ttl-secondary">ほかにもこんな使い方ができます</h2>
      <ul class="flex gap30 card">
        <li class="card__box">
          <div class="card__box--sub v1">総務担当者に</div>
          <h3 class="card__box--ttl">什器・備品管理</h3>
          <div class="card__box--txt">什器・備品などの総務管轄の資産台帳を一元管理し、<b>資産の有効活用、無駄遣いの抑制を実現</b></div>
        </li>
        <li class="card__box">
          <div class="card__box--sub v2">購買担当者に</div>
          <h3 class="card__box--ttl">リース契約管理</h3>
          <div class="card__box--txt">リース契約の期限管理や、物件ごとの費用管理で、<b>手続き漏れや無駄な支払いを防止</b></div>
        </li>
        <li class="card__box">
          <div class="card__box--sub v3">修理・点検担当者に</div>
          <h3 class="card__box--ttl">点検管理</h3>
          <div class="card__box--txt">測定器などの校正管理や定期点検管理に。点検予定日のお知らせ通知で<b>点検漏れを防止</b></div>
        </li>
      </ul>
      <div class="bubble"><span>「こんな管理はできる？」などのご相談は<br class="sp-only">お気軽にご連絡ください</span></div>
      <a href="<?php echo esc_url(home_url('/')); ?>contact/" class="more red">お問い合わせはこちら</a>
    </div>
  </section>
  <?php
  $paged = get_query_var('paged') ? get_query_var('paged') : 1;
  $args = array(
    'post_type' => 'casestudy',
    'posts_per_page' => 3,
    'paged' => $paged,
    'order' => 'DESC',
    'orderby' => 'post_date',
  );
  $the_query = new WP_Query($args);
  if ($the_query->have_posts()) :
  ?>
    <section class="voice">
      <div class="containers-s">
        <h2 class="ttl-secondary"><b>700</b>社・<b>80</b>万人のお客様に<br class="sp-only">ご利用いただいています</h2>
        <div class="flex card">
          <?php
          while ($the_query->have_posts()) : $the_query->the_post();
            $post_id = get_the_ID();
            $lead = get_post_meta($post_id, "list_lead", true);
            $post_terms = get_the_terms($post_id, 'casestudy_category');
          ?>
            <a href="<?php the_permalink(); ?>" class="card__box">
              <figure class="card__box--img"><?php the_post_thumbnail(); ?></figure>
              <!-- <div class="card__box--cat">
                <?php if ($post_terms) : ?>
                  <?php foreach ($post_terms as $post_term) : ?>
                    <span><?php echo esc_html($post_term->name); ?></span>
                  <?php endforeach; ?>
                <?php endif; ?>
              </div> -->
              <div class="card__box--ttl"><?php the_title(); ?></div>
              <div class="card__box--txt"><?php echo wp_kses($lead, $allowed_html); ?></div>
              <div class="card__box--btn">続きを見る</div>
            </a>
          <?php endwhile; ?>
        </div>
        <a href="<?php echo esc_url(home_url('/')); ?>casestudy/" class="more gray">販売実績と導入事例をもっと見る</a>
      </div>
    </section>
  <?php endif; ?>
  <section class="difference">
    <div class="containers-s">
      <h2 class="ttl-secondary">IT資産管理ツールや<br class="sp-only">固定資産管理システムとの違い</h2>
      <div class="lead">Assetment Neoは棚卸などの物品管理に特化したシステムです。<br>IT資産管理ツールや固定資産管理システムだけでは把握しきれない「資産そのものがあるかどうか」の情報を押さえ、<br>両製品と連携して使うことで、お互いの強い部分を引き出し、より適正な管理が行えるようになります。</div>
      <figure class="difference__img">
        <a data-fancybox href="<?php echo assets_path() ?>img/top/img-difference.webp" class="image">
          <img src="<?php echo assets_path() ?>img/top/img-difference.webp" alt="IT資産管理ツールや固定資産管理システムとの違い" loading="lazy" decoding="async" width="690" height="450">
        </a>
      </figure>
    </div>
  </section>

  <section class="each-column">
    <div class="containers-s">
      <h2 class="ttl-secondary">社内資産管理のノウハウを<br class="sp-only">発信しています。</h2>
      <?php get_template_part('template-parts/each', 'column'); ?>
    </div>
  </section>

  <?php
  $paged = get_query_var('paged') ? get_query_var('paged') : 1;
  $args = array(
    'post_type' => 'news',
    'posts_per_page' => 5,
    'paged' => $paged,
    'orderby' => 'meta_value',
    'meta_key' => 'news_date',
    'order' => 'desc'
  );
  $the_query = new WP_Query($args);
  if ($the_query->have_posts()) :
  ?>
    <section class="sec-news">
      <div class="containers-s">
        <h2 class="ttl-secondary">ニュース</h2>
        <?php
        while ($the_query->have_posts()) : $the_query->the_post();
          $post_id = get_the_ID();
          $lead = get_post_meta($post_id, "lead", true);
          $post_terms = get_the_terms($post_id, 'news_category');
        ?>
          <?php if (empty(get_field('url'))) : ?>
            <a href="/news/#n<?php echo $post_id; ?>" class="sec-news__box">
            <?php else: ?>
              <a href="<?php the_field('url'); ?>" class="sec-news__box">
              <?php endif; ?>
              <dl class="flex aiC gap30 sec-news__box--item">
                <dt class="flex aiC gap20 sp-fS">
                  <time class="time"><?php the_field('news_date'); ?></time>
                  <?php if ($post_terms) : ?>
                    <?php foreach ($post_terms as $post_term) : ?>
                      <span class="cat"><?php echo esc_html($post_term->name); ?></span>
                    <?php endforeach; ?>
                  <?php endif; ?>
                </dt>
                <dd><?php the_title(); ?></dd>
              </dl>
              </a>

            <?php endwhile; ?>


            <a href="<?php echo esc_url(home_url('/')); ?>news/" class="more white">その他のニュースを見る</a>
      </div>
    </section>
  <?php endif; ?>
  <h2 class="ttl-secondary pt100">社内資産管理システムの導入を<br class="sp-only">ご検討中の方へ</h2>
  <?php get_template_part('template-parts/inquiry'); ?>

</main>

<?php get_footer(); ?>