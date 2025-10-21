<?php if (!empty($_SESSION['site_view'])) : ?>
  <?php get_header($_SESSION['site_view']); ?>
<?php else : ?>
  <?php get_header(); ?>
<?php endif; ?>

<main class="faq">

  <section class="hero-lower core">
    <div class="containers">
      <div class="breadcrumb">
        <ul class="flex fS">
          <li><a href="<?php echo esc_url(home_url('/')); ?>">TOP</a></li>
          <li>よくある質問</li>
        </ul>
      </div>
      <h1 class="ttl-primary-lower">よくあるご質問</h1>
      <div class="hero-lower__lead">Assetment Neoについて、カテゴリごとによくいただくご質問をまとめました。</div>
    </div>
  </section>

  <section class="faq-anc">
    <div class="containers">
      <ul class="flex inherit gap30">
        <li><a href="#demo">デモや販売について</a></li>
        <li><a href="#environ">利用環境について</a></li>
        <li><a href="#it">IT統制への対応について</a></li>
        <li><a href="#func">機能について</a></li>
        <li><a href="#barcode">バーコードについて</a></li>
        <li><a href="#device">スマートフォンについて</a></li>
      </ul>
    </div>
  </section>

  <section class="faq__box">
    <div class="containers">

      <div id="demo" class="area">
        <h2 class="area__ttl">デモや販売について</h2>
        <dl>
          <dt class="question">
            <h3 class="question__ttl">導入前の試用は可能ですか？</h3>
          </dt>
          <dd class="answer">デモ環境にて操作感をお試しいただけます。詳しくはお問い合わせください。</dd>
        </dl>
        <dl>
          <dt class="question">
            <h3 class="question__ttl">詳細を聞きたいのですが、来社いただくことは可能ですか？</h3>
          </dt>
          <dd class="answer">関東圏であればご説明に伺いますので、お気軽にお問い合わせください。また関東以外においても、導入時期や予算などが明確な場合には訪問が可能です。お問い合わせの際にご連絡ください。</dd>
        </dl>
        <dl>
          <dt class="question">
            <h3 class="question__ttl">海外での利用や販売には対応していますか？</h3>
          </dt>
          <dd class="answer">Assetment Neoは日本国内での販売・ご利用を前提として開発しておりますが、お客様責任において海外でご利用される場合、インターネット環境にてお使いいただくことが可能です。</dd>
        </dl>
        <dl>
          <dt class="question">
            <h3 class="question__ttl">オンプレミスでの導入（パッケージ販売）は可能ですか？</h3>
          </dt>
          <dd class="answer">オンプレミスでのご提供は行っておりません。Assetment Neoは機能改善やセキュリティ強化を定期的に行い、お客様に常に最新のバージョンをご利用いただくため、クラウドでのご提供とさせていただいております。<br>ただし金融系の企業様など、インターネットが使えない環境で利用したい場合は、提供方法に関してご相談を承ります。</dd>
        </dl>
        <dl>
          <dt class="question">
            <h3 class="question__ttl">代理店を通すことはできますか？</h3>
          </dt>
          <dd class="answer">可能です。お客様ご指定の代理店様がある場合はご連絡ください。当社製品の取り扱い実績のある代理店様をご紹介することも可能です。</dd>
        </dl>
        <dl>
          <dt class="question">
            <h3 class="question__ttl">申し込み後、システムを利用できるまでにどのくらい期間がかかりますか？</h3>
          </dt>
          <dd class="answer">Assetment Neoのシステム環境は、お申し込みをいただいてから1週間以内にご利用が可能になります。<br>また導入時のサポートを別途受ける場合は、お申し込みから2ヶ月後が運用開始の目安です。</dd>
        </dl>
      </div>

      <div id="environ" class="area">
        <h2 class="area__ttl">利用環境について</h2>
        <dl>
          <dt class="question">
            <h3 class="question__ttl">Assetment Neoを利用するために必要なものは何ですか？</h3>
          </dt>
          <dd class="answer">インターネットに接続できるブラウザがあればご利用いただけます。推奨ブラウザはChrome、Edgeです。</dd>
        </dl>
        <dl>
          <dt class="question">
            <h3 class="question__ttl">Macで利用することはできますか？</h3>
          </dt>
          <dd class="answer">MacのChromeで利用することが可能です。</dd>
        </dl>
        <dl>
          <dt class="question">
            <h3 class="question__ttl">PCの解像度に制限はありますか？</h3>
          </dt>
          <dd class="answer">制限はありませんが、1024×768以上の解像度があれば問題ありません。画面の一覧は項目を自由に増やすことができるので、解像度が高いPCであれば横にスクロールする必要がなく、いろいろな項目を表示することができます。</dd>
        </dl>
        <dl>
          <dt class="question">
            <h3 class="question__ttl">他の既存システムとの連携はできますか？</h3>
          </dt>
          <dd class="answer">マスタのインポート機能やCSV出力機能がありますので、他のシステムと連携してお使いいただくことができます。<br>IT資産管理システムや固定資産管理システム、人事管理システムとの連携、Active Directory連携、独自の社内システムとのカスタマイズ連携など、様々な連携実績があります。</dd>
        </dl>
        <dl>
          <dt class="question">
            <h3 class="question__ttl">インターネットが使えない環境で利用することはできますか？</h3>
          </dt>
          <dd class="answer">Assetment Neoはクラウド型システムですので、インターネットに接続できない環境で利用することはできません。金融系の企業様など、インターネットが使えない環境で利用したい場合は、提供方法に関してご相談を承ります。</dd>
        </dl>
        <dl>
          <dt class="question">
            <h3 class="question__ttl">SAML認証に対応していますか？</h3>
          </dt>
          <dd class="answer">お客様にて別途SAML認証サービスをご利用いただいている場合は、認証サービスと連携をすることで対応が可能です。<br>さらにSAML認証サービスは通常シングルサインオン（SSO）にも対応しているため、Assetment NeoでもSSOのご利用が可能となります。</dd>
        </dl>
      </div>

      <div id="it" class="area">
        <h2 class="area__ttl">IT統制への対応について</h2>
        <dl>
          <dt class="question">
            <h3 class="question__ttl">データの変更履歴などは保持していますか？</h3>
          </dt>
          <dd class="answer">Assetment Neoはデータの操作ログ・更新ログを1年間保持しています。ログはCSV出力することができます。</dd>
        </dl>
        <dl>
          <dt class="question">
            <h3 class="question__ttl">ユーザーごとの権限設定はどのようになっていますか？</h3>
          </dt>
          <dd class="answer">データの参照権限や更新権限を項目別に定義したり、所属部門配下のみ更新権限を与えるなどの設定を行うことができます。機能（プログラム）毎に利用可否を設定し、機能が使える人・使えない人に分けて管理することが可能です。<br>ユーザーの権限設定はロール（役割別にグループ化したもの）で行います。管理者用ロールや部門担当者用ロール、参照のみのユーザーロールなどを作成し、各ロールの権限設定を行い、そのロールに属する人を設定します。</dd>
        </dl>
        <dl>
          <dt class="question">
            <h3 class="question__ttl">ワンタイムパスワードに対応していますか？</h3>
          </dt>
          <dd class="answer">対応しています。二段階認証の設定を行うと、ログイン時にワンタイムパスワードがメールで通知されます。二段階認証は権限（ロール設定）毎に設定することが可能です。</dd>
        </dl>
        <dl>
          <dt class="question">
            <h3 class="question__ttl">パスワードに制限をかける機能はありますか？</h3>
          </dt>
          <dd class="answer">パスワードの文字数や有効期間、英字／数字／記号を含めるかなどを設定することができます。そのほかにも連続で入力ミスをした際にロックをかける機能や、パスワードの有効期限前に通知する機能などがあります。</dd>
        </dl>
        <dl>
          <dt class="question">
            <h3 class="question__ttl">1アカウントを複数人で同時に使用することはできますか？</h3>
          </dt>
          <dd class="answer">システムでの制限はかけていませんが、Assetment Neoは利用ユーザー数無制限ですので、誰が更新をしたかなどのセキュリティ面を考慮し、それぞれのアカウントをご用意することをおすすめします。</dd>
        </dl>
        <dl>
          <dt class="question">
            <h3 class="question__ttl">セキュリティチェックシートへの記入をお願いできますか？</h3>
          </dt>
          <dd class="answer">
            お客様指定のセキュリティチェックシートへの記入は行っておりませんが、当社にて作成したセキュリティチェックシートのご提供が可能ですので、そちらを参考にお客様ご自身でご記入をお願いいたします。
            <ul>
              <li><a href="https://www.meti.go.jp/policy/netsecurity/secdoc/contents/seccontents_000078.html" target="_blank">SaaS向けSLAガイドライン（経済産業省）</a></li>
              <li><a href="https://www.soumu.go.jp/menu_news/s-news/01ryutsu06_02000306.html" target="_blank">クラウドサービスの安全・信頼性に係る情報開示指針（総務省）</a></li>
              <li><a href="https://www.ipa.go.jp/security/vuln/websecurity/about.html" target="_blank">安全なウェブサイトの作り方（IPA）</a></li>
            </ul>
            なお、当社のセキュリティチェックシートは以下に準拠しています。<br>当社のシートで不足がある場合、お答えできる内容であれば別途その内容に関してのみ回答させていただきます。
          </dd>
        </dl>
      </div>

      <div id="func" class="area">
        <h2 class="area__ttl">機能について</h2>
        <dl>
          <dt class="question">
            <h3 class="question__ttl">部門表示が下層の課や係単位だと分かりにくいです。上位部門から表示できますか？</h3>
          </dt>
          <dd class="answer">表示させる部門の階層を指定することができます。たとえば「営業の第四グループ」だけではわからず、「東京支社.営業統括.営業第二課.第四G」のように組織階層も含めて表示しなければ識別できない場合、どの階層レベルを表示させるか指定できます。Assetment Neoは大規模企業においても使えることを前提としたシステムです。</dd>
        </dl>
        <dl>
          <dt class="question">
            <h3 class="question__ttl">費用管理を行いたいのですが、会計締めした後で金額が変わることに困っています。<br>Assetment Neoでは対応できますか？</h3>
          </dt>
          <dd class="answer">マスタで費用の処理年月情報を保持しているので、処理年月より前のデータは変更不可にするなどの制御をかけることができます。</dd>
        </dl>
        <dl>
          <dt class="question">
            <h3 class="question__ttl">各資産の写真の管理が大変です。Assetment Neoではどのように管理しますか？</h3>
          </dt>
          <dd class="answer">デジカメで撮った写真を管理するには、ファイル名のリネームや所定のファイルサーバーへの保管、画像サイズの縮小など、いくつもの操作が必要になりますが、Assetment Neoはスマートフォンの専用アプリを使用するのでこれらの作業は不要です。棚卸時に該当資産を撮影すると、自動的に640x640px以下に縮小された写真がDBに格納されます。</dd>
        </dl>
        <dl>
          <dt class="question">
            <h3 class="question__ttl">資産情報にPDFやExcelなどのファイルを添付することはできますか？</h3>
          </dt>
          <dd class="answer">可能です。添付ファイルの形式に制限はありませんので、いろいろなファイルを添付することができます（1ファイルの最大サイズは10MBです）。</dd>
        </dl>
        <dl>
          <dt class="question">
            <h3 class="question__ttl">部門コードの桁数は何桁ですか？</h3>
          </dt>
          <dd class="answer">各コードは30桁（自動採番の場合は20桁）まで対応しています。英数字にも対応しており、英字は大文字だけの管理とすることも可能です。</dd>
        </dl>
        <dl>
          <dt class="question">
            <h3 class="question__ttl">従業員マスタのデータを社内人事システムからインポートしたいのですが、出力ファイルを変更することができません。連携は可能ですか？</h3>
          </dt>
          <dd class="answer">可能です。Assetment Neoのインポート機能は、資産マスタも契約マスタも従業員マスタも、汎用的な取り込みが可能です。人事システムからのCSV出力が人員コード、人員名称、入社年月日、役職、所属部門であった場合、インポートの設定で1カラム目を従業員コード、2カラム目を従業員名称、5カラム目を所属部門に割り当て、必要な情報だけを取り込むことができます。</dd>
        </dl>
        <dl>
          <dt class="question">
            <h3 class="question__ttl">資産番号の自動採番は可能ですか？</h3>
          </dt>
          <dd class="answer">可能です。桁数の指定や接頭語の付加なども行えます。</dd>
        </dl>
      </div>

      <div id="barcode" class="area">
        <h2 class="area__ttl">バーコードについて</h2>
        <dl>
          <dt class="question">
            <h3 class="question__ttl">既存のバーコードリーダーを使うことはできますか？</h3>
          </dt>
          <dd class="answer">可能です。Assetment Neoではバーコードリーダーを特定していないので、どの製品でもご利用可能です。スキャンしたデータは、CSVでの取り込みやテキストボックスへの貼り付けなどに対応しています。</dd>
        </dl>
        <dl>
          <dt class="question">
            <h3 class="question__ttl">バーコードラベルの利用可能コードは何ですか？</h3>
          </dt>
          <dd class="answer">Assetment Neoのスマホアプリに対応しているコードの規格は下記の通りです。<br>・一次元バーコード<br>　CODE39、CODE128、JAN/EAN（13桁）、JAN/EAN（8桁）、UPC-A、UPC-E<br>・二次元バーコード<br>　QR Code<br>スマホアプリではなく市販のバーコードリーダーを使用する場合、そのバーコードリーダーが対応している規格であればすべてご利用可能です。</dd>
        </dl>
        <dl>
          <dt class="question">
            <h3 class="question__ttl">QRコードは利用可能ですか？</h3>
          </dt>
          <dd class="answer">可能です。二次元対応のバーコードリーダー、Assetment Neoの資産情報アプリ、棚卸管理アプリ、移動管理アプリでご利用いただけます。</dd>
        </dl>
        <dl>
          <dt class="question">
            <h3 class="question__ttl">ラベルのレイアウトを変更することはできますか？</h3>
          </dt>
          <dd class="answer">お客様の希望のサイズ・レイアウト・表示内容にすることができます。ラベルプリンターはブラザー工業のPT-P950NWの利用を推奨しており、オプションのラベル印刷機能はこの製品と自動連携します。ラベルのレイアウトに関しては、当ラベルプリンターに付属する「P-touch Editor」にて自由にレイアウトを作ることができます。<br>PT-P950NWはラミネート加工されたラベルを印刷できるため、摩耗によるバーコードの擦り減りがありません。安価で、かつテープの縦幅も3.5mm～36mmまでとバリエーション豊富ですので、Assetment Neo推奨プリンターとしています。</dd>
        </dl>
        <dl>
          <dt class="question">
            <h3 class="question__ttl">RFIDには対応していますか？</h3>
          </dt>
          <dd class="answer">対応しています。市販のRFIDリーダーから出力したCSVデータを取り込んだり、棚卸管理アプリ対応のリーダーから取り込むことができます。当社推奨のリーダーは、デンソーウェーブ社のSP1とキーエンス社のDXシリーズです。</dd>
        </dl>
      </div>

      <div id="device" class="area">
        <h2 class="area__ttl">スマートフォンについて</h2>
        <dl>
          <dt class="question">
            <h3 class="question__ttl">スマートフォンのセキュリティ対策はどのようになっていますか？</h3>
          </dt>
          <dd class="answer">Assetment Neoの専用アプリは、ID／パスワードでログインする仕様となっています。スマートフォンを紛失した際などは、管理者が管理画面上でパスワードを変更することで、接続不可にすることができます。<br>スマートフォンの内部的なデータは解読できないよう暗号化し、企業でご利用いただくことを前提としたセキュリティ対策を行っています。<br>またiOSの場合は、デフォルト機能の「アクセスガイド」を使うことで、その他のアプリや機能の利用を制限できます。これにより業務専用の端末として使うことができるほか、データ漏えいの防止にも繋がります。</dd>
        </dl>
        <dl>
          <dt class="question">
            <h3 class="question__ttl">Androidの詳細な対応バージョンや対応機種は公開されていますか？</h3>
          </dt>
          <dd class="answer">Androidの対応バージョンは10以降となりますが、カメラの制御などがAndroidに準じず、独自仕様となっている機種は動作しない場合があります。<br>Androidに関しては、機種固有の動きをするものが稀にあり、全機種での動作確認は行っていません。しかし、数百店舗を展開する携帯販売会社様でスマートフォンを使った棚卸の実績もあり、多種多様な機種でご利用いただいています。</dd>
        </dl>
        <dl>
          <dt class="question">
            <h3 class="question__ttl">スマートフォン用アプリは標準機能ですか？</h3>
          </dt>
          <dd class="answer">資産情報アプリのみ標準機能に含まれます。棚卸オプション・貸出管理オプション・移動管理オプションでは、業務に対応した専用アプリをそれぞれご用意しています。</dd>
        </dl>
      </div>
    </div>
  </section>

  <h2 class="ttl-secondary pt100">社内資産管理システムの導入を<br class="sp-only">ご検討中の方へ</h2>
  <?php get_template_part('template-parts/inquiry'); ?>

</main>

<?php get_footer(); ?>