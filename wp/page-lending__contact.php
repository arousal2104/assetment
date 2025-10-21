<?php get_header('lp'); ?>

<main class="tiny">

  <section class="dns">
    <div class="containers flex">

      <!-- 資料紹介 -->
      <article class="sub-conts article">

        <h1 class="article__ttl">無料相談・お問い合わせ</h1>

        <h2 class="article__desc">当社サービスにご興味をもっていただき、ありがとうございます。<br>1営業日以内に、担当者よりご連絡を差し上げます。<br>サービス資料をご希望の方は、以下よりお申し込みください。</h2>

        <a href="<?php echo esc_url(home_url('/')); ?>lending/materials/" class="txt-link">サービス資料ダウンロードはこちら</a>

        <div class="article__toc">
          <h2 class="article__toc--ttl">以下のようなニーズや課題をお持ちの方はお気軽にご連絡ください！</h2>
          <div class="article__toc--list">
            <dl>
              <dt><h3>物品管理の方法について相談したい</h3></dt>
            </dl>
            <dl>
              <dt><h3>機能について詳しく知りたい</h3></dt>
            </dl>
            <dl>
              <dt><h3>実際の画面を見てみたい</h3></dt>
            </dl>
            <dl>
              <dt><h3>見積もりがほしい</h3></dt>
            </dl>
          </div>
        </div>

        <div class="article__tel"><b>お電話でのお問い合わせ</b>はこちら<br><a href="tel:0344557504">03-4455-7504<span>（10:00～18:00）</span></a></div>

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
              <tbody><tr>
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
                  <span class="item">部署名</span>
                  <span class="required"></span>
                </th>
                <td><input type="text" placeholder=""></td>
              </tr>
              <tr>
                <th class="flex aiC">
                  <span class="item">住所</span>
                  <span class="required"></span>
                </th>
                <td><textarea placeholder=""></textarea></td>
              </tr>
              <tr>
                <th class="flex aiC">
                  <span class="item">電話番号</span>
                  <span class="required"></span>
                </th>
                <td><input type="tel" placeholder="例：03-4455-7504"></td>
              </tr>
              <tr>
                <th class="flex aiC">
                  <span class="item">メールアドレス</span>
                  <span class="required"></span>
                </th>
                <td><input type="email" placeholder=""><br><small>※フリーメールアドレスはご遠慮ください</small></td>
              </tr>
              <tr>
                <th class="flex aiC">
                  <span class="item">お問い合わせ内容</span>
                  <span class="required"></span>
                </th>
                <td><textarea placeholder=""></textarea><br><small>※管理対象物、資産数、現状の課題など、わかる範囲でご記入ください</small></td>
              </tr>
              <tr>
                <th class="flex aiC">
                  <span class="item">当サービスをどこで知りましたか？（任意）</span>
                </th>
                <td class="fzm">
                  <label for="" class="flex fS aiC gap5"><input type="checkbox">WEB検索（Google、Yahoo!など）</label>
                  <label for="" class="flex fS aiC gap5"><input type="checkbox">展示会・セミナー</label>
                  <label for="" class="flex fS aiC gap5"><input type="checkbox">他サイト</label>
                  <div class="flex fS aiC gap5">
                    （　
                    <label for="" class="flex fS aiC gap5"><input type="checkbox">ITトレンド</label>
                    <label for="" class="flex fS aiC gap5"><input type="checkbox">イプロス</label>
                    <label for="" class="flex fS aiC gap5"><input type="checkbox">ボクシル</label>
                    　）
                  </div>
                  <label for="" class="flex fS aiC gap5"><input type="checkbox">販売店・パートナーからの紹介</label>
                  <label class="flex fS aiC gap5">その他<input type="text" class="w60"></label>
                </td>
              </tr>
              </tbody>
            </table>
          </div>
          <div class="form__box">
            <div class="form__box--txt">入力された個人情報に関する保護方針については、以下の内容をご確認ください。</div>
            <dl class="form__box--pp">
              <dt>●個人情報の取扱いについて</dt>
              <dd>1.個人情報の利用目的<br>お問い合わせ等で頂戴したお客様の情報は、次の利用目的の範囲で取り扱うものとします。</dd>
              <dd>
                <p>1.お客様からの資料請求、お問い合わせ、製品購入申し込み等に対する当社からの返信・送付</p>
                <p>2.サービスと製品開発のための統計用データとしての利用</p>
                <p>3.製品情報（新製品やバージョンアップ等）、キャンペーン情報、セミナー情報等のダイレクトメール（電子メールを含む）による案内・個人情報を同意なく上記以外の目的で利用しません。</p>
                <p>4.個人情報の委託・提供<p>
                <p>当社は、前記2の利用目的達成のために必要な範囲内で、<br>当社が信頼に足ると判断した協力会社（情報処理の業務委託先等）に委託することが必要な場合を除き、本人の同意なく個人情報を第三者に委託しません。また、個人情報を第三者に提供しません。</p>
              </dd>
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
          <button type="submit">確認する</button>
        </form>
        <!-- カイロスタグ挿入 end -->

      </aside>
      
    </div>
  </section>

</main>

<?php get_footer('lp'); ?>