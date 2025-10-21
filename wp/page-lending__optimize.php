<?php get_header("lending"); ?>

<main class="optimize">

  <section class="hero-col2">
    <div class="containers flex aiC sp-reverse">
      <div class="breadcrumb">
        <ul class="flex fS">
          <li><a href="<?php echo esc_url(home_url('/')); ?>">TOP</a></li>
          <li><a href="<?php echo esc_url(home_url('/')); ?>lending/">Assetment Neo for 貸出</a></li>
          <li>ラベル管理で貸出・返却業務を効率化</li>
        </ul>
      </div>
      <div class="hero-col2__box">
        <div class="hero-col2__box--sub">「貸出・返却業務をもっと楽にしたい」という担当者様へ</div>
        <h1 class="ttl-primary-lower">ラベル管理で貸出・返却業務を効率化</h1>
        <div class="hero-col2__box--lead">バーコードやQRコード、RFIDで貸出・返却業務をもっと簡単に！</div>
        <figure class="hero-col2__img core sp-only"><img src="<?php echo assets_path() ?>img/optimize/img-hero.svg" alt="ラベル管理で貸出・返却業務を効率化" loading="lazy" decoding="async" width="441" height="270"></figure>
        <div class="flex fS hero-col2__box--btn">
          <a href="<?php echo esc_url(home_url('/')); ?>lending/materials/" class="more">資料ダウンロード</a>
          <a href="<?php echo esc_url(home_url('/')); ?>lending/contact/" class="more red">まずは相談する</a>
        </div>
      </div>
      <figure class="hero-col2__img core pc-only"><img src="<?php echo assets_path() ?>img/optimize/img-hero.svg" alt="ラベル管理で貸出・返却業務を効率化" loading="lazy" decoding="async" width="441" height="270"></figure>
    </div>
  </section>

  <section class="manage">
    <div class="containers-s">
      <h2 class="ttl-secondary">ラベルを使った貸出・返却のメリット</h2>
      <div class="lead mb60">貸出機材の一つひとつにラベル（バーコード、QRコード、RFIDなど）を貼付し管理することで、業務時間が大幅に削減でき、ミスも防止できます。ラベルを活用することで、<b>正確かつ簡単に</b>貸出・持出管理を行うことができます。</div>
      <div class="flex card">
        <dl class="before">
          <dt>紙やExcelでの管理</dt>
          <dd>
            <figure><img src="<?php echo assets_path() ?>img/optimize/before.svg" alt="紙やExcelでの管理" loading="lazy" decoding="async" width="276" height="106"></figure>
            <ul>
              <li>在庫問い合わせが入るたびに、Excelで確認しているため、ヒューマンエラーが起こりやすい</li>
              <li>貸出・返却時には、転記や更新作業が発生するため手間もかかる</li>
            </ul>
          </dd>
        </dl>
        <dl class="after">
          <dt>ラベル管理</dt>
          <dd>
            <figure><img src="<?php echo assets_path() ?>img/optimize/after.svg" alt="ラベル管理" loading="lazy" decoding="async" width="276" height="106"></figure>
            <ul>
              <li>ラベルを添付した機器をシステムを一元管理できるため、正確かつ簡単に在庫状況を把握できる</li>
              <li>貸出・返却時にラベルスキャンをするだけなので、大幅に工数が削減できる</li>
            </ul>
          </dd>
        </dl>
      </div>
    </div>
  </section>

  <section class="return">
    <div class="containers-s">
      <h2 class="ttl-secondary">貸出時・返却時の利用シーン</h2>
      <div class="lead mb60">貸出機材にラベルを貼付し、スキャンすることで、貸出時と返却時の作業の負担を軽減します。</div>
      <div class="flex jcC card">
        <dl class="card__box">
          <dt class="card__box--ttl">貸出時</dt>
          <dd class="card__box--txt">
            <ul class="flex inherit">
              <li>
                <a data-fancybox href="<?php echo assets_path() ?>img/optimize/img-return01.webp" class="image">
                  <img src="<?php echo assets_path() ?>img/optimize/img-return01-s.webp" alt="貸出時" loading="lazy" decoding="async" width="284" height="178" class="non">
                </a>
                <figcaption>出荷対象一覧(左)・貸出表（出荷指示書）(右)</figcaption>
              </li>
              <li class="scan"><img src="<?php echo assets_path() ?>img/optimize/img-return03.svg" alt="スキャン" loading="lazy" decoding="async" width="85" height="163"></li>
            </ul>
            <div>当日の出荷対象一覧から、出荷先ごとの貸出票（出荷指示書）を印刷し、梱包時にラベルをスキャン。最後に積み込みをして発送します。毎回、貸出管理者からの指示を仰ぐ必要はありません。</div>
          </dd>
        </dl>
        <dl class="card__box v2">
          <dt class="card__box--ttl">返却時</dt>
          <dd class="card__box--txt">
            <ul class="flex inherit">
              <li class="scan"><img src="<?php echo assets_path() ?>img/optimize/img-return03.svg" alt="スキャン" loading="lazy" decoding="async" width="85" height="163"></li>
              <li>
                <a data-fancybox href="<?php echo assets_path() ?>img/optimize/img-return02.webp" class="image">
                  <img src="<?php echo assets_path() ?>img/optimize/img-return02.webp" alt="返却時" loading="lazy" decoding="async" width="284" height="178">
                </a>
                <figcaption>未返却資産の管理画面</figcaption>
              </li>
            </ul>
            <div>返却された機材はすべてラベルスキャンをすることで、未返却の機材を把握することができ、貸出先への確認・催促内容も明確になります。</div>
          </dd>
        </dl>
      </div>
    </div>
  </section>

  <section class="correspondence">
    <div class="containers-s">
      <h2 class="ttl-secondary">各種ラベル、リーダーに対応</h2>

      <div class="flex aiC gap40 intro">
        <figure class="intro__img"><img src="<?php echo assets_path() ?>img/optimize/img-intro.svg" alt="各種ラベル、リーダーに対応" loading="lazy" decoding="async" width="500" height="250"></figure>
        <div class="intro__txt">Assetment Neo は、一次元のバーコードやQRコードだけでなく、数メートル離れた場所からでもスキャンできるRFIDのICタグによる実績も多くありますので、用途に合わせたご提案が可能です。</div>
      </div>

      <div class="card">
        <h3 class="card__ttl"><span>梱包保管してあるものを貸し出す場合<br class="sp-only">RFIDがおすすめ！</span></h3>
        <dl class="flex aiC card__box">
          <dt class="card__box--img"><img src="<?php echo assets_path() ?>img/optimize/img-card.svg" alt="開梱せずに中身を読み取ることができるので手間も削減！" loading="lazy" decoding="async" width="250" height="190"></dt>
          <dd class="card__box--txt">
            <div class="ttl">開梱せずに中身を読み取ることができるので<br class="sp-only">手間も削減！</div>
            <div class="txt">バーコードラベルの場合は、いちいち箱を開梱してラベルを読み取る必要がありますが、非接触で一気読みが可能なRFIDなら開梱不要。箱が複数積まれていたとしても、外側からまとめて一気にスキャンすることができます。<br>そのため貸出時（出庫）の作業が大幅削減となります。</div>
          </dd>
        </dl>
      </div>

      <div class="brand">
        <div class="brand__in">
          <h3 class="brand__ttl">Assetment Neo for 貸出で<br>貸出・返却業務を効率化しませんか？</h3>
          <div class="brand__txt">紙やExcelで貸出・返却業務を管理していると、工数がかかるだげでなくヒューマンエラーも発生しがちです。<br>Assetment Neo for 貸出は、業務時間の削減だけでなく、<b>正確かつ簡単に貸出管理が行えるシステム</b>です。</div>
          <a href="<?php echo esc_url(home_url('/')); ?>lending/" class="more red">Assetment Neo for 貸出の詳細はこちら</a>
        </div>
      </div>

    </div>
  </section>

  <section class="each-column">
    <div class="containers-s">
      <h2 class="ttl-secondary">貸出管理のノウハウコラム</h2>
      <div class="lead">正確で効率的な貸出管理を実現するためのノウハウを配信中です。</div>
      <?php get_template_part( 'template-parts/each', 'column' ); ?>
    </div>
  </section>

  <?php get_template_part( 'template-parts/inquiry', 'lending' ); ?>

</main>

<?php get_footer(); ?>