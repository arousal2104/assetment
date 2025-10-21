<?php get_header("lending"); ?>

<main class="assist">

  <section class="hero-col2">
    <div class="containers flex aiE sp-reverse">
      <div class="breadcrumb">
        <ul class="flex fS">
          <li><a href="<?php echo esc_url(home_url('/')); ?>">TOP</a></li>
          <li><a href="<?php echo esc_url(home_url('/')); ?>lending/">Assetment Neo for 貸出</a></li>
          <li>貸出管理者の業務負担を軽減</li>
        </ul>
      </div>
      <div class="hero-col2__box">
        <div class="hero-col2__box--sub">「貸出管理業務を効率化したい」<br class="sp-only">という管理者様へ</div>
        <h1 class="ttl-primary-lower">スムーズなやりとりで<br>貸出管理者の負担を軽減</h1>
        <div class="hero-col2__box--lead">情報のやりとりをシステム化して、<br class="sp-only">業務の負担や時間を軽減！<br>さらに正確性や効率性も向上できます。</div>
        <figure class="hero-col2__img core sp-only"><img src="<?php echo assets_path() ?>img/assist/img-hero.svg" alt="スムーズなやりとりで貸出管理者の負担を軽減"></figure>
        <div class="flex fS hero-col2__box--btn">
          <a href="<?php echo esc_url(home_url('/')); ?>lending/materials/" class="more">資料ダウンロード</a>
          <a href="<?php echo esc_url(home_url('/')); ?>lending/contact/" class="more red">まずは相談する</a>
        </div>
      </div>
      <figure class="hero-col2__img core pc-only"><img src="<?php echo assets_path() ?>img/assist/img-hero.svg" alt="スムーズなやりとりで貸出管理者の負担を軽減"></figure>
    </div>
  </section>

  <section class="busy">
    <div class="containers-s">
      <h2 class="ttl-secondary">貸出依頼者や出荷担当者間の情報のやりとりに<br class="pc-only">忙殺されていませんか？</h2>
      <h3 class="speech"><span>貸出担当者様の管理業務のお悩みを解決します</span></h3>
      <div class="flex gap30">
        <a href="#anc01" class="card">
          <div class="card__ttl">貸出依頼者とのやりとり</div>
          <div class="card__box">
            <div class="card__box--txt core">在庫状況の問い合わせに<br>忙殺されている…</div>
            <figure class="card__box--img"><img src="<?php echo assets_path() ?>img/assist/img-busy01.svg" alt="貸出依頼者とのやりとり" loading="lazy" decoding="async" width="420" height="210"></figure>
            <div class="card__box--btn">解決方法を見る</div>
          </div>
        </a>
        <a href="#anc02" class="card">
          <div class="card__ttl">出荷担当者とのやりとり</div>
          <div class="card__box">
            <div class="card__box--txt core">日々の出荷指示が大変…</div>
            <figure class="card__box--img"><img src="<?php echo assets_path() ?>img/assist/img-busy02.svg" alt="出荷担当者とのやりとり" loading="lazy" decoding="async" width="420" height="210"></figure>
            <div class="card__box--btn">解決方法を見る</div>
          </div>
        </a>
        <a href="#anc03" class="card">
          <div class="card__ttl">社外貸出時の対応</div>
          <div class="card__box">
            <div class="card__box--txt core">お客様への未返却時の督促や棚卸依頼がしにくい…</div>
            <figure class="card__box--img"><img src="<?php echo assets_path() ?>img/assist/img-busy03.svg" alt="社外貸出時の対応" loading="lazy" decoding="async" width="420" height="210"></figure>
            <div class="card__box--btn">解決方法を見る</div>
          </div>
        </a>
      </div>
    </div>
  </section>

  <section class="general">
    <div class="containers-s">

      <div id="anc01" class="item left">
        <div class="item__sub"><span>貸出依頼者とのやりとりが大幅削減！</span></div>
        <h2 class="item__ttl">在庫状況がリアルタイム把握できるため、<br class="pc-only">在庫問い合わせがなくなります！</h2>
        <div class="flex">
          <figure class="item__img"><img src="<?php echo assets_path() ?>img/assist/img-general01.webp" alt="" loading="lazy" decoding="async" width="420" height="210"></figure>
          <div class="item__txt">
            <p>Assetment Neoは、機材の貸出状況をDBで一元管理します。貸出依頼者は、在庫の有無や未返却機材の状況などを自分で知りたいときにリアルタイムな情報で把握できるため、貸出管理者に問い合わせる必要が無くなります。</p>
            <p>複数拠点ある場合でも、すぐに在庫状況を確認できるため、やりとりの手間も最小限に抑えることができます。</p>
          </div>
        </div>
      </div>

      <div id="anc02" class="item right">
        <div class="item__sub"><span>出荷担当者とのやりとりが大幅削減！</span></div>
        <h2 class="item__ttl">管理者を介さずに出荷依頼。<br class="sp-only">出荷指示の業務が不要に！</h2>
        <div class="flex">
          <figure class="item__img">
            <a data-fancybox href="<?php echo assets_path() ?>img/function/img-group23-l.webp" class="image"><img src="<?php echo assets_path() ?>img/function/img-group23.webp" alt="" loading="lazy" decoding="async" width="393" height="262"></a>
            <figcaption class="bottom">カレンダー表示で視覚的に空き状況を把握</figcaption>
            <figcaption class="top">スマホからの予約も可能</figcaption>
          </figure>
          <div class="item__txt">
            <p>Assetment Neoを導入することで、貸出依頼者からの内容をチェックし、出荷指示書へ転記する業務がが不要になります。</p>
            <p>出荷担当者は、Assetment Neoから当日の出荷予定の一覧から貸出票を印刷し、貸出機器の梱包、顧客への発送と、指示を待つことなく業務を行うことができます。</p>
          </div>
        </div>
      </div>

      <div id="anc03" class="item left last">
        <div class="item__sub"><span>社外貸出時の対応</span></div>
        <h2 class="item__ttl">未返却時の督促や棚卸依頼など、<br>取引先に依頼しにくいことも<br class="sp-only">システムが代行！</h2>
        <div class="flex">
          <figure class="item__img"><img src="<?php echo assets_path() ?>img/assist/img-general03.webp" alt="" loading="lazy" decoding="async" width="420" height="210"></figure>
          <div class="item__txt">
            <p>返却予定日を過ぎても返却されなかった場合、その対応は意外と難しく個人差がでてしまうことで、取引先とトラブルになってしまうかもしれません。<br>ただ、システムから定型文で督促するのであれば、意外と受け入れられるものです。</p>
            <p>また、取引先に対して貸出機材の棚卸（所在確認の依頼）を行う業務も、同様にシステムで定型化することで、手間を削減できます。</p>
            <p>社外（対外的）とのやり取りをシステム化することで、貸出依頼者だけでなく、貸出管理者も大幅に負荷を軽減することができます。</p>
          </div>
        </div>
      </div>

      <div class="brand">
        <div class="brand__in">
          <h3 class="brand__ttl">Assetment Neo for 貸出で、貸出管理業務をシステム化しませんか？</h3>
          <div class="brand__txt">貸出業務をシステム化することで、管理者の方もちろん貸出業務に関わる全ての人の業務を改善できます。<br>Assetment Neo for 貸出は、業務時間の削減だけでなく、<b>正確かつ簡単に貸出管理が行えるシステム</b>です。</div>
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