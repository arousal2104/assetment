<?php get_header("ac"); ?>

<main class="reason">

  <section class="hero-lower md core">
    <div class="containers">
      <div class="breadcrumb">
        <ul class="flex fS">
          <li><a href="<?php echo esc_url(home_url('/')); ?>">TOP</a></li>
          <li><a href="<?php echo esc_url(home_url('/')); ?>ac/">Assetment Neo for 経理</a></li>
          <li>選ばれる理由</li>
        </ul>
      </div>
      <h1 class="ttl-primary-lower">経理担当者様に選ばれる理由</h1>
      <div class="hero-lower__lead">Assetment Neo for 経理が、固定資産の棚卸業務において<br class="pc-only">多くの経理部門担当者様から選ばれている理由をご紹介します。</div>
    </div>
  </section>

  <section class="worry">
    <div class="containers">
      <h2 class="ttl-secondary">正確かつ効率的な<br>固定資産の棚卸を実現するクラウドサービス</h2>
      <h3 class="worry__ttl">このようなお悩みはありませんか？</h3>
      <ul class="flex jcC gap30 worry__box col2">
        <li>現場が実査をちゃんと行わず、<br class="pc-only">すべて「資産あり」と報告してくる</li>
        <li>ちゃんと棚卸を行ってほしいが、<br class="pc-only">経理の指導が悪いと責任転嫁</li>
      </ul>
      <div class="worry__txt">
        <p>Assetment Neo for 経理は、こうした問題に対して<b>「資産管理の専門家としてどう解決すべきか」</b>を考え開発された社内資産管理システムです。</p>
        <p>数多くの実績を通じて培った資産管理のノウハウをもとに、正確かつ効率的な固定資産の棚卸を実現します。</p>
      </div>
    </div>
  </section>

  <section class="beige topic">
    <div class="containers-s">
      <h2 class="ttl-secondary">経理担当者様に選ばれる理由</h2>
      <ul class="flex card jcC">
        <li class="card__box v1">
          <figure class="card__box--img"><img src="<?php echo assets_path() ?>img/reason/img-topic06.svg" alt="社内資産管理を熟知した専門家であること" loading="lazy" decoding="async" width="126" height="126"></figure>
          <h3 class="card__box--ttl">社内資産管理を熟知した<br class="pc-only">専門家であること</h3>
          <div class="card__box--txt">社内資産管理の業務を熟知した専門家だからこそ、<b>固定資産の棚卸業務の隠れた問題を理解し、解決することが可能です。</b></div>
          <a href="<?php echo esc_url(home_url('/')); ?>ac/" class="txt-link non">アセットメントについて詳しく見る</a>
        </li>
        <li class="card__box v2">
          <figure class="card__box--img"><img src="<?php echo assets_path() ?>img/reason/img-topic02.svg" alt="はじめての方でも安心・充実のサポート" loading="lazy" decoding="async" width="126" height="126"></figure>
          <h3 class="card__box--ttl">はじめての方でも安心・<br class="pc-only">充実のサポート</h3>
          <div class="card__box--txt"><b>初めて資産管理に取り組む企業様でも安心してお使いいただけるよう、管理のポイントを重点的にお伝えしサポート</b>いたします。</div>
          <a href="<?php echo esc_url(home_url('/')); ?>support/" class="txt-link non">サポート内容の詳細を見る</a>
        </li>
        <li class="card__box v3">
          <figure class="card__box--img"><img src="<?php echo assets_path() ?>img/reason/img-topic03.svg" alt="700社を超える実績に裏付けされた信頼" loading="lazy" decoding="async" width="126" height="126"></figure>
          <h3 class="card__box--ttl">700社を超える実績に<br class="pc-only">裏付けされた信頼</h3>
          <div class="card__box--txt">業種・業界を問わずさまざまな企業様に導入いただいています。<b>実績は700社を超え、多くのお客様から高い評価</b>を得ています。</div>
          <a href="<?php echo esc_url(home_url('/')); ?>casestudy/" class="txt-link non">実績・事例を見る</a>
        </li>
        <li class="card__box v4">
          <figure class="card__box--img"><img src="<?php echo assets_path() ?>img/reason/img-topic07.svg" alt="大手・中堅企業における組織階層を意識した機能" loading="lazy" decoding="async" width="126" height="126"></figure>
          <h3 class="card__box--ttl">大手・中堅企業における組織階層を意識した機能</h3>
          <div class="card__box--txt">Assetment Neo for 経理には、大規模企業に必要不可欠な組織の概念が備わっています。組織階層のツリー表示やワークフロー機能などを実装し、組織をまたいだ資産管理が行えます。</div>
          <a href="<?php echo esc_url(home_url('/')); ?>ac/function/" class="txt-link non">機能一覧を見る</a>
        </li>
        <li class="card__box v5">
          <figure class="card__box--img"><img src="<?php echo assets_path() ?>img/reason/img-topic05.svg" alt="どのエディションでも利用ユーザー数は無制限" loading="lazy" decoding="async" width="126" height="126"></figure>
          <h3 class="card__box--ttl">どのエディションでも<br class="pc-only">利用ユーザー数は無制限</h3>
          <div class="card__box--txt">Assetment Neo for 経理は資産数で価格が決まるため、利用ユーザー数に制限はありません。<br>大規模組織での棚卸もユーザー数を気にすることなく、システムを通して各部門へ作業依頼をすることができます。</div>
          <a href="<?php echo esc_url(home_url('/')); ?>ac/price/" class="txt-link non">価格の詳細を見る</a>
        </li>
      </ul>
    </div>
  </section>

  <?php get_template_part( 'template-parts/inquiry', 'ac' ); ?>

</main>

<?php get_footer(); ?>