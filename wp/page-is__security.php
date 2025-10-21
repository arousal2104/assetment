<?php get_header("is"); ?>

<main class="is_security">

  <section class="hero-col2">
    <div class="containers flex aiE sp-reverse">
      <div class="breadcrumb">
        <ul class="flex fS">
          <li><a href="<?php echo esc_url(home_url('/')); ?>">TOP</a></li>
          <li><a href="<?php echo esc_url(home_url('/')); ?>is/">Assetment Neo for 情シス</a></li>
          <li>使われていないパソコンだけを棚卸</li>
        </ul>
      </div>
      <div class="hero-col2__box">
        <div class="hero-col2__box--sub">物品管理はするべきだけど手が回らない<br class="sp-only">情シス担当者様へ</div>
        <h1 class="ttl-primary-lower">使われていないパソコンだけを棚卸</h1>
        <div class="hero-col2__box--lead">まずはセキュリティリスクの大きい<br class="sp-only">遊休パソコンから</div>
        <figure class="hero-col2__img core sp-only"><img src="<?php echo assets_path() ?>img/is_security/img-hero.svg" alt="使われていないパソコンだけを棚卸"></figure>
        <div class="flex fS hero-col2__box--btn">
          <a href="<?php echo esc_url(home_url('/')); ?>is/service_material/" class="more">資料ダウンロード</a>
          <a href="<?php echo esc_url(home_url('/')); ?>is/contact/" class="more red">まずは相談する</a>
        </div>
      </div>
      <figure class="hero-col2__img core pc-only"><img src="<?php echo assets_path() ?>img/is_security/img-hero.svg" alt="使われていないパソコンだけを棚卸"></figure>
    </div>
  </section>

  <section class="correctly">
    <div class="containers-s">
      <h2 class="ttl-secondary">「使われていないパソコン」は、<br class="sp-only">情シス部門に正しく返却されていますか？</h2>
      <div class="flex aiC sp-reverse">
        <div class="correctly__box">
          <p>社内の情報セキュリティ規約で、<br>「使わなくなったパソコンは情シス部門へ返却する」と決めている企業様は多いかもしれません。<br>この規約が守られていれば特段問題はないかも。</p>
          <p>しかし、<b>本当に現場部門は返却できていますか？</b><br>セキュリティ対策として、会社のルールが性善説になっていないか「現物確認（＝棚卸）」をしたほうがいいのでは？</p>
        </div>
        <figure class="correctly__img"><img src="<?php echo assets_path() ?>img/is_security/img-correctly01.svg" alt="「使われていないパソコン」は、情シス部門に正しく返却されていますか？" loading="lazy" decoding="async" width="490" height="283"></figure>
      </div>
      <div class="group">
        <h3 class="group__ttl">「とりあえずキャビネットに」が<br class="sp-only">あぶない！</h3>
        <div class="flex aiC item">
          <figure class="item__img"><img src="<?php echo assets_path() ?>img/is_security/img-item01.svg" alt="" loading="lazy" decoding="async" width="376" height="251"></figure>
          <ul class="item__txt">
            <li>従業員が1名退職したけれど、パソコンは予備機としてとりあえずキャビネットに…</li>
            <li>派遣社員の入れ替わり時期で1台余りが出たけれど、すぐに次の人に使い回す予定だからとりあえずキャビネットに…</li>
            <li>うちの部門の経費で買ったのだから、情シス部門に返却する必要はないだろう</li>
          </ul>
        </div>
        <h4 class="group__catch"><span>パソコンを現場のキャビネットにしまうことが当たり前になってくると、<br><b>パソコンが「管理されているモノ」であるという意識が弱くなる！</b></span></h4>
      </div>
    </div>
  </section>

  <section class="growth">
    <div class="containers-s">
      <h2 class="ttl-secondary">管理意識が弱いとセキュリティの<br class="sp-only">問題に発展！</h2>
      <ul class="flex jcA">
        <li><img src="<?php echo assets_path() ?>img/is_security/img-growth01.svg" alt="現場部門で勝手に廃棄" loading="lazy" decoding="async" width="242" height="242"></li>
        <li><img src="<?php echo assets_path() ?>img/is_security/img-growth02.svg" alt="紛失・盗難に気付かない" loading="lazy" decoding="async" width="242" height="242"></li>
        <li><img src="<?php echo assets_path() ?>img/is_security/img-growth03.svg" alt="私物化からのウイルス感染" loading="lazy" decoding="async" width="242" height="242"></li>
      </ul>
      <h3 class="growth__ttl"><span>そもそも存在をしっかり管理・把握できていないことが<br>情報漏えいリスクにつながる！</span></h3>
      <div class="lead">現場部門のキャビネットの中にあるパソコンは、使われていないからこそリスクが内在します。<br>普段使われているパソコンはIT資産管理ツールで管理できますが、使われていないパソコンは管理対象から外れ、だんだんと管理意識が弱くなり、結果としていいかげんな扱いになっていることがよくあります。</div>
      <div class="taC"><span class="tit">【参考コラム】</span><a href="<?php echo esc_url(home_url('/')); ?>column/discarded_pc_information_leakage/" class="txt-link non">知らない間に廃棄されたパソコンから情報漏えい！<br class="sp-only">どう防ぐ？</a></div>
    </div>
  </section>

  <section class="try">
    <div class="containers-s">
      <h2 class="ttl-secondary">「使われていないパソコン」を<br class="sp-only">把握することから始めましょう。</h2>
      <div class="flex aiC sp-reverse">
        <div class="try__box">
          <p>本来は、すべての社内パソコンをきちんと把握し管理できることが理想ですが、労力もかかり対応が難しい場合もあります。</p>
          <p>そんなときは、セキュリティリスクの大きい「使われていないパソコン」に限定して棚卸を実施することから始めましょう。<br><b>使われていないパソコンの把握は、1つのセキュリティホールをつぶすことにつながります！</b></p>
        </div>
        <figure class="try__img"><img src="<?php echo assets_path() ?>img/is_security/img-try.svg" alt="全パソコン" loading="lazy" decoding="async" width="445" height="244"></figure>
      </div>
    </div>
  </section>

  <section class="grasp">
    <div class="containers-s">
      <div class="item">
        <h2 class="item__ttl"><span>1</span>まずは「使用中のパソコン」を把握</h2>
        <div class="lead">使用中のパソコンを把握できれば、使われていないパソコンが自ずと浮き彫りになります。<br>使用中のパソコンは以下の方法で把握できます。</div>
        <ul class="flex">
          <li class="method">
            <div class="method__num"><small>方法</small><br>01</div>
            <h3 class="method__ttl">IT資産管理ツールで把握する</h3>
            <figure class="method__img"><img src="<?php echo assets_path() ?>img/is_security/img-grasp01.svg" alt="" loading="lazy" decoding="async" width="240" height="135"></figure>
            <div class="method__txt">IT資産管理ツールと連携し、1週間以内にイベントログが出力された機器を取り込むことで、使っているパソコンを把握できます。</div>
          </li>
          <li class="method">
            <div class="method__num"><small>方法</small><br>02</div>
            <h3 class="method__ttl">利用者報告で把握する</h3>
            <figure class="method__img v2"><img src="<?php echo assets_path() ?>img/is_security/img-grasp02.svg" alt="" loading="lazy" decoding="async" width="240" height="135"></figure>
            <div class="method__txt">Assetment Neoの機能で、利用者が各自使っている機器を報告することで、パソコンの利用状況を把握できます。</div>
          </li>
        </ul>
      </div>
      <div class="item">
        <h2 class="item__ttl"><span>2</span>次に「使われていないパソコン」だけを棚卸</h2>
        <div class="lead">使われているパソコンがわかったら、それ以外を対象に棚卸を実施。<br>これで<b>管理意識の弱い「使われていないパソコン」も所在確認ができ、問題把握につながります。</b></div>
        <div class="brand">
          <div class="brand__in">
            <h3 class="brand__ttl">すべてのパソコンを棚卸する場合に比べ、大幅な工数削減が可能に。<br>Assetment Neoなら簡単に実現できます！</h3>
            <div class="brand__txt">「キャビネットにしまわれている」という規約違反を指摘することも、<br>管理意識が高まり、現場部門における紛失や私物化の抑制につながります。</div>
            <a href="<?php echo esc_url(home_url('/')); ?>is/" class="more red">Assetment Neo for 情シスの詳細はこちら</a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="each-column">
    <div class="containers-s">
      <h2 class="ttl-secondary">使われていない（オフライン）パソコンのセキュリティ対策コラム</h2>
      <div class="lead">パソコンからの情報漏えいを防止するための現物管理や棚卸のノウハウを配信中です。</div>
      <?php get_template_part( 'template-parts/each', 'column' ); ?>
    </div>
  </section>

  <?php get_template_part( 'template-parts/inquiry', 'is' ); ?>

</main>

<?php get_footer(); ?>