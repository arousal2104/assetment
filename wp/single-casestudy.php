<?php
$post_id = $post->ID;
$post_terms = get_the_terms($post_id, 'casestudy_category');
foreach ($post_terms as $post_term) {
  $term_id[] = $post_term->term_id;
}
?>
<?php if (!empty($_SESSION['site_view'])) : ?>
  <?php get_header($_SESSION['site_view']); ?>
<?php else : ?>
  <?php get_header(); ?>
<?php endif; ?>

<main class="sng-case">

  <section class="hero-non">
    <div class="containers">
      <div class="breadcrumb">
        <ul class="flex fS">
          <li><a href="<?php echo esc_url(home_url('/')); ?>">TOP</a></li>
          <li><a href="<?php echo esc_url(home_url('/')); ?>casestudy/">実績・事例</a></li>
          <li><?php echo strip_tags(get_the_title()); ?></li>
        </ul>
      </div>
    </div>
  </section>

  <section class="article">
    <div class="containers-s">
      <div class="intro">
        <div class="flex aiC intro__box">
          <div class="intro__box--ttl">
            <h2 class="intro__ttl"><?php the_title(); ?></h2>
            <h1><?php echo get_field('detail_title'); ?></h1>
            <div><?php echo get_field('lead'); ?></div>
          </div>
          <figure class="intro__box--img"><?php the_post_thumbnail(); ?></figure>
        </div>
      </div>
      <article class="details">
        <?php the_content(); ?>
      </article>
      <div class="note">※導入事例の他所への引用はご遠慮ください　<a href="https://assetment-test.tmedia.jp/content/">コンテンツの引用・転載について</a></div>
      <!-- <div class="intro">
        <div class="flex aiC intro__box">
          <div class="intro__box--ttl">
            <h2 class="intro__ttl">株式会社リコー様</h2>
            <h1>フルオーダーメイドのシステムからAssetment Neoへ移行。クラウド製品でも現物管理の改善ができました。</h1>
            <div>経理センター　経理企画室　齋藤 貴代子様<br>コーポレートIT統括センター　ERP展開推進室　渡邉 朋樹様<br>JRITS　首都圏第2開発センター　第3開発部　大貫 眞矢様</div>
          </div>
          <figure class="intro__box--img"><img src="<?php echo assets_path() ?>img/casestudy/img-sng.webp" alt="株式会社リコー様" loading="lazy" decoding="async" width="330" height="220"></figure>
        </div>
      </div> -->
      <!-- <article class="details">
        <div class="details__box">
          <h2 class="details__box--ttl">Assetment Neoを導入されるに至った経緯をお聞かせください。</h2>
          <div class="details__box--txt">
            <p>リコーグループが掲げる、従業員の新たなワークスタイルを実現する「働き方変革」のために、これまで利用してきたNotesの移行プロジェクトが発足しました。大がかりな移行プロジェクトの中で、経理部門ではNotes移行による固定資産管理と新リース基準（IFRS16）に準拠したリース資産管理のしくみ作りがテーマのひとつとなっていました。</p>
            <p>中でも現物管理の面においては、棚卸が紙のリストで運用されていることが課題でした。固定資産やリース資産の数は、関連グループ会社も含めると20万件ほど。これらのリストを紙で出力し、現物を見ながらリストにチェックを入れ、さらにその紙を見ながら棚卸結果をシステムに登録するというのは、手間のかかる作業でした。</p>
            <p>この課題解決のために、現物管理を効率化できるクラウドサービスを探し始め、いくつかの候補の中からAssetment Neoを選びました。</p>
          </div>
        </div>
        <div class="details__box">
          <h2 class="details__box--ttl">Assetment Neoを選定されたポイントは何でしょうか。</h2>
          <div class="details__box--txt">
            <p>資産管理をするにあたり、資産情報をただ登録して終わりではなく、承認申請を回せることが当社の必須条件でした。他社の製品でもカスタマイズを依頼すれば対応可能だったかもしれませんが、Assetment Neoにはすでにワークフローの機能が備わっていることが決め手となりました。</p>
            <p>スマートフォンによる棚卸の機能も重視しました。iOSとAndroidの両方に対応していることも魅力的でした。</p>
          </div>
        </div>
        <div class="details__box">
          <h2 class="details__box--ttl">導入後の効果はいかがでしょうか。</h2>
          <div class="details__box--txt">
            <p>今までは複数のシステムを利用していることが原因で、一部の固定資産を重複して管理しなければならないという煩わしい状態が生じていました。これをAssetment Neoで一元管理する運用に変更しましたので、資産管理がスマートになったと思います。</p>
            <p>それから紙の棚卸からスマートフォンによる棚卸に変わったことで、棚卸にかかる時間がだいぶ削減されました。スマートフォンでラベルを読み取ってその場で情報登録ができるので、棚卸結果がシステムに反映されるまでのタイムラグがありません。管理画面上で棚卸状況の進捗確認もできるので、現場の人間だけでなく管理部門の作業効率も上がりました。</p>
            <p>また、添付できるファイルの情報量が旧システムより多くなったことで、資産そのものの画像以外にも、保管場所といった詳細情報も記録できることになり、棚卸時に資産を探す手間が減りました。</p>
            <p>副次的な効果として、状況確認が容易になったことで「この資産は何度か不明になっているので、ちゃんと探してくださいね」といった現場への依頼も行えるようになりました。棚卸を行うだけでなく、結果を確認して改善につなげるという流れが自然とできあがったのは良かったですね。</p>
            <p>ワークフローについては、オーダーメイドの旧システムと同じように問題なく運用できています。代理承認者を複数設定したときに、最終的に誰が決済したのか表示されない点が気になりましたが、直近のバージョンアップで改善していただけたので助かりました。<br>ワークフロー履歴が台帳に紐づいて見れることで、資産情報の把握もしやすくなりました。</p>
          </div>
        </div>
        <div class="details__box">
          <h2 class="details__box--ttl">アセットメント社の対応や、今後の方向性などがありましたらお願いいたします。</h2>
          <div class="details__box--txt">
            <p>今回のプロジェクトでは、クラウド（SaaS）製品のバージョンアップで影響を与えずに使うことを前提条件としていました。求める機能や制御の自由度を優先するならば、オーダーメイドのシステムのほうが圧倒的に勝ります。しかし独自システムにすればするほど、維持メンテナンスが自分たちの負担になり、さらには時代に合ったバージョンアップに対応できないという大きな欠点が出てきます。「スマートフォンによる棚卸」といった比較的新しい手法も、オーダーメイドのシステムでは実現できなかったかもしれません。</p>
            <p>導入後2回の棚卸を終え、運用はだいぶ落ち着いてきましたが、今後もより良い活用方法を模索していく予定です。これからもご協力をよろしくお願いします。</p>
          </div>
        </div>
        <table class="details__menu">
          <tr>
            <th colspan="2">株式会社リコー様</th>
          </tr>
          <tr>
            <th>本社所在地</th>
            <td>〒143-8555 東京都大田区中馬込1-3-6</td>
          </tr>
          <tr>
            <th>従業員数</th>
            <td>78,360名（連結、2022年3月31日現在）</td>
          </tr>
          <tr>
            <th>URL</th>
            <td>https://jp.ricoh.com/</td>
          </tr>
          <tr>
            <th>事業内容</th>
            <td>デジタルサービス、デジタルプロダクツ、グラフィックコミュニケーションズ、インダストリアルソリューションズその他</td>
          </tr>
        </table>
      </article> -->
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
    'post__not_in' => array($post_id),
    'tax_query'  => array(
      'relation'  => 'AND',
      array(
        'taxonomy' => 'casestudy_category',
        'field' => 'term_id',
        'terms' => $term_id,
        'operator' => 'IN',
      ),
    ),
  );
  $the_query = new WP_Query($args);
  if ($the_query->have_posts()) :
  ?>
    <section class="voice">
      <div class="containers-s">
        <h2 class="ttl-secondary">こちらの事例もご覧ください。</h2>
        <div class="flex card">

          <?php
          while ($the_query->have_posts()) : $the_query->the_post();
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
          <?php endwhile; ?>


        </div>
      </div>
    </section>
  <?php else : ?>
    <section class="voice">
      <div class="containers-s2"></div>
    </section>
  <?php endif; ?>

  <?php get_template_part('template-parts/inquiry');
  ?>

</main>

<?php get_footer(); ?>