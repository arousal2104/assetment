<?php if (!empty($_SESSION['site_view'])) : ?>
  <?php get_header($_SESSION['site_view']); ?>
<?php else : ?>
  <?php get_header(); ?>
<?php endif; ?>

<main class="operation">

  <section class="hero-lower md core">
    <div class="containers">
      <div class="breadcrumb">
        <ul class="flex fS">
          <li><a href="<?php echo esc_url(home_url('/')); ?>">TOP</a></li>
          <li>運用時のサポート</li>
        </ul>
      </div>
      <h1 class="ttl-primary-lower">運用時のサポート</h1>
      <div class="hero-lower__lead">Assetment Neoが、社内に浸透し活用が進むよう全面的にサポートします</div>
    </div>
  </section>

  <section class="intro">
    <div class="containers-s">
      <h2 class="ttl-secondary">操作説明はもちろん、<br class="sp-only">運用相談も承ります。</h2>
      <div class="flex aiC">
        <figure class="intro__img"><img src="<?php echo assets_path() ?>img/operation/img-intro.webp" alt="操作説明はもちろん、運用相談も承ります。" loading="lazy" decoding="async" width="490" height="283"></figure>
        <div class="intro__box">システム導入後もお客様に安心してご利用いただけるよう、充実したサポートをご用意しています。<br>お問い合わせ対応をはじめ、運用相談への回答、多くご質問をいただく内容のFAQへの掲載、さらに日進月歩のセキュリティ対策も実施。<br>定期的なバージョンアップも行っており、より「使いやすく」「かゆいところに手が届く」システムとして強化していきます。</div>
      </div>
    </div>
  </section>

  <section class="menu">
    <div class="containers-s">
      <h2 class="ttl-secondary">運用時のサポートメニュー</h2>
      <ul class="flex jcC item mb0">
        <li class="item__box">
          <h3 class="item__box--ttl">お問い合わせ対応</h3>
          <figure class="item__box--img"><img src="<?php echo assets_path() ?>img/operation/img-menu01.svg" alt="お問い合わせ対応" loading="lazy" decoding="async" width="320" height="160"></figure>
          <div class="item__box--txt">システムをご利用されているお客様のお問い合わせ窓口として、サポートデスクを設置し、メールによるサポートを行っています。<br><small>例）操作方法に関する質問への回答、機能の活用方法のアドバイス、システム障害の問い合わせに対する調査・対応　など</small></div>
        </li>
        <li class="item__box">
          <h3 class="item__box--ttl">サポートサイト</h3>
          <figure class="item__box--img"><img src="<?php echo assets_path() ?>img/operation/img-menu02.svg" alt="サポートサイト" loading="lazy" decoding="async" width="320" height="160"></figure>
          <div class="item__box--txt">システムをご利用中のお客様に、専用のサポートサイトをご用意。Assetment Neoに関するFAQや各種お手続きの方法、重要なお知らせなどを掲載しています。仕様書やマニュアルなどの各種ダウンロードも行えます。<br><br><a href="https://support.assetmentneo.net/support/login" class="txt-link non blank" target="_blank">サポートサイトはこちら</a></div>
        </li>
        <li class="item__box">
          <h3 class="item__box--ttl">バージョンアップ</h3>
          <figure class="item__box--img"><img src="<?php echo assets_path() ?>img/operation/img-menu03.svg" alt="バージョンアップ" loading="lazy" decoding="async" width="320" height="160"></figure>
          <div class="item__box--txt">お客様からのフィードバックを活用し、定期的にバージョンアップを行って新機能を順次実装しています。バージョンアップには機能強化のほか、脆弱性対応なども含まれます。<br>新しいバージョンは、ご契約中のお客様に無償で提供されますので、すべてのお客様が新機能や機能改善のメリットを享受できます。<br><small>※セキュリティの観点から、バージョンアップは必須となります。</small></div>
        </li>
        <li class="item__box">
          <h3 class="item__box--ttl">システム監視・バックアップ</h3>
          <figure class="item__box--img"><img src="<?php echo assets_path() ?>img/operation/img-menu04.svg" alt="システム監視・バックアップ" loading="lazy" decoding="async" width="320" height="160"></figure>
          <div class="item__box--txt">個々のお客様環境をシステムで監視。障害を自動検知した際は当社の専門部隊が復旧対応を行います。<br><br>また1日1回、夜間に自動でフルバックアップを行います。バックアップデータは3世代分を保持。有事の際は、バックアップデータから障害発生前日の環境に復元できます。</div>
        </li>
      </ul>
    </div>
  </section>

  <section class="cost">
    <div class="containers-s">
      <dl class="flex aiC jcC gap60 cost__box">
        <dt>運用時のサポート料金</dt>
        <dd>無料 <small>（クラウドの月額料金に含まれます）</small></dd>
      </dl>
    </div>
  </section>

  <section class="other">
    <div class="containers-s">
      <h2 class="ttl-secondary">その他のサポートメニュー</h2>
      <a href="<?php echo esc_url(home_url('/')); ?>support/" class="other__box">
        <dl class="flex aiC">
          <dt><img src="<?php echo assets_path() ?>img/operation/img-other.svg" alt="導入時のサポート" loading="lazy" decoding="async" width="251" height="162"></dt>
          <dd>
            <h3 class="other__box--ttl">導入時のサポート</h3>
            <div class="other__box--txt">Assetment Neoをご利用される方に安心して導入できるよう、お客様ごとに担当のスタッフを配置し、お客様一社一社に寄り添った支援をさせていただきます。</div>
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