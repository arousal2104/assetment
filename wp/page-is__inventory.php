<?php get_header("is"); ?>

<main class="is_inventory">

  <section class="hero-col2">
    <div class="containers flex aiC sp-reverse">
      <div class="breadcrumb">
        <ul class="flex fS">
          <li><a href="<?php echo esc_url(home_url('/')); ?>">TOP</a></li>
          <li><a href="<?php echo esc_url(home_url('/')); ?>is/">Assetment Neo for 情シス</a></li>
          <li>ラベルを活用したIT機器の棚卸</li>
        </ul>
      </div>
      <div class="hero-col2__box">
        <div class="hero-col2__box--sub">すべてのIT機器をしっかり棚卸したい<br class="sp-only">情シス担当者様へ</div>
        <h1 class="ttl-primary-lower">ラベルを活用したIT機器の棚卸</h1>
        <div class="hero-col2__box--lead">バーコードやQRコード、<br class="sp-only">RFIDで正確かつ効率的に棚卸</div>
        <figure class="hero-col2__img core sp-only"><img src="<?php echo assets_path() ?>img/is_inventory/img-hero.svg" alt="ラベルを活用したIT機器の棚卸" loading="lazy" decoding="async" width="441" height="270"></figure>
        <div class="flex fS hero-col2__box--btn">
          <a href="<?php echo esc_url(home_url('/')); ?>is/materials/" class="more">資料ダウンロード</a>
          <a href="<?php echo esc_url(home_url('/')); ?>is/contact/" class="more red">まずは相談する</a>
        </div>
      </div>
      <figure class="hero-col2__img core pc-only"><img src="<?php echo assets_path() ?>img/is_inventory/img-hero.svg" alt="ラベルを活用したIT機器の棚卸" loading="lazy" decoding="async" width="441" height="270"></figure>
    </div>
  </section>

  <section class="merit">
    <div class="containers-s">
      <h2 class="ttl-secondary">ラベルを使った棚卸のメリット</h2>
      <div class="lead mb60">ラベル（バーコード、QRコード、RFIDなど）管理による棚卸（現物確認）を導入することは、いくつかのメリットがあります。Assetment Neo はさまざまなラベルに対応できるシステムとして、さまざまなニーズや状況にあったラベル管理の棚卸を実現いたします。</div>
      <div class="group">
        <h3 class="group__ttl flex jcC aiC"><span class="flex aiC"><b class="v1">効率化</b></span>棚卸作業の負担が 1/5に！</h3>
        <div class="lead">Excelの台帳をもとに棚卸を行う場合、Excelの一覧はモノの所在場所順に並んでいないため、リストの上から順に作業をしようとすると、モノを探すためにうろうろ徘徊してしまいます。（左下図）</div>
        <figure class="group__img"><img src="<?php echo assets_path() ?>img/is_inventory/img-merit01.svg" alt="棚卸作業の負担が 1/5に！" loading="lazy" decoding="async" width="976" height="250"></figure>
        <div class="lead mb0">しかし、ラベルを使った棚卸なら、フロアをくまなく順々に回り、見つけたモノからスキャンしていくため、大幅な効率化が可能。<b>バーコードやQRコードでは作業負担が1/5に軽減でき、RFIDではさらなる効率化も期待できます。</b></div>
      </div>
      <div class="group">
        <h3 class="group__ttl flex jcC aiC"><span class="flex aiC"><b class="v2">正確性の向上</b></span>ラベルを読み取るだけなので、ミスが発生しない！</h3>
        <div class="item flex aiC sp-reverse">
          <div class="item__box lead mb0">Excelでの棚卸の場合、記載されている資産と異なるモノを「見つけた」と勘違いしてしまったり、チェックする行を間違えるなどのヒューマンエラー（ケアレスミス）が少なからず発生します。<br>それに対し、<b>ラベルの読み取りは間違いがなく、正確に棚卸を行うことができます。</b><br>また、ハードウェアを使ってスキャンをするため虚偽申告を防げ、「本当にあった」ことを裏付けることができます。<small>※バーコードやQRコードは自作も可能なので、完全な正確性を求めるのであれば偽装の困難なRFIDを推奨します。</small></div>
          <figure class="item__img"><img src="<?php echo assets_path() ?>img/is_inventory/img-merit02.svg" alt="ラベルを読み取るだけなので、ミスが発生しない！" loading="lazy" decoding="async" width="976" height="250"></figure>
        </div>
      </div>
      <div class="group">
        <h3 class="group__ttl flex jcC aiC"><span class="flex aiC"><b class="v3">セキュリティ対策</b></span>勝手な廃棄や私物化・紛失を抑制！</h3>
        <div class="item flex aiC sp-reverse">
          <div class="item__box lead mb0">管理ラベルを資産に貼っておくことで、従業員に対して<b>「これは会社で管理しているモノである」と改めて認識させる</b>ことができます。<br><br>そのうえで定期的な棚卸を実施し、「管理している」ことを実際に見せることによって、<b>勝手な廃棄や私物化・紛失などの「セキュリティ事故につながりかねない問題行動」を抑制</b>します。</div>
          <figure class="item__img"><img src="<?php echo assets_path() ?>img/is_inventory/img-merit03.svg" alt="勝手な廃棄や私物化・紛失を抑制！" loading="lazy" decoding="async" width="976" height="250"></figure>
        </div>
      </div>
    </div>
  </section>

  <section class="label">
    <div class="containers-s">
      <h2 class="ttl-secondary">推奨ラベル</h2>
      <div class="lead">ラベルの種類にはバーコードやQRコード、RFIDなどがあり、ラベルをスキャンするためのリーダーも専用端末やスマホを活用する方法があります。ここでは当社のおすすめするラベルとリーダーの組み合わせをご紹介します。</div>
      <div class="area">
        <h3 class="area__ttl"><span>1番おすすめのラベルは「QRコード」</span></h3>
        <div class="area__box">
          <div class="item flex jcC aiC gap50">
            <figure class="item__img"><img src="<?php echo assets_path() ?>img/is_inventory/img-label01.svg" alt="スマホとQRコードの組み合わせ" loading="lazy" decoding="async" width="135" height="225"></figure>
            <dl class="item__box">
              <dt class="item__box--ttl best">スマホとQRコードの組み合わせ</dt>
              <dd class="item__box--txt">スマホが各現場に支給されている場合はこの組み合わせがおすすめです。Assetment Neoのスマホ棚卸なら初期投資がほとんど必要なく、スキャン精度の高い棚卸が可能です。</dd>
            </dl>
          </div>
          <ul class="flex gap20">
            <li>
              <div class="item flex">
                <figure class="item__img"><img src="<?php echo assets_path() ?>img/is_inventory/img-label02.svg" alt="QRコードリーダーとQRコードの組み合わせ" loading="lazy" decoding="async" width="135" height="225"></figure>
                <dl class="item__box">
                  <dt class="item__box--ttl">QRコードリーダーとQRコードの組み合わせ</dt>
                  <dd class="item__box--txt">スマホが支給されていない場合はQRコードリーダーを使ってスキャンします。<br><small>※QRコード対応のリーダーと従来のバーコードリーダーは、1台あたり1万円くらいの価格差があります。</small></dd>
                </dl>
              </div>
            </li>
            <li>
              <div class="item flex">
                <figure class="item__img"><img src="<?php echo assets_path() ?>img/is_inventory/img-label03.svg" alt="バーコードリーダーとバーコードの組み合わせ" loading="lazy" decoding="async" width="135" height="225"></figure>
                <dl class="item__box">
                  <dt class="item__box--ttl">バーコードリーダーとバーコードの組み合わせ</dt>
                  <dd class="item__box--txt">スマホが支給されておらず、リーダー端末の費用も抑えたい場合、あるいはすでに資産にバーコードが貼られている場合は、バーコードとバーコードリーダーの組み合わせを推奨します。</dd>
                </dl>
              </div>
            </li>
          </ul>
          <div class="area__box--catch"><span>Assetment Neoのスマホアプリは、<br>QRコード、バーコードともに<br class="sp-only">対応しています！</span></div>
        </div>
      </div>
      <div class="area">
        <h3 class="area__ttl"><span>コストが許せばRFID</span></h3>
        <div class="area__box">
          <div class="item flex aiC gap50">
            <figure class="item__img"><img src="<?php echo assets_path() ?>img/is_inventory/img-label04.svg" alt="コストが許せばRFID" loading="lazy" decoding="async" width="135" height="225"></figure>
            <dl class="item__box full">
              <dt class="item__box--ttl">資産が多い拠点はRFIDもおすすめ</dt>
              <dd class="item__box--txt">スキャン性能においてはRFIDはバーコードやQRコードをはるかに上回り、便利であることには間違いありません。<br>しかし、その分リーダー端末が高価*なため、拠点が複数ある場合に全拠点にリーダーを導入しようとすると初期投資が高額になります。<br><b>極端に資産が多い拠点のみRFIDを導入し、その他の拠点はQRコードで対応するのもひとつの手法です。</b><br><small>※当社推奨の端末は定価40万円前後となります。</small></dd>
            </dl>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="fulfillment">
    <div class="containers-s">
      <h2 class="ttl-secondary">Assetment Neo for 情シスは<br>ラベル管理による棚卸をサポートする<br class="sp-only">機能が充実！</h2>
      <div class="flex aiC sp-reverse">
        <div class="fulfillment__box">
          <p>ラベルの種類や棚卸方法は、複数の選択肢から選べます。<br>安価なバーコードやQRコードのほか、数メートル離れた場所からでもスキャンできるRFIDなど、多様なラベルに対応。読み取りは専用リーダーだけでなく、スマホアプリ（Android／iOS）も使えます。</p>
        </div>
        <figure class="fulfillment__img"><img src="<?php echo assets_path() ?>img/is_inventory/img-fulfillment.svg" alt="サポートする機能が充実" loading="lazy" decoding="async" width="463" height="204"></figure>
      </div>
      <a href="<?php echo esc_url(home_url('/')); ?>is/function/" class="more gray">機能一覧を見る</a>
    </div>
  </section>

  <section class="each-column">
    <div class="containers-s">
      <h2 class="ttl-secondary">ラベルを活用した棚卸のお役立ちコラム</h2>
      <div class="lead">ラベル管理とスキャン技術を活用した現物管理や棚卸のノウハウを配信中です。</div>
      <?php get_template_part( 'template-parts/each', 'column' ); ?>
    </div>
  </section>

  <?php get_template_part( 'template-parts/inquiry', 'is' ); ?>

</main>

<?php get_footer(); ?>