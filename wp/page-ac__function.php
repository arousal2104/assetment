<?php get_header("ac"); ?>

<main class="function ac-function">

  <section class="hero-lower md core">
    <div class="containers">
      <div class="breadcrumb">
        <ul class="flex fS">
          <li><a href="<?php echo esc_url(home_url('/')); ?>">TOP</a></li>
          <li><a href="<?php echo esc_url(home_url('/')); ?>ac/">Assetment Neo for 経理</a></li>
          <li>機能一覧</li>
        </ul>
      </div>
      <h1 class="ttl-primary-lower">機能一覧</h1>
      <div class="hero-lower__lead">Assetment Neo for 経理は、正確な固定資産の棚卸を<br>実現する機能をワンセットでご提供しています。</div>
    </div>
  </section>

  <section class="function-anc">
    <div class="containers-s">
      <ul class="flex inherit">
        <li><a href="#assets" class="assets">資産情報</a></li>
        <li><a href="#organization" class="organization">組織変更</a></li>
        <li><a href="#discard" class="discard">廃棄</a></li>
        <li><a href="#inventory" class="inventory">棚卸</a></li>
        <li><a href="#label" class="label">ラベル印刷</a></li>
        <li><a href="#workflow" class="workflow">ワークフロー</a></li>
        <li><a href="#loan" class="loan">貸出管理</a></li>
        <li><a href="#movement" class="movement">移動管理</a></li>
        <li><a href="#repair" class="repair">修理・点検</a></li>
        <li><a href="#drawing" class="drawing">図面</a></li>
        <li><a href="#lease" class="lease">リース・レンタル</a></li>
        <li><a href="#etc" class="etc">その他</a></li>
      </ul>
    </div>
  </section>

  <section class="group">
    <div class="containers-s">

      <div id="assets" class="card">
        <h2 class="flex aiC inherit card__ttl">
          <span class="assets">資産情報</span>
          <div class="flex jcE card__ttl--tag">
            <p>標準機能</p>
            <p>スマホアプリ対応</p>
          </div>
        </h2>
        <div class="flex gap40 sp-reverse card__box">
          <dl class="card__box--txt">
            <dt><h3>Assetment Neoの土台部分となる台帳管理機能</h3></dt>
            <dd><b>固定資産管理に必要な情報をまとめて管理</b>する、Assetment Neoの土台部分となる機能です。<br>資産情報の管理画面では一覧表示（View）を新規作成したり、運用に合わせて管理項目を自由に追加・変更することができます。固定資産台帳からデータをインポートしたり、移動や廃棄の情報を取り込むことも可能です。</dd>
          </dl>
          <figure class="card__box--img">
            <a data-fancybox href="<?php echo assets_path() ?>img/function/img-group15.webp" class="image">
              <img src="<?php echo assets_path() ?>img/function/img-group15.webp" alt="" loading="lazy" decoding="async" width="393" height="262">
            </a>
            <figcaption class="card__box--caption">資産一覧</figcaption>
          </figure>
        </div>
      </div>

      <div id="organization" class="card">
        <h2 class="flex aiC inherit card__ttl">
          <span class="organization">組織変更</span>
          <div class="flex jcE card__ttl--tag">
            <p>標準機能</p>
          </div>
        </h2>
        <div class="flex gap40 sp-reverse card__box">
          <dl class="card__box--txt">
            <dt><h3>一括変更で利用部門の管理負担を軽減</h3></dt>
            <dd><b>減価償却費の計上部門を適正に割り当てるためには、利用部門の管理はとても重要</b>。しかし、組織変更（新設・統合・分割・廃止）があった際の利用部門の更新は大変な作業です。<br>Assetment Neoは、組織変更に特化した機能を搭載。管理者の作業負担を大幅に軽減します。</dd>
          </dl>
          <figure class="card__box--img">
            <a data-fancybox href="<?php echo assets_path() ?>img/function/img-group16.webp" class="image">
              <img src="<?php echo assets_path() ?>img/function/img-group16.webp" alt="" loading="lazy" decoding="async" width="393" height="262">
            </a>
            <figcaption class="card__box--caption">廃止部門一括変更</figcaption>
          </figure>
        </div>
      </div>

      <div id="discard" class="card">
        <h2 class="flex aiC inherit card__ttl">
          <span class="discard">廃棄</span>
          <div class="flex jcE card__ttl--tag">
            <p>標準機能</p>
          </div>
        </h2>
        <div class="flex gap40 sp-reverse card__box">
          <dl class="card__box--txt">
            <dt><h3>廃棄の申請からマニフェストの期限管理までサポート</h3></dt>
            <dd>廃棄の情報をしっかり押さえないことには、除却損を適正に計上することはできません。<br>経理として適正な処理を行うためにも、Assetment Neoは廃棄業務に関する専用機能を搭載。<br><b>廃棄申請から始まり、廃棄場所に資産を集める流れや、廃棄業者の管理（マニフェストの管理）まで対応</b>しています。</dd>
          </dl>
          <figure class="card__box--img non"><img src="<?php echo assets_path() ?>img/function/img-group17.webp" alt="" loading="lazy" decoding="async" width="393" height="262"></figure>
        </div>
      </div>

      <div id="inventory" class="card">
        <h2 class="flex aiC inherit card__ttl">
          <span class="inventory">棚卸</span>
          <div class="flex jcE card__ttl--tag">
            <p>標準機能</p>
            <p>スマホアプリ対応</p>
          </div>
        </h2>
        <div class="flex gap40 sp-reverse card__box">
          <dl class="card__box--txt full">
            <dt><h3>スマホ棚卸はもちろん、さまざまな棚卸方法に対応</h3></dt>
            <dd>安価なバーコードやQRコードのほか、数メートル離れた場所からでもスキャンできるRFIDなど、多様なラベルに対応。読み取りは専用リーダーだけでなく、スマホアプリ（Android／iOS）も使えます。ラベル貼付ができない場合には、紙によるリスト棚卸や図面からの棚卸も可能です。<br>棚卸の際に各部門の進捗状況を把握したり、事業部単位で棚卸結果を集計するなどのレポート機能も充実しています。</dd>
          </dl>
          <figure class="flex jcA card__box--img non full">
            <dl>
              <dd><img src="<?php echo assets_path() ?>img/function/img-group01.svg" alt="" loading="lazy" decoding="async" width="470" height="239"></dd>
            </dl>
            <dl>
              <dd><img src="<?php echo assets_path() ?>img/function/img-group27.webp" alt="" loading="lazy" decoding="async" width="470" height="323"></dd>
            </dl>
          </figure>
        </div>
      </div>

      <div id="label" class="card">
        <h2 class="flex aiC inherit card__ttl">
          <span class="label">ラベル印刷</span>
          <div class="flex jcE card__ttl--tag">
            <p>標準機能</p>
          </div>
        </h2>
        <div class="flex gap40 sp-reverse card__box">
          <dl class="card__box--txt">
            <dt><h3>自由なレイアウトでラベルを印刷！<br>採番管理や履歴情報の管理も</h3></dt>
            <dd>ブラザー工業社やキングジム社のラベル専用プリンターと連携し、摩耗に強いラベルを印刷できます。<br><b>印字内容やレイアウトは自由に編集でき、ラベルの採番管理、発行状況の把握、再印刷にも対応</b>。<br>バーコードラベルでの管理を検討中の方におすすめの機能です。</dd>
          </dl>
          <figure class="card__box--img non"><img src="<?php echo assets_path() ?>img/function/img-group06.webp" alt="" loading="lazy" decoding="async" width="393" height="262"></figure>
        </div>
      </div>

      <div id="workflow" class="card">
        <h2 class="flex aiC inherit card__ttl">
          <span class="workflow">ワークフロー</span>
          <div class="flex jcE card__ttl--tag">
            <p>標準機能</p>
          </div>
        </h2>
        <div class="flex gap40 sp-reverse card__box">
          <dl class="card__box--txt">
            <dt><h3>移動・廃棄・棚卸完了時などの稟議申請に</h3></dt>
            <dd>資産利用におけるさまざまな稟議申請に使える機能です。稟議内容は任意に作成でき、承認・回覧ルートの定義も可能。承認を得るまでは情報の変更をできなくするなどの権限設定も行えます。<br>また棚卸の完了を申請制にすることで、棚卸結果の責任所在を明確にすることもできます。</dd>
          </dl>
          <figure class="card__box--img">
            <a data-fancybox href="<?php echo assets_path() ?>img/function/img-group18.webp" class="image">
              <img src="<?php echo assets_path() ?>img/function/img-group18.webp" alt="" loading="lazy" decoding="async" width="393" height="262">
            </a>
            <figcaption class="card__box--caption">稟議状況一覧</figcaption>
          </figure>
        </div>
      </div>

      <div id="loan" class="card">
        <h2 class="flex aiC inherit card__ttl">
          <span class="loan">貸出管理</span>
          <div class="flex jcE card__ttl--tag">
            <p>オプション機能</p>
            <p>スマホアプリ対応</p>
          </div>
        </h2>
        <div class="flex gap40 sp-reverse card__box">
          <dl class="card__box--txt full">
            <dt><h3>予約から出荷、返却期限の管理、各種帳票の出力も対応</h3></dt>
            <dd>共有機材の社内貸出や、外注先などの社外への貸出などに対応した機能です。テレワーク中の従業員に貸与する機器の貸出管理にも活用できます。<br><b>カレンダー表示で予約状況が確認できるほか、貸出票や預り証などの各種帳票も発行可能</b>。返却予定日の期限管理にも対応しています。</dd>
          </dl>
        </div>
      </div>

      <div id="movement" class="card">
        <h2 class="flex aiC inherit card__ttl">
          <span class="movement">移動管理</span>
          <div class="flex jcE card__ttl--tag">
            <p>オプション機能</p>
            <p>スマホアプリ対応</p>
          </div>
        </h2>
        <div class="flex gap40 sp-reverse card__box">
          <dl class="card__box--txt full">
            <dt><h3>スマホでのラベルスキャンで簡単に持出・返却管理</h3></dt>
            <dd>iPhoneをラベル読み取りの専用端末として使用し、資産に貼付したラベルをスキャンして、資産の移動管理を行う機能です。<br>PCの持出管理を行う場合、持ち出し時にラベルをスキャンしてスマホから持出申請を行います。戻す際にもスキャンで返却登録を行います。<br><b>手書きの表で管理するより圧倒的に楽になるので、記載漏れの抑制につながります</b>。</dd>
          </dl>
        </div>
      </div>

      <div id="repair" class="card">
        <h2 class="flex aiC inherit card__ttl">
          <span class="repair">修理・点検</span>
          <div class="flex jcE card__ttl--tag">
            <p>オプション機能</p>
          </div>
        </h2>
        <div class="flex gap40 sp-reverse card__box">
          <dl class="card__box--txt full">
            <dt><h3>修理情報や点検情報を履歴でデータベース管理</h3></dt>
            <dd><b>資産ごとに修理・点検履歴や費用、返却予定日などを管理する機能</b>です。<br>資産の修理情報をDB化することで、故障が多い物なのか、部門の使い方に問題があるのか、といった傾向が把握できるようになります。</dd>
          </dl>
        </div>
      </div>

      <div id="drawing" class="card">
        <h2 class="flex aiC inherit card__ttl">
          <span class="drawing">図面</span>
          <div class="flex jcE card__ttl--tag">
            <p>オプション機能</p>
          </div>
        </h2>
        <div class="flex gap40 sp-reverse card__box">
          <dl class="card__box--txt">
            <dt><h3>フロア図の管理で資産の設置場所を把握</h3></dt>
            <dd>オフィスのフロア図やネットワーク敷設図などの図面をDB化して共有する機能です。<br>フロアマップを取り込み、資産の配置場所をピン表示させることができるので、多拠点企業の建物付帯設備の情報や、工場の機械設備などの位置を図面上で把握することができます。</dd>
          </dl>
          <figure class="card__box--img">
            <a data-fancybox href="<?php echo assets_path() ?>img/function/img-group19.webp" class="image">
              <img src="<?php echo assets_path() ?>img/function/img-group19.webp" alt="" loading="lazy" decoding="async" width="393" height="262">
            </a>
            <figcaption class="card__box--caption">フロア図</figcaption>
          </figure>
        </div>
      </div>

      <div id="lease" class="card">
        <h2 class="flex aiC inherit card__ttl">
          <span class="lease">リース・レンタル</span>
          <div class="flex jcE card__ttl--tag">
            <p>オプション機能</p>
          </div>
        </h2>
        <div class="flex gap40 sp-reverse card__box">
          <dl class="card__box--txt">
            <dt><h3>リース・レンタルの契約情報や期限・費用の管理に！</h3></dt>
            <dd>リース専用のシステムに負けない本格的なリース契約管理機能を搭載。<br><b>1契約に対して複数の物件（資産）を登録したり、棚卸や期限管理も行えます</b>。<br>数万資産のリース契約を行っている企業でも安心してお使いいただける機能です。</dd>
          </dl>
          <figure class="card__box--img">
            <a data-fancybox href="<?php echo assets_path() ?>img/function/img-group20.webp" class="image">
              <img src="<?php echo assets_path() ?>img/function/img-group20.webp" alt="" loading="lazy" decoding="async" width="393" height="262">
            </a>
            <figcaption class="card__box--caption">リース・レンタル契約期限一覧</figcaption>
          </figure>
        </div>
      </div>

      <div id="etc" class="card">
        <h2 class="flex aiC inherit card__ttl">
          <span class="etc">その他</span>
          <div class="flex jcE card__ttl--tag">
            <p>オプション機能</p>
          </div>
        </h2>
        <div class="flex gap40 sp-reverse card__box">
          <dl class="card__box--txt full">
            <dt><h3>その他にもこんな機能があります</h3></dt>
            <dd>
              <div class="others">
                <ul class="flex jcC gap30">
                  <li><span class="contract">保守契約</span></li>
                  <li><span class="alignment">IT資産連携</span></li>
                  <li><span class="compose">構成管理</span></li>
                  <li><span class="report">利用者報告</span></li>
                  <li><span class="sp">スマホ月額</span></li>
                </ul>
              </div>
            </dd>
          </dl>
        </div>
      </div>

    </div>
  </section>

  <?php get_template_part( 'template-parts/inquiry', 'ac' ); ?>

</main>

<?php get_footer(); ?>