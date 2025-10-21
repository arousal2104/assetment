<?php get_header("ac"); ?>

<main class="ac_rfid">

  <section class="hero-col2">
    <div class="containers flex aiC sp-reverse">
      <div class="breadcrumb">
        <ul class="flex fS">
          <li><a href="<?php echo esc_url(home_url('/')); ?>">TOP</a></li>
          <li><a href="<?php echo esc_url(home_url('/')); ?>ac/">Assetment Neo for 経理</a></li>
          <li>ラベル管理で正確かつ効率的な棚卸</li>
        </ul>
      </div>
      <div class="hero-col2__box">
        <div class="hero-col2__box--sub">「正確性と効率性を高めたい」という<br class="sp-only">経理担当者様へ</div>
        <h1 class="ttl-primary-lower">バーコードやQRコード、<br class="sp-only">RFIDで<br>正確かつ効率的な棚卸を実現</h1>
        <div class="hero-col2__box--lead">Excelから脱却し、ミスの削減と工数短縮を実現</div>
        <figure class="hero-col2__img core sp-only"><img src="<?php echo assets_path() ?>img/rfid/img-hero.svg" alt="ラベル管理で正確かつ効率的な棚卸" loading="lazy" decoding="async" width="441" height="270"></figure>
        <div class="flex fS hero-col2__box--btn">
          <a href="<?php echo esc_url(home_url('/')); ?>ac/materials/" class="more">資料ダウンロード</a>
          <a href="<?php echo esc_url(home_url('/')); ?>ac/contact/" class="more red">まずは相談する</a>
        </div>
      </div>
      <figure class="hero-col2__img core pc-only"><img src="<?php echo assets_path() ?>img/rfid/img-hero.svg" alt="ラベル管理で正確かつ効率的な棚卸" loading="lazy" decoding="async" width="441" height="270"></figure>
    </div>
  </section>

  <section class="break">
    <div class="containers-s">
      <h2 class="ttl-secondary">現場部門で行っているその棚卸、<br class="sp-only">正確ですか？</h2>
      <div class="issue">
        <ul class="issue__balloon">
          <li class="issue__txt issue__txt--01"><span>現場部門が実査をちゃんと行わず、<br>すべて「資産あり」と報告してくる</span></li>
          <li class="issue__txt issue__txt--02"><span>実査時に、誤って異なる資産にチェックしている</span></li>
          <li class="issue__txt issue__txt--03"><span>各部門からの報告を転記し、<br>取りまとめるのが大変</span></li>
        </ul>
        <figure class="issue__img"><img src="<?php echo assets_path() ?>img/is/img-break01-ac.svg" alt="現場部門で行っているその棚卸、正確ですか？" loading="lazy" decoding="async" width="360" height="230"></figure>
      </div>
      <h3 class="break__ttl">これらの問題は、Excelや目視による棚卸を続けている限り解決することはありません。<br><span>正確かつ効率的な棚卸の仕組み作りが必要です。</span></h3>
    </div>
  </section>

  <section class="summary">
    <div class="containers-s">
      <h2 class="ttl-secondary">ラベルスキャンによる物品管理で、「正確で効率的な棚卸」を実現！</h2>
      <div class="lead">Excel台帳や目視による棚卸から、バーコードやQRコード、RFIDを活用したラベル管理に変わることで、現場の棚卸の正確性を担保でき、管理にかかる時間を大幅に削減することができます。</div>
      <!-- <div class="accident"><a href="<?php echo esc_url(home_url('/')); ?>ac/workflow/" class="txt-link">現場と経理の責任分界点を明確にすることも重要</a></div> -->
      <div class="area">
        <h3 class="flex jcC aiC area__ttl">
          <span>正確性を担保</span>
          <b>ラベルを読み取るだけなので、ミスが発生しない！</b>
        </h3>
        <div class="area__box">
          <div class="flex aiC gap40 item">
            <div class="item__box">
              <p>Excelでの棚卸の場合、リストのデータと違う資産を「見つけた」と勘違いしてしまったり、チェックする行を間違えるなどのヒューマンエラー（ケアレスミス）が出てしまいます。<br>それに対し、<b>ラベルの読み取りは間違いがなく、正確に棚卸を行うことができます。</b><br>また、<b>ハードウェアを使ってスキャンを行うことで虚偽の申告を防ぎ、「本当にあった」ことを裏付けることができます。</b></p>
            </div>
            <figure class="item__img"><img src="<?php echo assets_path() ?>img/rfid/img-summary01.svg" alt="" loading="lazy" decoding="async" width="393" height="262"></figure>
          </div>
          <div class="note">※バーコードやQRコードは自作することも可能なため、完全な正確性を求めるのであれば、偽装の困難なRFIDがおすすめです</div>
        </div>
      </div>
      <div class="area">
        <h3 class="flex jcC aiC area__ttl v2">
          <span>管理工数削減</span>
          <b>さらに実査の作業が楽になり、効率化にもつながります！</b>
        </h3>
        <div class="area__box v2">
          <div class="flex aiC gap40 item">
            <figure class="item__img"><img src="<?php echo assets_path() ?>img/rfid/img-summary02.webp" alt="" loading="lazy" decoding="async" width="393" height="262"></figure>
            <div class="item__box">
              <p>経理部門は、決められた期間内で複数部門の棚卸リストを作成し実査の進捗状況を把握する必要があります。<br>さらに実査が終わった現場からの報告を取りまとめ、固定資産管理システムに転記する作業はとても作業負荷の大きい業務です。</p>
              <p>しかしこうした作業は<b>システム化することで大幅に改善され、経理部門の負担が大きく削減</b>されます。<br>それにより頻繁な組織変更や拠点の増減にも対応できます。</p>
            </div>
          </div>
        </div>
      </div>
      <div class="site">
        <div class="site__in">
          <h3 class="site__ttl"><b>Assetment Neoでは、「棚卸完了申請」や「棚卸結果集計表」といった他社にはない機能をご用意しています。</b><br>必要な情報がすぐに確認・出力できるので、棚卸業務の効率化を実現し、多様な資産の適切な管理が可能になります。</h3>
          <a href="<?php echo esc_url(home_url('/')); ?>ac/function/" class="more white">機能一覧を見る</a>
        </div>
      </div>
      <div class="brand">
        <div class="brand__in">
          <h3 class="brand__ttl">Assetment Neo for 経理で<br>正確で効率的な棚卸を始めませんか？</h3>
          <div class="brand__txt">固定資産の棚卸におけるミスや不正の原因は、物品管理が徹底できていないことにあります。<br>Assetment Neo for 経理は、<b>正確かつ効率的な固定資産の棚卸を実現する社内資産管理システムです。</b></div>
          <a href="<?php echo esc_url(home_url('/')); ?>ac/" class="more red">Assetment Neo for 経理の詳細はこちら</a>
        </div>
      </div>
    </div>
  </section>

  <section class="each-column">
    <div class="containers-s">
      <h2 class="ttl-secondary">固定資産の棚卸ノウハウコラム</h2>
      <div class="lead">正確な固定資産の棚卸を実現するためのノウハウを配信中です。</div>
      <?php get_template_part( 'template-parts/each', 'column' ); ?>
    </div>
  </section>

  <?php get_template_part( 'template-parts/inquiry', 'ac' ); ?>

</main>

<?php get_footer(); ?>