<?php get_header("lending"); ?>

<main class="lending">

  <section class="hero-is core">
    <div class="containers-full flex aiC sp-reverse">
      <div class="breadcrumb">
        <ul class="flex fS">
          <li><a href="<?php echo esc_url(home_url('/')); ?>">TOP</a></li>
          <li><span>Assetment Neo for 貸出</span></li>
        </ul>
      </div>
      <div class="hero-is__wrap">
        <div class="card">
          <h1 class="ttl-primary-lower hpc-only">Assetment Neo for 貸出</h1>
          <div class="card__lead hpc-only">社内・社外問わず、場所が移動する資産の管理に</div>
          <div class="card__btn flex inherit">
            <a href="<?php echo esc_url(home_url('/')); ?>lending/materials/" class="more">資料ダウンロード</a>
            <a href="<?php echo esc_url(home_url('/')); ?>lending/contact/" class="more red">まずは相談する</a>
          </div>
          <div class="card__box">
          <div class="card__box--ttl"><span>貸出担当者の業務に役立つ<br class="hsp-only">ナレッジを公開中</span></div>
            <ul class="card__box--link flex jcA">
              <li><a href="<?php echo esc_url(home_url('/')); ?>column/category/borrowing/">お役立ちコラム</a></li>
            </ul>
          </div>
        </div>
      </div>
      <figure class="hero-is__img">
        <img src="<?php echo assets_path() ?>img/lending/img-hero.gif" alt="Assetment Neo for 貸出" loading="lazy" decoding="async" width="504" height="448">
      </figure>
      <div class="hsp-only sp-wrap">
        <h1 class="ttl-primary-lower cW">Assetment Neo for 貸出</h1>
        <div class="card__lead">社内・社外問わず、場所が移動する資産の管理に</div>
      </div>
    </div>
  </section>

  <section class="about">
    <div class="containers-s">
      <h2 class="ttl-secondary">Assetment Neo for 貸出とは</h2>
      <div class="lead">Assetment Neoは、バーコードやQRコード、RFIDのタグなどを活用して、<br>さまざまな社内資産の貸出管理が行えるシステムです。</div>
      <h3 class="speech"><span>貸出担当者様の管理業務のお悩みを<br class="sp-only">解決します</span></h3>
      <div class="flex">
        <a href="#anc01" class="card">
          <dl class="card__wrap">
            <dt class="card__ttl">貸出予約</dt>
            <dd class="card__box">
              <figure class="card__box--img"><img src="<?php echo assets_path() ?>img/lending/img-about01.svg" alt="貸出予約" loading="lazy" decoding="async" width="205" height="106"></figure>
              <ul class="card__box--list">
                <li>現場（借りたい人）から頻繁に問い合わせがくる</li>
                <li>在庫把握をリアルタイムにできていない</li>
                <li>又貸しを禁止したい</li>
              </ul>
            </dd>
          </dl>
        </a>
        <a href="#anc02" class="card">
          <dl class="card__wrap">
            <dt class="card__ttl">貸出（出庫）</dt>
            <dd class="card__box">
              <figure class="card__box--img"><img src="<?php echo assets_path() ?>img/lending/img-about02.svg" alt="貸出（出庫）" loading="lazy" decoding="async" width="205" height="106"></figure>
              <ul class="card__box--list">
                <li>梱包内容の組み合わせが複雑でチェックが大変</li>
                <li>倉庫担当者への出荷指示に追われてしまう</li>
              </ul>
            </dd>
          </dl>
        </a>
        <a href="#anc03" class="card">
          <dl class="card__wrap">
            <dt class="card__ttl">返却</dt>
            <dd class="card__box">
              <figure class="card__box--img"><img src="<?php echo assets_path() ?>img/lending/img-about03.svg" alt="返却" loading="lazy" decoding="async" width="205" height="106"></figure>
              <ul class="card__box--list">
                <li>どの機材が返却されていないか把握できていない</li>
                <li>貸出予約の延長に手間がかかる</li>
              </ul>
            </dd>
          </dl>
        </a>
        <a href="#anc04" class="card">
          <dl class="card__wrap">
            <dt class="card__ttl">管理</dt>
            <dd class="card__box">
              <figure class="card__box--img"><img src="<?php echo assets_path() ?>img/lending/img-about04.svg" alt="管理" loading="lazy" decoding="async" width="205" height="106"></figure>
              <ul class="card__box--list">
                <li>未返却分の督促連絡に時間をとられている</li>
                <li>Excelでの管理に限界を感じている</li>
                <li>他倉庫のものを有効活用できない</li>
              </ul>
            </dd>
          </dl>
        </a>
      </div>
    </div>
  </section>

  <section class="scene">
    <div class="containers-s">
      <h2 class="ttl-secondary">業務シーンごとの便利な機能</h2>
      <div class="lead">予約、貸出、返却などのそれぞれの業務シーンごとに、便利な機能を豊富にご用意しています。</div>

      <div id="anc01" class="card left">
        <h3 class="card__ttl"><span>貸出予約</span></h3>
        <ul class="flex">
          <li class="item">
            <h4 class="item__ttl">在庫確認＆貸出予約</h4>
            <div class="item__txt">
              <p>予約状況をリアルタイムに確認＆貸出予約ができます。ブラウザからだけでなく、スマホアプリからも貸出予約が行えます。<br>予約時の項目は自由に設定可能。<br><b>空いている資産だけを検索したり、個体ごとではなくセット品での予約にも対応。また未返却のものは赤で強調表示されるため、状況を一目で確認できます。</b></p>
              <p>予約機能を使わなくても、持ち出しの入出庫記録を残すことも可能です。</p>
            </div>
            <figure class="item__img">
              <a data-fancybox href="<?php echo assets_path() ?>img/function/img-group23-l.webp" class="image"><img src="<?php echo assets_path() ?>img/function/img-group23.webp" alt="" loading="lazy" decoding="async" width="393" height="262" class="non"></a>
              <figcaption class="bottom">カレンダー表示で視覚的に空き状況を把握</figcaption>
              <figcaption class="top">スマホからの予約も可能</figcaption>
            </figure>
          </li>
          <li class="item">
            <h4 class="item__ttl">ワークフローで予約申請</h4>
            <div class="item__txt">
              <p><b>ワークフローで貸出予約の申請をすることができます。</b><br>汎用的なワークフロー機能をご用意しているので、任意に稟議を設定し、資産情報と結びついた申請・承認管理が行えます。<br>承認がおりたら貸出（出庫）担当者へメール通知することも可能です。</p>
            </div>
            <figure class="item__img">
              <a data-fancybox href="<?php echo assets_path() ?>img/lending/img-scene02-l.webp" class="image">
                <img src="<?php echo assets_path() ?>img/lending/img-scene02.webp" alt="ワークフローで予約申請" loading="lazy" decoding="async" width="420" height="266" class="non">
              </a>
              <figcaption class="item__img--caption">ワークフロー機能</figcaption>
            </figure>
          </li>
        </ul>
      </div>

      <div id="anc02" class="card right">
        <h3 class="card__ttl"><span>貸出（出庫）</span></h3>
        <ul class="flex">
          <li class="item">
            <h4 class="item__ttl">ラベルスキャンで貸出登録</h4>
            <div class="item__txt">
              <p>貸出（出庫）時はラベルスキャンで貸出登録、発送を行います。<br><b>貸出機材の一つひとつにバーコードラベルを貼付してラベル管理することで、貸出業務を正確に、かつ効率的に行うことができます。</b></p>
              <p><b>またRFIDを使うと、段ボールに梱包されているものでも開梱せずスキャンすることができ、大幅な効率化が期待できます。</b></p>
            </div>
            <figure class="item__img"><img src="<?php echo assets_path() ?>img/lending/img-scene03.webp" alt="ラベルスキャンで貸出登録" loading="lazy" decoding="async" width="420" height="266"></figure>
          </li>
          <li class="item">
            <h4 class="item__ttl">各種帳票出力</h4>
            <div class="item__txt">
              <p>貸出予定一覧から貸出票や預かり票など各種帳票を<b>簡単に出力。</b>帳票の情報をもとに機材の梱包、顧客への発送を行います。<br><b>予約者と貸出（出庫）担当者のやりとりが不要になり、スムーズに業務を遂行できます。</b></p>
            </div>
            <figure class="item__img">
              <a data-fancybox href="<?php echo assets_path() ?>img/function/img-group25-l.webp" class="image"><img src="<?php echo assets_path() ?>img/function/img-group25.webp" alt="" loading="lazy" decoding="async" width="393" height="262" class="non"></a>
              <figcaption class="item__img--caption">貸出票（出荷指示書）</figcaption>
            </figure>
          </li>
        </ul>
      </div>

      <div id="anc03" class="card left">
        <h3 class="card__ttl"><span>返却</span></h3>
        <ul class="flex">
          <li class="item">
            <h4 class="item__ttl">ラベルスキャンで返却登録</h4>
            <div class="item__txt">
              <p>返却された資産をラベルスキャンし、状態を確認後、棚などへ保管します。</p>
              <p>返却後に検品期間を設けるため、連続貸出を制限する機能などもあります。（貸出ルールの設定）</p>
            </div>
            <figure class="item__img"><img src="<?php echo assets_path() ?>img/lending/img-scene03.webp" alt="ラベルスキャンで返却登録" loading="lazy" decoding="async" width="420" height="266"></figure>
          </li>
          <li class="item">
            <h4 class="item__ttl">未返却資産の確認</h4>
            <div class="item__txt">
              <p>未返却一覧で返却予定日に返却されなかった資産を一覧で把握したり、貸出先ごとに返却状況を確認することができます。</p>
              <p>貸出期間を変更することで、返却予定日を延長することも可能です。</p>
            </div>
            <figure class="item__img">
              <a data-fancybox href="<?php echo assets_path() ?>img/lending/img-scene05.webp" class="image">
                <img src="<?php echo assets_path() ?>img/lending/img-scene05.webp" alt="未返却資産の確認" loading="lazy" decoding="async" width="420" height="266">
              </a>
              <figcaption class="item__img--caption">未返却リスト</figcaption>
            </figure>
          </li>
        </ul>
      </div>

      <div id="anc04" class="card right">
        <h3 class="card__ttl"><span>管理</span></h3>
        <ul class="flex">
          <li class="item">
            <h4 class="item__ttl">期限管理</h4>
            <div class="item__txt">
              <p>貸出期限を過ぎても資産が返却されなかった場合は、<b>貸出担当者や管理者宛に通知メールが自動送信</b>されます。<br>未返却状態の機材が次にいつ貸し出されるのかを確認し、貸出スケジュールを変更するかどうかの判断が可能になります。</p>
            </div>
            <figure class="item__img w60p">
              <a data-fancybox href="<?php echo assets_path() ?>img/lending/img-scene06.webp" class="image">
                <img src="<?php echo assets_path() ?>img/lending/img-scene06.webp" alt="期限管理" loading="lazy" decoding="async" width="420" height="266">
              </a>
              <figcaption class="item__img--caption">期限管理のメール設定</figcaption>
            </figure>
          </li>
          <li class="item">
            <h4 class="item__ttl">稼働率分析</h4>
            <div class="item__txt">
              <p>貸出資産の稼働率を集計することで、<b>余分な資産や足りない資産を把握することができ、</b>保有台数を決める参考としたり、コスト削減を図ることが可能になります。</p>
              <p><b>ロケーション別の稼働率もわかる</b>ので、「東日本エリアの倉庫で足りない機材があるが、西日本エリアで数に余裕のある場合は、新規購入せずに倉庫間で機材を移動させる」といった効率の良い運用を行うことができます。</p>
            </div>
            <figure class="item__img w70p">
              <a data-fancybox href="<?php echo assets_path() ?>img/lending/img-scene07.webp" class="image">
                <img src="<?php echo assets_path() ?>img/lending/img-scene07.webp" alt="稼働率分析" loading="lazy" decoding="async" width="420" height="266">
              </a>
              <figcaption class="item__img--caption">稼働率分析</figcaption>
            </figure>
          </li>
        </ul>
      </div>

      <div class="brand">
        <div class="brand__in">
          <h3 class="brand__ttl">Assetment Neo for 貸出は、<br>社内資産の貸出業務を円滑に行うための機能を豊富にご用意しています。</h3>
          <a href="<?php echo esc_url(home_url('/')); ?>lending/function/" class="more gray">機能一覧を見る</a>
        </div>
      </div>
        
    </div>
  </section>

  <section class="every">
    <div class="containers-s">
      <h2 class="ttl-secondary">あらゆる貸出業務に活用できます</h2>
      <div class="lead">社外への貸出、社内での持出・貸出問わず、あらゆる貸出業務でご活用いただけます。</div>
      <div class="flex">
        <div class="card">
          <h3 class="card__ttl"><span>販売促進を目的とした<br>自社商品の貸出業務</span></h3>
          <div class="item">
            <div class="item__ttl"><span class="v1">自社商品の顧客への貸出<br>（デモ機・評価機）</span></div>
            <div class="item__ttl"><span class="v2">展示会・イベント会場での貸出</span></div>
            <h4 class="item__sub"><span>貸出対象となる製品例</span></h4>
            <ul class="flex inherit item__list">
              <li>ME機器</li>
              <li>計測器・診断器</li>
              <li>健康器具</li>
              <li>家具</li>
              <li>測定器</li>
              <li>ウェディング関連</li>
              <li>スマホ等のモック</li>
              <li>教育素材</li>
              <li>プリンター・スキャナ</li>
              <li>プロジェクター</li>
              <li>ソーラーシステム</li>
              <li>インプラント</li>
              <li>ネットワーク機器</li>
              <li>スポーツシューズ</li>
            </ul>
            <div class="item__txt">など</div>
          </div>
        </div>
        <div class="card">
          <h3 class="card__ttl"><span>業務を実施するために必要な<br>機材の持出・貸出業務</span></h3>
          <div class="item">
            <div class="item__ttl"><span class="v3">プロジェクトごとの機材の利用</span></div>
            <div class="item__ttl"><span class="v4">社外業務に必要な機材の持出</span></div>
            <h4 class="item__sub"><span>貸出対象となる製品例</span></h4>
            <ul class="flex inherit item__list">
              <li>ゲーム機</li>
              <li>アニメの素材</li>
              <li>計量器</li>
              <li>特殊車両</li>
              <li>撮影機材</li>
              <li>測量機</li>
              <li>金型</li>
              <li>パソコン</li>
              <li>工事現場の機材</li>
              <li>スポーツ器具</li>
              <li>鍵</li>
              <li>映像機器・音響機器</li>
              <li>契約書類や設計図書</li>
            </ul>
            <div class="item__txt">など</div>
          </div>
        </div>
      </div>
      
    </div>
  </section>

  <section class="tool">
    <div class="containers-s">
      <div class="group">
        <h2 class="ttl-secondary">他システムとの違い</h2>
        <figure class="group__img"><img src="<?php echo assets_path() ?>img/lending/img-tool01.svg" alt="他システムとの違い" loading="lazy" decoding="async" width="815" height="480"></figure>
        <div class="lead mb0">Assetment Neo for 貸出は社内資産の在庫を適正に管理するためのシステムです。<br>出庫対応だけでなく、モノが返却される前提での貸出管理が必要になります。<br>同じような在庫管理システムとして倉庫管理システム（WMS）がありますが、WMSの対象物は商品在庫なので返却の概念はありません。<br><br>また販売管理システムに搭載されている在庫管理機能も、WMSと同様に商品在庫を対象としているので、Assetment Neo for 貸出と似たような「在庫」「入庫」「出庫」「棚卸」といった名称が使われているものの、本質的にはまったく異なる機能になります。</div>
      </div>
    </div>
  </section>

  <?php get_template_part( 'template-parts/inquiry', 'lending' ); ?>

</main>

<?php get_footer(); ?>