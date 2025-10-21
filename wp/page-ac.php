<?php get_header("ac"); ?>

<main class="ac">

  <section class="hero-is core">
    <div class="containers-full flex aiC sp-reverse">
      <div class="breadcrumb">
        <ul class="flex fS">
          <li><a href="<?php echo esc_url(home_url('/')); ?>">TOP</a></li>
          <li><span>Assetment Neo for 経理</span></li>
        </ul>
      </div>
      <div class="hero-is__wrap">
        <div class="card">
          <h1 class="ttl-primary-lower hpc-only">Assetment Neo for 経理</h1>
          <div class="card__lead hpc-only">固定資産の物品管理に特化したシステムで<br>正確で効率的な棚卸を実現</div>
          <div class="card__btn flex inherit">
            <a href="<?php echo esc_url(home_url('/')); ?>ac/materials/" class="more">資料ダウンロード</a>
            <a href="<?php echo esc_url(home_url('/')); ?>ac/contact/" class="more red">まずは相談する</a>
          </div>
          <div class="card__box">
          <div class="card__box--ttl"><span>経理担当者の業務に役立つ<br class="hsp-only">ナレッジを公開中</span></div>
            <ul class="card__box--link flex jcA">
              <li><a href="<?php echo esc_url(home_url('/')); ?>column/category/accounting/">お役立ちコラム</a></li>
            </ul>
          </div>
        </div>
      </div>
      <figure class="hero-is__img">
        <img src="<?php echo assets_path() ?>img/ac/img-hero.gif" alt="Assetment Neo for 経理" loading="lazy" decoding="async" width="504" height="448">
      </figure>
      <div class="hsp-only sp-wrap">
        <h1 class="ttl-primary-lower cW">Assetment Neo for 経理</h1>
        <div class="card__lead">固定資産の物品管理に特化したシステムで<br>正確で効率的な棚卸を実現</div>
      </div>
    </div>
  </section>

  <section class="accounting">
    <div class="containers-s">
      <h2 class="ttl-secondary">Assetment Neo for 経理とは</h2>
      <div class="lead">固定資産の棚卸におけるミスや不正の原因は、物品管理が徹底できていないことにあります。<br>Assetment Neo for 経理は、<b>正確かつ効率的な固定資産の棚卸を実現する社内資産管理システムです。</b></div>
      <div class="speech"><span>固定資産の実査における課題を解決します</span></div>
      <div class="card">
        <!-- <h3 class="card__ttl"><span>課題01：正確性と効率化</span></h3> -->
        <ul class="flex jcC gap5 card__list">
          <li>現場が実査をちゃんと行わず、すべて「資産あり」と報告してくる…</li>
          <li>実査時に、誤って異なる資産にチェックしている…</li>
          <li>各部門からの報告を転記し、取りまとめるのが大変…</li>
        </ul>
        <h4 class="flex jcC aiE card__sub">
          <span>解決！</span>
          <b>ラベルの活用で、Excelや目視による棚卸から脱却</b>
        </h4>
        <div class="flex aiC card__box">
          <div class="card__box--txt">
            <p>ラベルを使った棚卸システムを導入することで、正確性と効率化を大幅にアップすることができます。</p>
            <p>Excelでの棚卸における虚偽の報告やヒューマンエラーは、ラベルスキャンで解決。また<b>部門ごとの棚卸表の作成・配布作業や、各部門からの棚卸結果の報告を集約し転記する作業はすべてシステムが自動で行う</b>ため、経理部門の作業負荷を大幅に軽減できます。</p>
          </div>
          <figure class="card__box--img"><img src="<?php echo assets_path() ?>img/ac/img-accounting01.svg" alt="ラベルの活用で、Excelや目視による棚卸から脱却" loading="lazy" decoding="async" width="410" height="250"></figure>
        </div>
        <a href="<?php echo esc_url(home_url('/')); ?>ac/rfid/" class="more gray">もっと詳しく見る</a>
      </div>
      <div class="card">
        <!-- <h3 class="card__ttl"><span>課題02：責任所在の明確化</span></h3> -->
        <!-- <ul class="flex jcC gap5 card__list col2">
          <li>棚卸を各部門に依頼しても、上長は部下に任せっきりで自身は関与しない…</li>
          <li>現場にちゃんと棚卸を行ってほしいが、経理の指導が悪いと責任転嫁される…</li>
        </ul>
        <h4 class="flex jcC aiE card__sub">
          <span>解決！</span>
          <b>棚卸の結果報告をワークフローで行い、「責任所在」を明確化</b>
        </h4>
        <div class="flex card__box v2">
          <figure class="card__box--img">
            <a data-fancybox href="/assets/img/ac/img-accounting02.webp" class="image">
              <img src="/assets/img/ac/img-accounting02.webp" alt="棚卸の結果報告をワークフローで行い、「責任所在」を明確化" loading="lazy" decoding="async" width="340" height="245">
            </a>
            <figcaption class="card__box--caption">棚卸グループ完了申請</figcaption>
          </figure>
          <div class="card__box--txt">
            <p>固定資産の棚卸は経理部門が主導するものですが、<b>実査の責任所在はあくまでも現場部門です。</b></p>
            <p>この点を明確にするためには、経理担当者と現場部門の担当者による<b>担当者同士のやりとりではなく、部門間のやりとりに変えることができるワークフローが有効です。</b></p>
            <p>現場部門は自部門の上長承認を経て実査の結果報告を行い、経理部門はそれを取りまとめ、会社へ報告するというというのが正規のフロー。<br>責任所在の明確化は、社内資産管理の必要性を認知させ、いいかげんな管理を行わない企業文化の形成にもつながります。</p>
          </div>
        </div>
        <a href="/ac/workflow/" class="more gray">もっと詳しく見る</a> -->
        <h3 class="card__sub v2"><b>ここまでできる！<br>経理担当者様のお悩みを<br class="sp-only">解決する機能</b></h3>
        <div class="card__box--txt full">Assetment Neo for 経理が効果を発揮するのは<b>棚卸シーンだけではありません。</b><br>固定資産管理のフロントシステムとして以下のようなお悩みも解決できます。</div>
        <div class="flex gap20">
          <div class="item">
            <ul class="item__list v1">
              <li>減価償却費の計上ができない・・・</li>
              <li>棚卸時の不明理由が廃棄済み・・・</li>
            </ul>
            <h4 class="item__ttl">組織変更の対応と<br>廃棄管理の徹底</h4>
            <a href="<?php echo esc_url(home_url('/')); ?>ac/discard/" class="more gray">もっと詳しく見る</a>
          </div>
          <div class="item">
            <ul class="item__list">
              <li>現場部門のいい加減な棚卸が<br>経理の責任にされる・・・</li>
            </ul>
            <h4 class="item__ttl">「ワークフロー」で<br>責任所在を明確化！</h4>
            <a href="<?php echo esc_url(home_url('/')); ?>ac/workflow/" class="more gray">もっと詳しく見る</a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- <section class="important">
    <div class="containers-s">
      <h2 class="ttl-secondary">「廃棄・移動・組織変更」を含めた物品管理が重要です！</h2>
      <div class="item">
        <h2 class="flex jcC aiE item__ttl">
          <span>不明資産の追求</span>
          <b>廃棄業務を徹底することで所在不明な資産をなくす</b>
        </h2>
        <div class="item__box">
          <div class="item__box--txt full">
            <p>使わなくなった資産を廃棄する正常な処理も、棚卸時に見つからなかった詳細不明な資産の処理も、経理としては除却損の払い出しの観点では同じ扱いです。そのため廃棄管理を軽視し、<b>理由が曖昧なまま「廃棄」として処理されてしまうことがあります。</b><br>これでは本来あるべき運用とは言えません。<b>見つからない資産があるということは、私物化されていたり、横流し・不法投棄など隠れた問題があるかもしれず、企業としては放っておけない事態です。</b><br>これらの隠れた問題を浮き彫りにするためには、廃棄管理を徹底し、棚卸時の曖昧な不明理由を取り除くことが重要。「廃棄したけど情報更新を忘れた」という言い訳ができない環境を作ることで、所在不明な資産は自ずとなくなります。</p>
          </div>
          <figure class="item__box--img full"><img src="<?php echo assets_path() ?>img/ac/img-important01.svg" alt="廃棄業務を徹底することで所在不明な資産をなくす" loading="lazy" decoding="async" width="490" height="327"></figure>
        </div>
      </div>
      <div class="item">
        <h2 class="flex jcC aiE item__ttl v2">
          <span>減価償却費の計上</span>
          <b>利用部門を正確に把握し、減価償却費の部門計上を適正化</b>
        </h2>
        <div class="item__box">
          <div class="item__box--txt full">
            <p>減価償却費を固定資産の利用部門に計上している場合、適正な計上を行うためにも<b>利用部門のメンテナンスは非常に重要です。</b><br>利用部門の変更が発生する主なケースは以下の3点。</p>
          </div>
          <ul class="flex jcC gap40 item__box--sub">
            <li>資産だけの部門移動</li>
            <li>人事異動に伴う移動</li>
            <li><span>組織変更に伴う移動</span></li>
          </ul>
        </div>
        <div class="flex item__box">
          <div class="item__box--txt">
            <p>なかでも、③の<b>組織変更に伴う利用部門の更新は量も多く</b>、規模の大きい企業ほど頻繁に発生します。年に数回の棚卸時だけではなかなかメンテナンスしきれないので、日々の運用で対応する必要があります。</p>
            <p>Assetment Neoは組織変更を簡単に行える専用機能を搭載。利用部門を正確、簡単に管理できるようになります。</p>
          </div>
          <figure class="item__box--img">
            <a data-fancybox href="<?php echo assets_path() ?>img/ac/img-important02.webp" class="image">
              <img src="<?php echo assets_path() ?>img/ac/img-important02.webp" alt="利用部門を正確に把握し、減価償却費の部門計上を適正化" loading="lazy" decoding="async" width="490" height="327">
            </a>
            <figcaption class="item__box--caption">組織変更</figcaption>
          </figure>
        </div>
      </div>
    </div>
  </section> -->

  <section id="expansion" class="expansion">
    <div class="containers-s">
      <h2 class="ttl-secondary">固定資産の正確な棚卸と不正を抑止する機能が充実</h2>
      <div class="lead">Assetment Neo for 経理は、固定資産の棚卸におけるミスと不正を防止する機能が充実！<br>まだまだだくさんの機能があり、運用を強くサポートします。</div>
      <div class="expansion__ttl">正確性と効率性を高める<br class="sp-only">棚卸業務サポート機能</div>
      <ul class="flex item">
        <li class="item__box">
          <h3 class="item__box--ttl taC">スマホ棚卸</h3>
          <figure class="item__box--img"><img src="<?php echo assets_path() ?>img/ac/img-ex01.svg" alt="スマホ棚卸" loading="lazy" decoding="async" width="320" height="160"></figure>
          <div class="item__box--txt">バーコードリーダーだけでなく<br>スマホ（Android／iOS）にも対応</div>
        </li>
        <li class="item__box">
          <h3 class="item__box--ttl taC">図面管理</h3>
          <figure class="item__box--img"><img src="<?php echo assets_path() ?>img/ac/img-ex02.svg" alt="図面管理" loading="lazy" decoding="async" width="320" height="160"></figure>
          <div class="item__box--txt">フロア図に設置場所を記載し、棚卸時の所在確認に活用</div>
        </li>
        <li class="item__box">
          <h3 class="item__box--ttl taC">担当者割当の一括作成</h3>
          <figure class="item__box--img"><img src="<?php echo assets_path() ?>img/ac/img-ex03.svg" alt="担当者割当の一括作成" loading="lazy" decoding="async" width="320" height="160"></figure>
          <div class="item__box--txt">組織ごとの担当者の割り当てを一括作成</div>
        </li>
        <li class="item__box">
          <h3 class="item__box--ttl taC">棚卸進捗一覧</h3>
          <figure class="item__box--img"><img src="<?php echo assets_path() ?>img/ac/img-ex04.svg" alt="棚卸進捗一覧" loading="lazy" decoding="async" width="320" height="160"></figure>
          <div class="item__box--txt">組織ごとの棚卸の進捗状況を一覧で把握</div>
        </li>
        <li class="item__box">
          <h3 class="item__box--ttl taC">棚卸完了申請<small>（ワークフロー）</small></h3>
          <figure class="item__box--img"><img src="<?php echo assets_path() ?>img/ac/img-ex05.svg" alt="棚卸完了申請（ワークフロー）" loading="lazy" decoding="async" width="320" height="160"></figure>
          <div class="item__box--txt">棚卸完了報告をワークフローで回覧</div>
        </li>
        <li class="item__box">
          <h3 class="item__box--ttl taC">棚卸結果集計表</h3>
          <figure class="item__box--img"><img src="<?php echo assets_path() ?>img/ac/img-ex06.svg" alt="棚卸結果集計表" loading="lazy" decoding="async" width="320" height="160"></figure>
          <div class="item__box--txt">事業部や支店などの単位で棚卸結果を自動で集計</div>
        </li>
      </ul>
      <div class="expansion__ttl cB">棚卸業務以外のサポート機能も充実！</div>
      <ul class="flex item">
        <li class="item__box">
          <h3 class="item__box--ttl">ラベル印刷</h3>
          <figure class="item__box--img"><img src="<?php echo assets_path() ?>img/ac/img-ex07.svg" alt="ラベル印刷" loading="lazy" decoding="async" width="320" height="160"></figure>
          <div class="item__box--txt">自由なレイアウトでラベルを印刷！採番管理や履歴情報の管理も</div>
        </li>
        <li class="item__box">
          <h3 class="item__box--ttl">組織変更</h3>
          <figure class="item__box--img"><img src="<?php echo assets_path() ?>img/ac/img-ex08.svg" alt="組織変更" loading="lazy" decoding="async" width="320" height="160"></figure>
          <div class="item__box--txt">組織改編による利用部門の大幅変更は、一括変更機能でラクラク更新</div>
        </li>
        <li class="item__box">
          <h3 class="item__box--ttl">リース・レンタル</h3>
          <figure class="item__box--img"><img src="<?php echo assets_path() ?>img/ac/img-ex09.svg" alt="リース・レンタル" loading="lazy" decoding="async" width="320" height="160"></figure>
          <div class="item__box--txt">リース専用のシステムに負けない本格的なリース契約管理機能</div>
        </li>
      </ul>
      <div class="brand">
        <div class="brand__in">
          <h3 class="brand__ttl">Assetment Neo for 経理は、<br><b>固定資産棚卸の効率化と不正やミスを抑止する機能</b>をワンセットでご提供しています。</h3>
          <a href="<?php echo esc_url(home_url('/')); ?>ac/function/" class="more white">機能一覧をみる</a>
        </div>
      </div>
    </div>
  </section>

  <section id="tool" class="tool">
    <div class="containers-s">
      <div class="group">
        <h2 class="ttl-secondary">Assetment Neoと固定資産管理システムの違い</h2>
        <div class="lead">Assetment Neoは物品管理に特化したシステムで、減価償却計算はできないものの、<span>固定資産の移動管理や棚卸、廃棄管理などの物品そのものを管理する機能が豊富</span>です。<br>一方、固定資産管理システムは、<span>減価償却計算や固定資産税の申告書などの経理向け機能は豊富ですが、物品そのものの管理には向いていません。</span><br><br>そもそも役割が異なる製品なので、両システムを連携して使うことでお互いの強い部分を引き出し、より適正な管理が行えるようになります。</div>
        <figure class="group__img"><img src="<?php echo assets_path() ?>img/ac/img-tool01.svg" alt="Assetment Neoと固定資産管理システムの違い" loading="lazy" decoding="async" width="602" height="373"></figure>
      </div>
    </div>
  </section>

  <section class="alignment">
    <div class="containers-s">
      <h2 class="ttl-secondary">連携して使用することで、<br>正確な固定資産管理を実現することができます。</h2>
      <div class="lead">Assetment Neoは、既存の固定資産管理システムとの連携が可能です。<br>資産を新規購入したときのデータ登録や減価償却計算、固定資産税の申告などは固定資産管理システムで行い、そのデータをAssetment NeoにCSV形式で取り込むことで、バーコードを活用した棚卸や廃棄登録の業務などに活用することができます。<br><br>固定資産だけでなく備品なども一緒に管理する場合は、購入時の登録をAssetment Neoで行い、そのデータを固定資産管理システムにCSV連携する、といった使い方も可能です。</div>
      <div class="flex aiC item">
        <div class="item__box">
          <table>
            <tbody>
              <tr>
                <th colspan="2">連携実績のある製品</th>
              </tr>
              <tr>
                <td>SuperStream</td>
                <td>NX 固定資産管理</td>
              </tr>
              <tr>
                <td>OBIC</td>
                <td>固定資産管理システム</td>
              </tr>
              <tr>
                <td>OBC</td>
                <td>償却奉行</td>
              </tr>
              <tr>
                <td>プロシップ</td>
                <td>ProPlus</td>
              </tr>
              <tr>
                <td>SAPジャパン</td>
                <td>会計管理と決算処理</td>
              </tr>
            </tbody>
          </table>
          <div class="note">※上記以外の製品でもCSV出力ができれば連携可能</div>
        </div>
        <figure class="item__img"><img src="<?php echo assets_path() ?>img/ac/img-alignment01.svg" alt="セキュリティ対策を強化" loading="lazy" decoding="async" width="463" height="294"></figure>
      </div>
    </div>
  </section>

  <?php get_template_part( 'template-parts/inquiry', 'ac' ); ?>

</main>

<?php get_footer(); ?>