<?php get_header("ac"); ?>

<main class="price">

  <section class="hero-lower md core">
    <div class="containers">
      <div class="breadcrumb">
        <ul class="flex fS">
          <li><a href="<?php echo esc_url(home_url('/')); ?>">TOP</a></li>
          <li><a href="<?php echo esc_url(home_url('/')); ?>ac/">Assetment Neo for 経理</a></li>
          <li>価格</li>
        </ul>
      </div>
      <h1 class="ttl-primary-lower">価格</h1>
      <div class="hero-lower__lead">利用ユーザー数はどのエディションでも無制限。<br>価格は資産数などで変動します。</div>
    </div>
  </section>

  <section class="fluctuation">
    <div class="containers">
      <h2 class="ttl-secondary">機能と資産数によって価格が変わります</h2>
      <div class="fluctuation__lead">Assetment Neoは、基本機能とオプション機能を組み合わせてお使いいただく製品です。基本機能である台帳管理（資産情報・組織変更・廃棄）をベースに、目的に応じてオプション機能を追加することで、さまざまな業務に対応することができます。<br>Standardエディションは利用する機能と資産数により、月額6万2千円から45万3千円までと価格に幅があります。お客様の要件にあわせた組み合わせのご提案が可能ですので、お気軽にお問い合わせください。<br><br><a href="#standard">Standardの機能組み合わせ例はこちら</a></div>
      <h3 class="ttl-quaternary">価格イメージ</h3>
      <!-- <div class="scroll">
        <figure class="fluctuation__img"><img src="<?php echo assets_path() ?>img/price/img-image02.webp" alt="価格イメージ"></figure>
      </div> -->
      <figure class="fluctuation__img">
        <img src="<?php echo assets_path() ?>img/price/img-image02.svg" alt="価格イメージ" loading="lazy" decoding="async" width="800" height="437">
      </figure>
      <h3 class="ttl-quaternary">価格詳細</h3>
      <div class="scroll">
        <table class="fluctuation__menu v2">
          <colgroup>
            <col>
            <col>
            <col>
            <col>
            <col>
          </colgroup>
          <tbody>
            <tr>
              <th colspan="3" class="taL">Edition</th>
              <!-- <th>Light</th> -->
              <th>Standard</th>
              <th>Enterprise</th>
            </tr>
            <tr>
              <td colspan="3">管理対象資産数 ※1</td>
              <!-- <td class="taC">1,000未満</td> -->
              <td class="taC">1,000～50,000</td>
              <td class="taC">無制限</td>
            </tr>
            <tr>
              <td colspan="3">利用ユーザー数</td>
              <td colspan="2" class="taC"><b class="cR">無制限</b> ※2</td>
            </tr>
            <tr>
              <td rowspan="12">機能</td>
              <td rowspan="6">標準機能</td>
              <td>資産情報</td>
              <!-- <td class="taC">〇</td> -->
              <td class="taC">〇</td>
              <td class="taC">〇</td>
            </tr>
            <tr>
              <td>組織変更</td>
              <!-- <td class="taC">〇</td> -->
              <td class="taC">〇</td>
              <td class="taC">〇</td>
            </tr>
            <tr>
              <td>廃棄</td>
              <!-- <td class="taC">〇</td> -->
              <td class="taC">〇</td>
              <td class="taC">〇</td>
            </tr>
            <tr>
              <td>棚卸</td>
              <!-- <td class="taC">〇</td> -->
              <td class="taC">〇</td>
              <td class="taC">〇</td>
            </tr>
            <tr>
              <td>ラベル印刷</td>
              <!-- <td class="taC">〇</td> -->
              <td class="taC">〇</td>
              <td class="taC">〇</td>
            </tr>
            <tr>
              <td>ワークフロー</td>
              <!-- <td class="taC">〇</td> -->
              <td class="taC">〇</td>
              <td class="taC">〇</td>
            </tr>
            <tr>
              <td rowspan="5">オプション機能</td>
              <td>貸出管理</td>
              <!-- <td class="taC">-</td> -->
              <td class="taC">選択</td>
              <td class="taC">〇</td>
            </tr>
            <tr>
              <td>移動管理</td>
              <!-- <td class="taC">-</td> -->
              <td class="taC">選択</td>
              <td class="taC">〇</td>
            </tr>
            <tr>
              <td>修理・点検</td>
              <!-- <td class="taC">-</td> -->
              <td class="taC">選択</td>
              <td class="taC">〇</td>
            </tr>
            <tr>
              <td>図面</td>
              <!-- <td class="taC">-</td> -->
              <td class="taC">選択</td>
              <td class="taC">〇</td>
            </tr>
            <tr>
              <td>リース・レンタル</td>
              <!-- <td class="taC">-</td> -->
              <td class="taC">選択</td>
              <td class="taC">〇</td>
            </tr>
            <tr>
              <td colspan="2" class="taC join">月額料金</td>
              <!-- <td class="taC"><b>42,000円</b> ※5</td> -->
              <td class="taC"><b>62,000円 ~<br>453,000円</b> ※4</td>
              <td class="taC"><b>個別見積</b> ※3</td>
            </tr>
            <tr>
              <td rowspan="2">環境</td>
              <td rowspan="2">別途対応</td>
              <td>検証環境</td>
              <!-- <td class="taC">-</td> -->
              <td class="taC">選択</td>
              <td class="taC">〇</td>
            </tr>
            <tr>
              <td class="fz14">バックアップサーバー</td>
              <!-- <td class="taC">-</td> -->
              <td class="taC">-</td>
              <td class="taC">〇</td>
            </tr>
          </tbody>
        </table>
      </div>
      <ul class="fluctuation__note">
        <li>管理対象資産とは、廃棄日が設定されておらず、現在保有している資産数を指します。</li>
        <li>本サービスは利用ユーザー数の制限を設けていないため、従業員マスタに登録した全員が利用することができます。</li>
        <li>Enterpriseでは、システムの総利用者数や同時アクセス数、データ量などに応じ、個別見積もりをさせていただきます。</li>
        <li>Standardは管理対象資産数とご利用するオプション機能で価格が決まります。</li>
        <li>Lightは管理対象資産数が1000資産までとなり、オプション追加などはできません</li>
      </ul>
    </div>
  </section>

  <section id="standard" class="standard">
    <div class="containers-s">
      <h2 class="ttl-secondary">Standardの機能組み合わせ例</h2>
      <div class="summary">
        <h3 class="summary__ttl"><span><small>CASE 01 ー</small> 固定資産の棚卸</span></h3>
        <div class="summary__box">
          <dl class="flex summary__box--item">
            <dt class="core">ニーズ</dt>
            <dd>固定資産・リース資産の実査<br>またリース契約の期限管理や費用管理</dd>
            <!-- <dt class="core">オプション</dt>
            <dd>リース・レンタル</dd> -->
            <dt class="core">資産数</dt>
            <dd>5,000資産</dd>
          </dl>
          <dl class="flex jcC aiC gap20 summary__box--price">
            <dt>価格</dt>
            <dd>月額 <b>148,000</b><span> 円</span><small>（税抜）</small></dd>
          </dl>
          <ul class="flex card">
            <li class="card__box">
              <h4 class="card__box--ttl">全機能</h4>
              <figure class="card__box--img core"><img src="<?php echo assets_path() ?>img/price/img-case05.svg" alt="全機能"></figure>
            </li>
            <li class="card__box">
              <h4 class="card__box--ttl v2">必要な機能</h4>
              <figure class="card__box--img core"><img src="<?php echo assets_path() ?>img/price/img-case06.svg" alt="必要な機能"></figure>
            </li>
          </ul>
        </div>
      </div>
      <div class="summary">
        <h3 class="summary__ttl"><span><small>CASE 02 ー</small> 固定資産やリース資産全般の管理</span></h3>
        <div class="summary__box">
          <dl class="flex summary__box--item">
            <dt class="core">ニーズ</dt>
            <dd>固定資産の棚卸を実施<br>また店舗などの建物付帯設備を図面で場所を把握</dd>
            <!-- <dt class="core">オプション</dt>
            <dd>図面</dd> -->
            <dt class="core">資産数</dt>
            <dd>30,000資産</dd>
          </dl>
          <dl class="flex jcC aiC gap20 summary__box--price">
            <dt>価格</dt>
            <dd>月額 <b>33,3000</b><span> 円</span><small>（税抜）</small></dd>
          </dl>
          <ul class="flex card">
            <li class="card__box">
              <h4 class="card__box--ttl">全機能</h4>
              <figure class="card__box--img core"><img src="<?php echo assets_path() ?>img/price/img-case07.svg" alt="全機能"></figure>
            </li>
            <li class="card__box">
              <h4 class="card__box--ttl v2">必要な機能</h4>
              <figure class="card__box--img core"><img src="<?php echo assets_path() ?>img/price/img-case08.svg" alt="必要な機能"></figure>
            </li>
          </ul>
        </div>
      </div>
    </div>
  </section>

  <?php get_template_part( 'template-parts/inquiry', 'ac' ); ?>

</main>

<?php get_footer(); ?>