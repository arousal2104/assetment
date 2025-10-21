<?php get_header("lending"); ?>

<main class="function">

  <section class="hero-lower core">
    <div class="containers">
      <div class="breadcrumb">
        <ul class="flex fS">
          <li><a href="<?php echo esc_url(home_url('/')); ?>">TOP</a></li>
          <li><a href="<?php echo esc_url(home_url('/')); ?>lending/">Assetment Neo for 貸出</a></li>
          <li>機能一覧</li>
        </ul>
      </div>
      <h1 class="ttl-primary-lower">機能一覧</h1>
      <div class="hero-lower__lead">Assetment Neo for 貸出は、正確かつ簡単な貸出管理を<br>実現機能をワンセットでご提供しています。</div>
    </div>
  </section>

  <section class="function-anc">
    <div class="containers-s">
      <ul class="flex inherit">
        <li><a href="#assets" class="assets">資産情報</a></li>
        <li><a href="#organization" class="organization">組織変更</a></li>
        <li><a href="#discard" class="discard">廃棄</a></li>
        <li><a href="#loan" class="loan">貸出管理</a></li>
        <li><a href="#label" class="label">ラベル印刷</a></li>
        <li><a href="#workflow" class="workflow">ワークフロー</a></li>
        <li><a href="#inventory" class="inventory">棚卸</a></li>
        <li><a href="#movement" class="movement">移動管理</a></li>
        <li><a href="#repair" class="repair">修理・点検</a></li>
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
            <a data-fancybox href="<?php echo assets_path() ?>img/function/img-group15.webp" class="image"><img src="<?php echo assets_path() ?>img/function/img-group15.webp" alt="" loading="lazy" decoding="async" width="393" height="262"></a>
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
            <dd>貸出担当部門に組織変更（部門の統廃合）などがあった場合、一括で変更することができます。特に長期貸出があった場合などは、貸出担当部門を最新化することは大事なポイントとなります。</dd>
          </dl>
          <figure class="card__box--img">
            <a data-fancybox href="<?php echo assets_path() ?>img/function/img-group02-l.webp" class="image"><img src="<?php echo assets_path() ?>img/function/img-group02-l.webp" alt="" loading="lazy" decoding="async" width="393" height="262"></a>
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
          <dl class="card__box--txt full">
            <dt><h3>廃棄の申請からマニフェストの期限管理までサポート</h3></dt>
            <dd>廃棄の対応はちゃんと行わないと、予約されてしまい、トラブルのもとになります。<br>Assetment Neoでは複数の機材を一括して廃棄する機能や、そのときの廃棄業者の情報、マニフェストの管理まで対応しています。</dd>
          </dl>
        </div>
      </div>

      <div id="loan" class="card">
        <h2 class="flex aiC inherit card__ttl">
          <span class="loan">貸出管理</span>
          <div class="flex jcE card__ttl--tag">
            <p>標準機能</p>
            <p>スマホアプリ対応</p>
          </div>
        </h2>
        <div class="flex gap40 sp-reverse card__box">
          <dl class="card__box--txt full">
            <dt><h3>予約から出荷、返却期限の管理、各種帳票の出力も対応</h3></dt>
            <dd>機材の社内貸出や、顧客や外注先などの社外貸出に対応した機能です。<br><b>カレンダー表示で予約状況がわかり、空き機材の検索ができるほか、貸出票や預り証などの各種帳票も発行可能</b>。返却予定日の期限管理にも対応しています。</dd>
            <dd>
              <ul class="flex gap40 item">
                <li class="item__box">
                  <div class="item__box--ttl">貸出予約</div>
                  <div class="item__box--txt">在庫を把握し、貸出予約をWEBで実施<br>セット品での予約や、貸出ルールの設定も可</div>
                  <figure class="item__box--img">
                    <a data-fancybox href="<?php echo assets_path() ?>img/function/img-group23-l.webp" class="image"><img src="<?php echo assets_path() ?>img/function/img-group23.webp" alt="" loading="lazy" decoding="async" width="393" height="262"></a>
                    <figcaption class="center">カレンダー表示で視覚的に空き状況を把握</figcaption>
                    <figcaption class="top">スマホからの予約も可能</figcaption>
                  </figure>
                </li>
                <li class="item__box">
                  <div class="item__box--ttl">管理</div>
                  <div class="item__box--txt">貸出期限の管理や、稼働率の管理などに対応</div>
                  <figure class="item__box--img">
                    <a data-fancybox href="<?php echo assets_path() ?>img/function/img-group24-l.webp" class="image"><img src="<?php echo assets_path() ?>img/function/img-group24.webp" alt="" loading="lazy" decoding="async" width="393" height="262"></a>
                    <figcaption class="center">貸出稼働率集計一覧</figcaption>
                  </figure>
                </li>
                <li class="item__box">
                  <div class="item__box--ttl">貸出（出荷）</div>
                  <div class="item__box--txt">同日の貸出予定一覧から詳細な貸出票を印刷し、梱包作業。ラベルスキャンで業務効率UP</div>
                  <figure class="item__box--img">
                    <a data-fancybox href="<?php echo assets_path() ?>img/function/img-group25-l.webp" class="image"><img src="<?php echo assets_path() ?>img/function/img-group25.webp" alt="" loading="lazy" decoding="async" width="393" height="262"></a>
                    <figcaption class="middle">貸出票（出荷指示書）</figcaption>
                    <figcaption class="left">貸出予約一覧</figcaption>
                  </figure>
                </li>
                <li class="item__box">
                  <div class="item__box--ttl">返却</div>
                  <div class="item__box--txt">返却機材をラベルスキャンし、効率UP<br>また返却予定数日前にメール通知可</div>
                  <figure class="item__box--img">
                    <a data-fancybox href="<?php echo assets_path() ?>img/function/img-group26.webp" class="image"><img src="<?php echo assets_path() ?>img/function/img-group26.webp" alt="" loading="lazy" decoding="async" width="393" height="262"></a>
                    <figcaption class="center">メールの設定画面</figcaption>
                  </figure>
                </li>
              </ul>
            </dd>
          </dl>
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
            <dt><h3>貸出予約の申請を承認制にすることも可能</h3></dt>
            <dd><b>貸出予約時に上長の承認を必要とする場合、ワークフロー機能が有効</b>です。<br>また貸出機材の変更を承認制にすることも可能です。<br>汎用的なワークフロー機能をご用意しているので、任意に稟議を設定し、資産情報と結びついた申請・承認管理が行えます。</dd>
          </dl>
          <figure class="card__box--img">
            <a data-fancybox href="<?php echo assets_path() ?>img/function/img-group18.webp" class="image"><img src="<?php echo assets_path() ?>img/function/img-group18.webp" alt="" loading="lazy" decoding="async" width="393" height="262"></a>
            <figcaption class="card__box--caption">棚卸グループ完了申請</figcaption>
          </figure>
        </div>
      </div>

      <div id="inventory" class="card">
        <h2 class="flex aiC inherit card__ttl">
          <span class="inventory">棚卸</span>
          <div class="flex jcE card__ttl--tag">
            <p>オプション機能</p>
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
              <dd><img src="<?php echo assets_path() ?>img/function/img-group01.svg" alt="" loading="lazy" decoding="async" width="470" height="265"></dd>
            </dl>
            <dl>
              <dd><img src="<?php echo assets_path() ?>img/function/img-group27.webp" alt="" loading="lazy" decoding="async" width="470" height="265"></dd>
            </dl>
          </figure>
        </div>
      </div>

      <div id="movement" class="card">
        <h2 class="flex aiC inherit card__ttl">
          <span class="movement">移動管理（持出管理）</span>
          <div class="flex jcE card__ttl--tag">
            <p>オプション機能</p>
            <p>スマホアプリ対応</p>
          </div>
        </h2>
        <div class="flex gap40 sp-reverse card__box">
          <dl class="card__box--txt full">
            <dt><h3>機材を倉庫から持ち出す際にスマホでラベルスキャン</h3></dt>
            <dd>貸出管理の中で、予約は必要ないが、だれが持ち出したのか、履歴を管理する機能として、スマホアプリを使ってラベルスキャン。<br><b>「だれが」「いつ」「何を」持ち出したのか把握する</b>ことができます。<br>例えば、社内倉庫の中にスマホを置いておき、持ち出す際にラベルスキャンを行うという流れを簡単に実現できます。</dd>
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
            <dd>修理の履歴を登録したり、点検予定の情報を保持して、時期が近づいたらメール通知をすることもできます。分類ごとに点検の周期を設定できるほか、「3回持ち出したら点検」「点検が完了していない場合は貸出不可」などのルール設定も可能です。</dd>
          </dl>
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
            <dd class="others narrow">
              <ul class="flex jcC gap30">
                <li><span class="report">利用者報告</span></li>
                <li><span class="drawing">図面</span></li>
                <li><span class="lease">リース・レンタル</span></li>
                <li><span class="maintenance">保守契約</span></li>
                <li><span class="it">IT資産連携</span></li>
                <li><span class="compose">構成管理</span></li>
                <li><span class="sp">スマホ月額</span></li>
              </ul>
            </dd>
          </dl>
        </div>
      </div>

    </div>
  </section>

  <?php get_template_part( 'template-parts/inquiry', 'lending' ); ?>

</main>

<?php get_footer(); ?>