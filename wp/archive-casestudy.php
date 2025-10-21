<?php if (!empty($_SESSION['site_view'])) : ?>
  <?php get_header($_SESSION['site_view']); ?>
<?php else : ?>
  <?php get_header(); ?>
<?php endif; ?>

<main class="casestudy">

  <section class="hero-lower md core">
    <div class="containers">
      <div class="breadcrumb">
        <ul class="flex fS">
          <li><a href="<?php echo esc_url(home_url('/')); ?>">TOP</a></li>
          <li>実績・事例</li>
        </ul>
      </div>
      <h1 class="ttl-primary-lower">実績・事例</h1>
      <div class="hero-lower__lead">実績 <span>700</span><small>社</small> 突破！<br>現在 <span>80</span><small>万人</small> のお客様にご利用いただいています。</div>
    </div>
  </section>

  <section class="marketing">
    <div class="containers-s">
      <h2 class="ttl-secondary">販売実績（一部）<br><small>※敬称略</small></h2>
      <div class="marketing__box">
        <ul class="flex marketing__box--list">
          <li>味の素AGF</li>
          <li>石屋製菓</li>
          <li>AGC</li>
          <li>エプソン販売</li>
          <li>オムロンヘルスケア</li>
          <li>神奈川県庁</li>
          <li>キッコーマンビジネスサービス</li>
          <li>京セラ</li>
          <li>銀座コージーコーナー</li>
          <li>サイバーエージェント</li>
          <li>サイバートラスト</li>
          <li>島村楽器</li>
          <li>白百合女子大学</li>
          <li>住友重機械工業</li>
          <li>セコムトラストシステムズ</li>
          <li>ダイエー</li>
          <li>大正製薬</li>
          <li>大日本印刷</li>
          <li>タニタヘルスリンク</li>
          <li>千葉西総合病院</li>
          <li>東急百貨店</li>
          <li>トヨタシステムズ</li>
          <li>トライグループ</li>
          <li>ニコン</li>
          <li>日鉄ソリューションズ</li>
          <li>日本気象協会</li>
          <li>日本自動車連盟（JAF）</li>
          <li>日本たばこ産業</li>
          <li>日本電子計算</li>
          <li>バッファロー</li>
          <li>パナソニックホールディングス</li>
          <li>富士通クラウドテクノロジーズ</li>
          <li>フジテレビジョン</li>
          <li>ブックオフコーポレーション</li>
          <li>PayPay銀行</li>
          <li>ボストンコンサルティンググループ</li>
          <li>三井住友信託銀行</li>
          <li>三菱電機</li>
          <li>武蔵野美術大学</li>
          <li>メガネトップ</li>
          <li>ヤマト運輸</li>
          <li>ヤンマーホールディングス</li>
          <li>リコー</li>
          <li>レノボ・エンタープライズ・ソリューションズ</li>
        </ul>
        <div class="note">※取引先企業様名称の他所への引用はご遠慮ください</div>
      </div>
      <div class="marketing__summary">
        <h3 class="marketing__summary--ttl">実績700社突破！<br>現在80万人のお客様にご利用いただいています</h3>
        <ul class="flex jcC gap60 marketing__summary--graph">
          <li>
            <img src="<?php echo assets_path() ?>img/casestudy/img-marketing01.svg" alt="従業員規模別割合" loading="lazy" decoding="async" width="370" height="386">
            <div>3,000人を超える大手企業から200人未満の中堅企業まで、幅広い導入実績があります。100店舗を超える多拠点企業への実績も数多くあり、規模を問わず様々な企業様に導入いただいています。</div>
          </li>
          <li>
            <img src="<?php echo assets_path() ?>img/casestudy/img-marketing02.svg" alt="業種別割合" loading="lazy" decoding="async" width="370" height="386">
            <div>セキュリティ要件により情報通信業での導入が多い傾向にありますが、業種を特定しないのもこの製品の特長です。企業に”物”があれば、管理業務は必ず存在します。その業務をサポートするのがAssetment Neoです。</div>
          </li>
        </ul>
      </div>
    </div>
  </section>

  <section class="voice">
    <div class="containers-s">
      <h2 class="ttl-secondary">導入したお客様の声</h2>
      <div class="flex card">

        <?php
        $paged = get_query_var('paged') ? get_query_var('paged') : 1;
        $args = array(
          'post_type' => 'casestudy',
          'posts_per_page' => 9,
          'paged' => $paged,
          // 'order' => 'DESC',
          // 'orderby' => 'post_date',
        );
        $the_query = new WP_Query($args);
        if ($the_query->have_posts()) :
        ?>
          <?php
          $card_cnt = 0;
          while ($the_query->have_posts()) : $the_query->the_post();
            $card_cnt++;
            $post_id = get_the_ID();
            $lead = get_post_meta($post_id, "list_lead", true);
            $post_terms = get_the_terms($post_id, 'casestudy_category');
          ?>
            <a href="<?php the_permalink(); ?>" class="card__box">
              <figure class="card__box--img"><?php the_post_thumbnail(); ?></figure>
              <div class="card__box--cat">
                <?php if ($post_terms) : ?>
                  <?php foreach ($post_terms as $post_term) : ?>
                    <span><?php echo esc_html($post_term->name); ?></span>
                  <?php endforeach; ?>
                <?php endif; ?>
              </div>
              <div class="card__box--ttl"><?php the_title(); ?></div>
              <div class="card__box--txt"><?php echo wp_kses($lead, $allowed_html); ?></div>
              <div class="card__box--btn">続きを見る</div>
            </a>
            <?php
            if ($card_cnt == 3) {
              $card_cnt = 0;
            }
            ?>
          <?php endwhile; ?>
        <?php endif; ?>

      </div>
      <?php
      $card_class = "";
      if (!empty($card_cnt)) {
        $card_class = " even";
      }
      ?>
      <div class="note<?php echo $card_class; ?>">※導入事例の他所への引用はご遠慮ください　<a href="<?php echo esc_url(home_url('/')); ?>content/">コンテンツの引用・転載について</a></div>

      <?php
      $GLOBALS['wp_query']->max_num_pages = $the_query->max_num_pages;
      the_posts_pagination(array(
        'mid_size' => 1,
        'prev_text' => '<span></span>',
        'next_text' => '<span></span>'
      ));
      wp_reset_postdata();
      ?>
    </div>
  </section>

  <?php get_template_part('template-parts/inquiry'); ?>

</main>

<?php get_footer(); ?>