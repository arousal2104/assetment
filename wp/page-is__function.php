<?php get_header("is"); ?>

<main class="function">

  <section class="hero-lower md core">
    <div class="containers">
      <div class="breadcrumb">
        <ul class="flex fS">
          <li><a href="<?php echo esc_url(home_url('/')); ?>">TOP</a></li>
          <li><a href="<?php echo esc_url(home_url('/')); ?>is/">Assetment Neo for 情シス</a></li>
          <li>機能一覧</li>
        </ul>
      </div>
      <h1 class="ttl-primary-lower">機能一覧</h1>
      <div class="hero-lower__lead">Assetment Neo for 情シスは、セキュリティ対策と物品管理の効率化を<br>実現する機能をワンセットでご提供しています。</div>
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
        <li><a href="#report" class="report">利用者報告</a></li>
        <li><a href="#it" class="it">IT資産連携</a></li>
        <li><a href="#maintenance" class="maintenance">保守契約</a></li>
        <li><a href="#lease" class="lease">リース・レンタル</a></li>
        <li><a href="#repair" class="repair">修理・点検</a></li>
        <li><a href="#loan" class="loan">貸出管理</a></li>
        <li><a href="#movement" class="movement">移動管理</a></li>
        <li><a href="#drawing" class="drawing">図面</a></li>
        <li><a href="#etc" class="etc">その他</a></li>
      </ul>
    </div>
  </section>

  <section class="group">
    <div class="containers-s">

      <div id="assets" class="card">
        <h2 class="flex aiC inherit card__ttl mb40">
          <span class="assets">資産情報</span>
          <div class="flex jcE card__ttl--tag">
            <p>標準機能</p>
            <p>スマホアプリ対応</p>
          </div>
        </h2>
        <div class="flex gap40 sp-reverse card__box">
          <dl class="card__box--txt">
            <dt><h3>Assetment Neoの土台部分となる台帳管理機能</h3></dt>
            <dd>今まで<b>バラバラに管理していた社内のあらゆる台帳を一元管理</b>。豊富な機能で管理業務を強力にサポートします。<br>資産情報の管理画面では一覧表示（View）を新規作成したり、運用に合わせて管理項目を自由に追加・変更することが可能です。<br>スマホアプリを使って、その場で資産の情報を確認・更新することもできます。</dd>
          </dl>
          <figure class="card__box--img">
            <a data-fancybox href="<?php echo assets_path() ?>img/function/img-group01-l.webp" class="image"><img src="<?php echo assets_path() ?>img/function/img-group01-l.webp" alt="" loading="lazy" decoding="async" width="393" height="262" class="non"></a>
            <figcaption class="card__box--caption">
              <p class="assets__caption--bottom">資産一覧</p>
              <p class="assets__caption--top">資産入力（更新）</p>
            </figcaption>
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
            <dd>資産管理をする上で、<b>利用部門の管理は『責任所在を明確化する』ためにもとても重要</b>。しかし、組織変更（新設・統合・分割・廃止）があった際の利用部門の更新は大変な作業です。<br>Assetment Neoは、組織変更に特化した機能を搭載。管理者の作業負担を大幅に軽減します。</dd>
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
          <dl class="card__box--txt">
            <dt><h3>廃棄の申請からマニフェストの期限管理までサポート</h3></dt>
            <dd>資産購入時の台帳登録は行っているものの、廃棄時の管理はしていないので、台帳記載の資産は増えていくばかり…。<br>そんな事態を防ぐため、Assetment Neoは廃棄業務に関する専用機能を搭載。<br><b>廃棄申請から始まり、廃棄場所に資産を集める流れや、廃棄業者の管理（マニフェストの管理）まで対応</b>しています。</dd>
          </dl>
          <figure class="card__box--img">
            <a data-fancybox href="<?php echo assets_path() ?>img/function/img-group03-l.webp" class="image"><img src="<?php echo assets_path() ?>img/function/img-group03-l.webp" alt="" loading="lazy" decoding="async" width="393" height="262"></a>
            <figcaption class="card__box--caption">マニフェスト期限一覧</figcaption>
          </figure>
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
              <!-- <dt>各種ラベル、リーダーに対応</dt> -->
              <dd><img src="<?php echo assets_path() ?>img/function/img-group01.svg" alt="" loading="lazy" decoding="async" width="470" height="265"></dd>
            </dl>
            <dl>
              <!-- <dt>棚卸方法もいろいろ</dt> -->
              <dd><img src="<?php echo assets_path() ?>img/function/img-group27.webp" alt="" loading="lazy" decoding="async" width="470" height="265"></dd>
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
            <dt><h3>移動・廃棄などの稟議申請に</h3></dt>
            <dd>資産利用におけるさまざまな稟議申請に使える機能です。稟議内容は任意に作成でき、承認・回覧ルートの定義も可能です。棚卸の完了を申請制にすることで、棚卸結果の責任所在を明確にすることもできます。<br>また情シス部門が行うシステム変更作業においても、<b>ワークフロー履歴をシステム変更の作業履歴として活用</b>できます。</dd>
          </dl>
          <figure class="card__box--img">
            <a data-fancybox href="<?php echo assets_path() ?>img/function/img-group13-l.webp" class="image"><img src="<?php echo assets_path() ?>img/function/img-group13-l.webp" alt="" loading="lazy" decoding="async" width="393" height="262"></a>
            <figcaption class="card__box--caption">稟議状況一覧</figcaption>
          </figure>
        </div>
      </div>

      <div id="report" class="card">
        <h2 class="flex aiC inherit card__ttl">
          <span class="report">利用者報告</span>
          <div class="flex jcE card__ttl--tag">
            <p>標準機能</p>
          </div>
        </h2>
        <div class="flex gap40 sp-reverse card__box">
          <dl class="card__box--txt">
            <dt><h3>誰が何を使っているかを把握</h3></dt>
            <dd>PCやスマホなど、個人への支給物に対し、自分がどの資産を利用しているかを各自報告させる機能です。<br>本来はすべての資産を棚卸することが理想ですが、難しい場合は「利用者報告があった資産は『棚卸が行われた』とみなす」運用も有効です。報告がなかった資産の棚卸だけを行い、工数削減をすることができます（みなし棚卸）。</dd>
          </dl>
          <figure class="card__box--img">
            <a data-fancybox href="<?php echo assets_path() ?>img/function/img-group05-l.webp" class="image"><img src="<?php echo assets_path() ?>img/function/img-group05-l.webp" alt="" loading="lazy" decoding="async" width="393" height="262"></a>
            <figcaption class="card__box--caption">利用資産報告</figcaption>
          </figure>
        </div>
      </div>

      <div id="it" class="card">
        <h2 class="flex aiC inherit card__ttl">
          <span class="it">IT資産連携</span>
          <div class="flex jcE card__ttl--tag">
            <p>標準機能</p>
          </div>
        </h2>
        <div class="flex gap40 sp-reverse card__box">
          <dl class="card__box--txt full">
            <dt><h3>IT資産管理ツールと連携して、資産管理の正確性・効率性を向上</h3></dt>
            <dd>IT資産管理ツールは、PCの利用状況の把握に特化した機能を持っていますが、「購入したけど稼働していないPC」や「所在が不明なPC」を把握することはできません。<br>IT資産管理ツールとAssetment Neoを連携することで、<b>資産の稼働状況の差異を明確にし、問題を把握することが可能になります</b>。<br>またIT資産管理ツールで検出されなかった資産だけを棚卸することで、棚卸作業の負担軽減にもつながります（みなし棚卸）。</dd>
          </dl>
          <figure class="flex jcA card__box--img non full">
            <div class="table">
              <table>
                <tr>
                  <th colspan="2">連携実績のある製品</th>
                </tr>
                <tr>
                  <td>ハンモック</td>
                  <td>AssetView</td>
                </tr>
                <tr>
                  <td>エムオーテックス</td>
                  <td>LanScope Cat</td>
                </tr>
                <tr>
                  <td>Sky</td>
                  <td>SKYSEA Client View</td>
                </tr>
                <tr>
                  <td>JALインフォテック</td>
                  <td>PalletControl</td>
                </tr>
                <tr>
                  <td>ディー・オー・エス</td>
                  <td>System Support best1</td>
                </tr>
                <tr>
                  <td>インターコム</td>
                  <td>MaLion</td>
                </tr>
              </table>
              <div class="note">※上記以外の製品でもCSV出力ができれば連携可能</div>
            </div>
            <dl>
              <dd><img src="<?php echo assets_path() ?>img/function/img-group04.svg" alt="" loading="lazy" decoding="async" width="470" height="265"></dd>
            </dl>
          </figure>
        </div>
      </div>

      <div id="maintenance" class="card">
        <h2 class="flex aiC inherit card__ttl mb40">
          <span class="maintenance">保守契約</span>
          <div class="flex jcE card__ttl--tag">
            <p>オプション機能</p>
          </div>
        </h2>
        <div class="flex gap40 sp-reverse card__box">
          <dl class="card__box--txt">
            <dt><h3>IT機器やソフトウェアの保守契約を資産と結びつけて管理</h3></dt>
            <dd>保守契約と資産を結びつけて管理する機能です。保守契約の更新時には期限通知メールを送信します。<br>保守費用を一覧表示することで、次年度の予算策定時の現状把握に役立ちます。<br><b>ソフトウェアのライセンスも資産と結びつけることができるので、どのライセンスがどの機器で利用されているかも把握</b>できます。</dd>
          </dl>
          <figure class="card__box--img">
            <a data-fancybox href="<?php echo assets_path() ?>img/function/img-group09-l.webp" class="image"><img src="<?php echo assets_path() ?>img/function/img-group09-l.webp" alt="" loading="lazy" decoding="async" width="393" height="262" class="non"></a>
            <figcaption class="card__box--caption">
              <p class="maintenance__caption--bottom">保守契約資産一覧</p>
              <p class="maintenance__caption--top">保守契約入力（更新）</p>
            </figcaption>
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
            <dd>リース専用のシステムに負けない本格的なリース契約管理機能を搭載。<br><b>資産情報、契約情報の管理だけでなく、割賦などの月単位の費用設定も可能です</b>。<br>数万資産のリース契約を行っている企業でも安心してお使いいただける機能です。</dd>
          </dl>
          <figure class="card__box--img">
            <a data-fancybox href="<?php echo assets_path() ?>img/function/img-group07-l.webp" class="image"><img src="<?php echo assets_path() ?>img/function/img-group07-l.webp" alt="" loading="lazy" decoding="async" width="393" height="262"></a>
            <figcaption class="card__box--caption">リース・レンタル契約期限一覧</figcaption>
          </figure>
        </div>
      </div>

      <div id="repair" class="card">
        <h2 class="flex aiC inherit card__ttl mb40">
          <span class="repair">修理・点検</span>
          <div class="flex jcE card__ttl--tag">
            <p>オプション機能</p>
          </div>
        </h2>
        <div class="flex gap40 sp-reverse card__box">
          <dl class="card__box--txt">
            <dt><h3>修理情報や点検情報を履歴でデータベース管理</h3></dt>
            <dd><b>資産ごとに修理・点検履歴や費用、返却予定日などを管理する機能</b>です。<br>資産の修理情報をDB化することで、故障が多い物なのか、部門の使い方に問題があるのか、といった傾向が把握できるようになります。</dd>
          </dl>
          <figure class="card__box--img">
            <a data-fancybox href="<?php echo assets_path() ?>img/function/img-group10-l.webp" class="image"><img src="<?php echo assets_path() ?>img/function/img-group10-l.webp" alt="" loading="lazy" decoding="async" width="393" height="262" class="non"></a>
            <figcaption class="card__box--caption">
              <p class="repair__caption--bottom">修理一覧</p>
              <p class="repair__caption--top">修理・点検入力（更新）</p>
            </figcaption>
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
          <dl class="card__box--txt">
            <dt><h3>予約から出荷、返却期限の管理、各種帳票の出力も対応</h3></dt>
            <dd>共有機材の社内貸出や、外注先などの社外への貸出などに対応した機能です。テレワーク中の従業員に貸与する機器の貸出管理にも活用できます。<br><b>カレンダー表示で予約状況が確認できるほか、貸出票や預り証などの各種帳票も発行可能</b>。返却予定日の期限管理にも対応しています。</dd>
          </dl>
          <figure class="card__box--img">
            <a data-fancybox href="<?php echo assets_path() ?>img/function/img-group08-l.webp" class="image"><img src="<?php echo assets_path() ?>img/function/img-group08-l.webp" alt="" loading="lazy" decoding="async" width="393" height="262"></a>
            <figcaption class="card__box--caption">貸出カレンダー予約</figcaption>
          </figure>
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
          <dl class="card__box--txt">
            <dt><h3>スマホでのラベルスキャンで簡単に持出管理</h3></dt>
            <dd>iPhoneをラベル読み取りの専用端末として使用し、資産に貼付したラベルをスキャンして、資産の持出管理を行う機能です。<br>PCの持出管理を行う場合、持ち出し時にラベルをスキャンしてスマホから持出申請を行います。戻す際にもスキャンで返却登録を行います。<br><b>手書きの表で管理するより圧倒的に楽になるので、記載漏れの抑制に繋がります</b>。</dd>
          </dl>
          <figure class="card__box--img non"><img src="<?php echo assets_path() ?>img/function/img-group14.webp" alt="" loading="lazy" decoding="async" width="393" height="262"></figure>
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
            <dt><h3>ネットワーク敷設図の管理で資産の設置場所を把握</h3></dt>
            <dd>オフィスのフロア図やネットワーク敷設図などの図面をDB化して共有する機能です。<br>フロアマップを取り込み、床下の配線情報を記載したりルーターの設置場所にピン表示ができるので、機器の位置を視覚化でき、遠隔地のサポートなどもスムーズに行えます。</dd>
          </dl>
          <figure class="card__box--img">
            <a data-fancybox href="<?php echo assets_path() ?>img/function/img-group11-l.webp" class="image"><img src="<?php echo assets_path() ?>img/function/img-group11-l.webp" alt="" loading="lazy" decoding="async" width="393" height="262"></a>
            <figcaption class="card__box--caption">フロア図</figcaption>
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
            <dd class="others">
              <ul class="flex jcC gap30">
                <li><span class="compose">構成管理</span></li>
                <li><span class="sp">スマホ月額</span></li>
              </ul>
            </dd>
          </dl>
        </div>
      </div>

    </div>
  </section>

  <?php get_template_part( 'template-parts/inquiry', 'is' ); ?>

</main>

<?php get_footer(); ?>