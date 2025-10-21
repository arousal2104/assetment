<?php if (!empty($_SESSION['site_view'])) : ?>
  <?php get_header($_SESSION['site_view']); ?>
<?php else : ?>
  <?php get_header(); ?>
<?php endif; ?>

<main class="support">

  <section class="hero-lower md core">
    <div class="containers">
      <div class="breadcrumb">
        <ul class="flex fS">
          <li><a href="<?php echo esc_url(home_url('/')); ?>">TOP</a></li>
          <li>サポート</li>
        </ul>
      </div>
      <h1 class="ttl-primary-lower">導入時のサポート</h1>
      <div class="hero-lower__lead">Assetment Neoをご利用される方に安心して導入できるよう、<br class="pc-only">さまざまなサポートメニューをご用意しています。</div>
    </div>
  </section>

  <section class="intro">
    <div class="containers-s">
      <h2 class="ttl-secondary">お客様ごとに担当スタッフを配置。<br class="sp-only">寄り添った導入支援を行います。</h2>
      <div class="flex aiC">
        <figure class="intro__img"><img src="<?php echo assets_path() ?>img/support/img-intro.webp" alt="お客様ごとに担当スタッフを配置。寄り添った導入支援を行います。" loading="lazy" decoding="async" width="490" height="283"></figure>
        <div class="intro__box">お客様ごとに担当のスタッフを配置し、お客様一社一社に寄り添った支援をさせていただきます。<br><b>数百社におよぶ当社の経験</b>（<a href="<?php echo esc_url(home_url('/')); ?>casestudy/">導入実績はこちら</a>）をもとに、御社専任の担当スタッフがお客様の現状や要望をヒアリングしながら運用のポイントをお伝えしますので、無理なく導入を進めることが可能です。</div>
      </div>
    </div>
  </section>

  <section class="menu">
    <div class="containers-s">
      <h2 class="ttl-secondary">導入時のサポートメニュー</h2>
      <ul class="flex item mb0">
        <li class="item__box">
          <h3 class="item__box--ttl">タスクの検討</h3>
          <figure class="item__box--img"><img src="<?php echo assets_path() ?>img/support/img-menu01.svg" alt="タスクの検討" loading="lazy" decoding="async" width="320" height="160"></figure>
          <div class="item__box--txt">社内資産管理を円滑に行うためのタスクを当社からご提案。タスクリストを参考にしていただきながら、お客様の現状に最適な「やるべきこと」を整理・検討していただきます。</div>
        </li>
        <li class="item__box">
          <h3 class="item__box--ttl">初期設定方法のレクチャー</h3>
          <figure class="item__box--img"><img src="<?php echo assets_path() ?>img/support/img-menu02.svg" alt="初期設定方法のレクチャー" loading="lazy" decoding="async" width="320" height="160"></figure>
          <div class="item__box--txt">Assetment Neo を利用する際に必要な初期設定や機能概要などをレクチャーいたします。<br><small>例）管理対象物の定義、管理項目の定義、権限の設定など。</small></div>
        </li>
        <li class="item__box">
          <h3 class="item__box--ttl">各種機能、操作方法の説明</h3>
          <figure class="item__box--img"><img src="<?php echo assets_path() ?>img/support/img-menu03.svg" alt="各種機能、操作方法の説明" loading="lazy" decoding="async" width="320" height="160"></figure>
          <div class="item__box--txt">各種機能の詳細な活用方法、画面の操作方法などを、マニュアルを交えながらご説明いたします。</div>
        </li>
        <li class="item__box">
          <h3 class="item__box--ttl">データ移行方法のアドバイス</h3>
          <figure class="item__box--img"><img src="<?php echo assets_path() ?>img/support/img-menu04.svg" alt="データ移行方法のアドバイス" loading="lazy" decoding="async" width="320" height="160"></figure>
          <div class="item__box--txt">既存データをAssetment Neoに移行したい場合の方法や注意点をお伝えします。</div>
        </li>
        <li class="item__box">
          <h3 class="item__box--ttl">ラベル貼付のアドバイス</h3>
          <figure class="item__box--img"><img src="<?php echo assets_path() ?>img/support/img-menu05.svg" alt="ラベル貼付のアドバイス" loading="lazy" decoding="async" width="320" height="160"></figure>
          <div class="item__box--txt">これから新たにラベルを貼付したい場合、ラベル貼付のポイントや注意点についてアドバイスいたします。</div>
        </li>
        <li class="item__box">
          <h3 class="item__box--ttl">運用相談</h3>
          <figure class="item__box--img"><img src="<?php echo assets_path() ?>img/support/img-menu06.svg" alt="運用相談" loading="lazy" decoding="async" width="320" height="160"></figure>
          <div class="item__box--txt">お客様の運用に合ったシステムの使い方や、運用時の課題の解決方法などについて、当社の豊富な経験にもとづきご提案いたします。</div>
        </li>
      </ul>
    </div>
  </section>

  <section class="cost">
    <div class="containers-s">
      <dl class="flex aiC jcC gap60 cost__box">
        <dt>導入時のサポート料金</dt>
        <dd>200,000<span> 円</span><small>（税抜）</small></dd>
      </dl>
    </div>
  </section>

  <section class="other">
    <div class="containers-s">
      <h2 class="ttl-secondary">その他のサポートメニュー</h2>
      <a href="<?php echo esc_url(home_url('/')); ?>support/operation/" class="other__box">
        <dl class="flex aiC">
          <dt><img src="<?php echo assets_path() ?>img/support/img-other.svg" alt="運用時のサポート" loading="lazy" decoding="async" width="251" height="162"></dt>
          <dd>
            <h3 class="other__box--ttl">運用時のサポート</h3>
            <div class="other__box--txt">システム導入後も、お問い合わせへの対応やFAQコンテンツの充実、定期的なバージョンアップなどで全面的にサポートいたします。</div>
            <div class="view">詳しく見る</div>
          </dd>
        </dl>
      </a>
    </div>
  </section>

  <h2 class="ttl-secondary">ご利用前のよくある質問、<br class="sp-only">お問い合わせはこちらから</h2>
  <?php get_template_part('template-parts/inquiry'); ?>

</main>

<?php get_footer(); ?>