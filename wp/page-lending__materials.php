<?php get_header('lp'); ?>
  
<main class="tiny">

  <section class="dns">
    <div class="containers flex">

      <!-- 資料紹介 -->
      <article class="sub-conts article">

        <h1 class="article__ttl">サービス資料ダウンロード</h1>

        <h2 class="article__sub">「Assetment Neo for 貸出」とアセットメントのことが分かる資料をセットでお送りします。</h2>

        <div class="flex inherit article__img">
          <figure><img src="<?php echo assets_path() ?>img/dns/common/img-catalog01.webp" alt="" loading="lazy" decoding="async" width="243" height="123"></figure>
          <figure><img src="<?php echo assets_path() ?>img/dns/common/img-catalog02.webp" alt="" loading="lazy" decoding="async" width="243" height="123"></figure>
        </div>

        <ul class="article__list">
          <li>「Assetment Neo for 貸出」サービス紹介資料</li>
          <li>アセットメントの会社概要資料</li>
        </ul>

        <a href="<?php echo esc_url(home_url('/')); ?>lending/contact/" class="txt-link">無料相談・お問い合わせはこちら</a>

        <div class="flex inherit pmark">
          <figure class="pmark__img"><img src="<?php echo assets_path() ?>img/common/privacymark.png" alt="Pマーク"></figure>
          <div class="pmark__box">
            <div class="pmark__box--txt">本フォームから送信できない場合は、下記のメールアドレスにお問い合わせください。</div>
            <address>Email／contactus@assetmentneo.info</address>
          </div>
        </div>

      </article>

      <!-- サイドメニュー -->
      <aside class="side-form">

        <!-- カイロスタグ挿入 -->
        <form action="" class="form">
          <div class="form__table">
            <table>
              <colgroup>
                <col>
                <col>
              </colgroup>
              <tbody>
                <tr>
                  <th class="flex aiC">
                    <span class="item">お名前</span>
                    <span class="required"></span>
                  </th>
                  <td><input type="text" placeholder="例：山田　太郎"></td>
                </tr>
                <tr>
                  <th class="flex aiC">
                    <span class="item">会社名</span>
                    <span class="required"></span>
                  </th>
                  <td><input type="text" placeholder="例：株式会社アセットメント"></td>
                </tr>
                <tr>
                  <th class="flex aiC">
                    <span class="item">メールアドレス</span>
                    <span class="required"></span>
                  </th>
                  <td><input type="email" placeholder=""><br><small>※フリーメールアドレスはご遠慮ください</small></td>
                </tr>
              </tbody>
            </table>
          </div>
          <div class="form__box">
            <div class="form__box--txt">入力された個人情報に関する保護方針については、以下の内容をご確認ください。</div>
            <dl class="form__box--pp">
              <dt>●個人情報の取扱いについて</dt>
              <dd>1.個人情報の利用目的<br>お問い合わせ等で頂戴したお客様の情報は、次の利用目的の範囲で取り扱うものとします。</dd>
              <dd>1.お客様からの資料請求、お問い合わせ、製品購入申し込み等に対する当社からの返信・送付<br>2.サービスと製品開発のための統計用データとしての利用<br>3.製品情報（新製品やバージョンアップ等）、キャンペーン情報、セミナー情報等のダイレクトメール（電子メールを含む）による案内・個人情報を同意なく上記以外の目的で利用しません。<br>4.個人情報の委託・提供<br>当社は、前記2の利用目的達成のために必要な範囲内で、<br>当社が信頼に足ると判断した協力会社（情報処理の業務委託先等）に委託することが必要な場合を除き、本人の同意なく個人情報を第三者に委託しません。また、個人情報を第三者に提供しません。</dd>
              <dd>3.個人情報の提供の任意性<br>個人情報の提供は任意です。ご提供いただけない場合は、ご本人様に対して、その個人情報の利用目的に係る業務をご提供できません。</dd>
              <dd>4.照会・訂正・追加・削除・利用または提供の拒否等<br>個人情報について照会（個人情報の開示、利用目的の通知等）・訂正・追加・削除・利用<br>または提供の拒否等を希望される場合はご連絡ください。</dd>
              <dd>5.個人情報保護管理者の職名<br>個人情報保護管理者<br>経営企画部 情報システムグループ マネージャー</dd>
              <dt>●個人情報の取り扱いに関するお問い合わせ</dt>
              <dd>1.個人情報の利用目的<br>当社の個人情報の取り扱いに関するお問い合わせにつきましては、下記までお願いいたします。</dd>
              <dd>【個人情報保護方針についてのお問い合わせ】</dd>
              <dd>株式会社アセットメント　個人情報相談受付窓口</dd>
              <dd>〒170-6054 東京都豊島区東池袋3-1-1 サンシャイン60 54F<br>　TEL: 03-4455-7504</dd>
            </dl>
            <div class="form__box--txt">また、当社としての個人情報に関する取り扱いについては<a href="#" target="_blank">プライバシーポリシー</a>をご参照ください。</div>
            <div class="flex fS aiC gap5 form__box--txt">
              <span class="required__txt">必須</span>
              <input type="checkbox">
              個人情報に関する保護方針や取り扱いについて同意する。
            </div>
          </div>
          <button type="submit">資料をダウンロードする</button>
        </form>
        <!-- カイロスタグ挿入 end -->

      </aside>
      
    </div>
  </section>

</main>

<?php get_footer('lp'); ?>