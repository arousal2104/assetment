<?php get_header("lending"); ?>

<main class="reason">

  <section class="hero-lower core">
    <div class="containers">
      <div class="breadcrumb">
        <ul class="flex fS">
          <li><a href="<?php echo esc_url(home_url('/')); ?>">TOP</a></li>
          <li><a href="<?php echo esc_url(home_url('/')); ?>lending/">Assetment Neo for 貸出</a></li>
          <li>選ばれる理由</li>
        </ul>
      </div>
      <h1 class="ttl-primary-lower">貸出管理のシーンで選ばれる理由</h1>
      <div class="hero-lower__lead">Assetment Neo for 貸出が、場所が移動する資産の貸出管理において<br class="pc-only">多くの企業様から選ばれている理由をご紹介します。</div>
    </div>
  </section>

  <section class="worry">
    <div class="containers">
      <h2 class="ttl-secondary">貸出専任者がいる企業様から<br class="sp-only">高い評価をいただいています。</h2>
      <h3 class="worry__ttl">このようなお悩みはありませんか？</h3>
      <ul class="flex jcC gap30 worry__box">
        <li class="core">機材の貸し出しを申請する<br class="pc-only">依頼者への対応が大変・・・</li>
        <li class="core">貸出（出庫）時や返却時の<br class="pc-only">チェックのために、モノに<br class="pc-only">通し番号を振らなきゃ・・・</li>
        <li class="core">貸出機材のExcel管理に<br class="pc-only">限界を感じている・・・</li>
      </ul>
      <div class="worry__txt">
        <p>このようなモノの貸出にともなう課題は、Assetment Neoで解決できます。</p>
        <p>Assetment Neoは、バーコードやQRコードなどのラベル、あるいはRFIDのICタグを活用して、さまざまな社内資産の貸出管理が行えるシステムです。<br>特に専任者が対応するような煩雑な業務において、強力にサポートします。</p>
      </div>
    </div>
  </section>

  <section class="beige topic">
    <div class="containers-s">
      <h2 class="ttl-secondary">貸出管理のシーンで選ばれる5つの理由</h2>
      <ul class="flex card jcC">
        <li class="card__box v1">
          <figure class="card__box--img"><img src="<?php echo assets_path() ?>img/reason/img-topic08.svg" alt="貸出の専任担当者を強力にサポート" loading="lazy" decoding="async" width="126" height="126"></figure>
          <h3 class="card__box--ttl">貸出の専任担当者を<br>強力にサポート</h3>
          <div class="card__box--txt">貸出機材を申請・依頼する人への対応や、出荷担当者や社外倉庫とのやりとりなど、煩雑な業務を強力にサポートします。</div>
          <a href="<?php echo esc_url(home_url('/')); ?>lending/assist/" class="txt-link non">詳しく見る</a>
        </li>
        <li class="card__box v2">
          <figure class="card__box--img"><img src="<?php echo assets_path() ?>img/reason/img-topic09.svg" alt="複数ロケーションの倉庫に対応、大規模な管理も可" loading="lazy" decoding="async" width="126" height="126"></figure>
          <h3 class="card__box--ttl">複数ロケーションの倉庫に対応、大規模な管理も可</h3>
          <div class="card__box--txt">複数ロケーションを想定した倉庫別の在庫状況や、倉庫間移動に対応しています。<br>大規模な貸出機材の管理も多数実績があります。</div>
        </li>
        <li class="card__box v3">
          <figure class="card__box--img"><img src="<?php echo assets_path() ?>img/reason/img-topic07.svg" alt="他にない圧倒的な充実機能" loading="lazy" decoding="async" width="126" height="126"></figure>
          <h3 class="card__box--ttl">他にない<br>圧倒的な充実機能</h3>
          <div class="card__box--txt"><b>「カレンダー表示」、「機材の空き検索」・「セット品での予約」・「貸出申請機能」・「連続貸し出し不可の設定」</b>など多様な業務要件に対応しています。</div>
          <a href="<?php echo esc_url(home_url('/')); ?>lending/function/" class="txt-link non">機能一覧を見る</a>
        </li>
        <li class="card__box v4">
          <figure class="card__box--img"><img src="<?php echo assets_path() ?>img/reason/img-topic02.svg" alt="はじめての方でも安心・充実のサポート" loading="lazy" decoding="async" width="126" height="126"></figure>
          <h3 class="card__box--ttl">はじめての方でも安心・充実のサポート</h3>
          <div class="card__box--txt"><b>初めてシステムを導入する企業様でも安心してお使いいただけるよう、管理のポイントを重点的にお伝えしサポート</b>いたします。</div>
          <a href="<?php echo esc_url(home_url('/')); ?>support/" class="txt-link non">導入時のサポートを見る</a>
        </li>
        <li class="card__box v5">
          <figure class="card__box--img"><img src="<?php echo assets_path() ?>img/reason/img-topic03.svg" alt="700社を超える実績に裏付けされた信頼" loading="lazy" decoding="async" width="126" height="126"></figure>
          <h3 class="card__box--ttl">700社を超える実績に<br>裏付けされた信頼</h3>
          <div class="card__box--txt">業種・業界を問わずさまざまな企業様に導入いただいています。実績は700社を超え、多くのお客様から高い評価を得ています。</div>
          <a href="<?php echo esc_url(home_url('/')); ?>casestudy/" class="txt-link non">実績・事例を見る</a>
        </li>
      </ul>
    </div>
  </section>

  <?php get_template_part( 'template-parts/inquiry', 'lending' ); ?>

</main>

<?php get_footer(); ?>