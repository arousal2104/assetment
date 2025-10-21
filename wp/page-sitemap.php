<?php if (!empty($_SESSION['site_view'])) : ?>
  <?php get_header($_SESSION['site_view']); ?>
<?php else : ?>
  <?php get_header(); ?>
<?php endif; ?>

<main class="sitemap">

  <section class="sitemap__box">
    <div class="containers">
      <div class="breadcrumb">
        <ul class="flex fS">
          <li><a href="<?php echo esc_url(home_url('/')); ?>">TOP</a></li>
          <li>サイトマップ</li>
        </ul>
      </div>
      <h1 class="ttl-primary-lower">サイトマップ</h1>

      <div class="group">
        <h2 class="group__ttl">サービス情報</h2>
        <nav class="flex group__nav">
          <div class="group__nav--list">
            <nav>
              <h3><a href="<?php echo esc_url(home_url('/')); ?>">トップページ</a></h3>
            </nav>
            <nav>
              <h3>Aseetment Neo for 情シス</h3>
              <ul>
                <li><a href="<?php echo esc_url(home_url('/')); ?>is/">トップページ</a></li>
                <li><a href="<?php echo esc_url(home_url('/')); ?>is/security/">特長① :　使われていないパソコンだけを棚卸</a></li>
                <li><a href="<?php echo esc_url(home_url('/')); ?>is/inventory/">特長② :　ラベル管理でIT機器を棚卸</a></li>
                <li><a href="<?php echo esc_url(home_url('/')); ?>is/function/">機能一覧</a></li>
                <li><a href="<?php echo esc_url(home_url('/')); ?>is/price/">価格</a></li>
                <li><a href="<?php echo esc_url(home_url('/')); ?>is/reason/">情シス担当者様に選ばれる理由</a></li>
                <li><a href="<?php echo esc_url(home_url('/')); ?>is/service_material/">サービス資料ダウンロード</a></li>
                <li><a href="<?php echo esc_url(home_url('/')); ?>is/contact/">無料相談・お問い合わせ</a></li>
              </ul>
            </nav>
            <nav>
              <h3>Aseetment Neo for 経理</h3>
              <ul>
                <li><a href="<?php echo esc_url(home_url('/')); ?>ac/">トップページ</a></li>
                <li><a href="<?php echo esc_url(home_url('/')); ?>ac/rfid/">特長① :　正確かつ効率的な棚卸を実現</a></li>
                <li><a href="<?php echo esc_url(home_url('/')); ?>ac/workflow/">特長② :　ワークフローで「責任所在」を明確化</a></li>
                <li><a href="<?php echo esc_url(home_url('/')); ?>ac/discard/">特長③ :　「不正抑止」と「部門計上の適正化」を実現する物品管理</a></li>
                <li><a href="<?php echo esc_url(home_url('/')); ?>ac/function/">機能一覧</a></li>
                <li><a href="<?php echo esc_url(home_url('/')); ?>ac/price/">価格</a></li>
                <li><a href="<?php echo esc_url(home_url('/')); ?>ac/reason/">経理担当者様に選ばれる理由</a></li>
                <li><a href="<?php echo esc_url(home_url('/')); ?>ac/service_material/">サービス資料ダウンロード</a></li>
                <li><a href="<?php echo esc_url(home_url('/')); ?>ac/contact/">無料相談・お問い合わせ</a></li>
              </ul>
            </nav>
            <nav>
              <h3>Aseetment Neo for 貸出</h3>
              <ul>
                <li><a href="<?php echo esc_url(home_url('/')); ?>lending/">トップページ</a></li>
                <li><a href="<?php echo esc_url(home_url('/')); ?>lending/assist/">特長① :　貸出業務の管理者を強力にサポート</a></li>
                <li><a href="<?php echo esc_url(home_url('/')); ?>lending/optimize/">特長② :　ラベル管理で貸出・返却業務を効率化</a></li>
                <li><a href="<?php echo esc_url(home_url('/')); ?>lending/function/">機能一覧</a></li>
                <li><a href="<?php echo esc_url(home_url('/')); ?>lending/price/">価格</a></li>
                <li><a href="<?php echo esc_url(home_url('/')); ?>lending/reason/">経理担当者様に選ばれる理由</a></li>
                <li><a href="<?php echo esc_url(home_url('/')); ?>lending/service_material/">サービス資料ダウンロード</a></li>
                <li><a href="<?php echo esc_url(home_url('/')); ?>lending/contact/">無料相談・お問い合わせ</a></li>
              </ul>
            </nav>
          </div>
          <div class="group__nav--list">
            <nav>
              <h3><a href="<?php echo esc_url(home_url('/')); ?>support/">導入時のサポート</a></h3>
            </nav>
            <nav>
              <h3><a href="<?php echo esc_url(home_url('/')); ?>support/operation/">運用時のサポート</a></h3>
            </nav>
            <nav>
              <h3><a href="<?php echo esc_url(home_url('/')); ?>system/">仕様・セキュリティ</a></h3>
            </nav>
            <nav>
              <h3><a href="<?php echo esc_url(home_url('/')); ?>casestudy/">実績・事例</a></h3>
            </nav>
            <nav>
              <h3><a href="<?php echo esc_url(home_url('/')); ?>faq/">FAQ</a></h3>
            </nav>
            <nav>
              <h3><a href="<?php echo esc_url(home_url('/')); ?>service_material/">サービス資料</a></h3>
            </nav>
            <nav>
              <h3><a href="<?php echo esc_url(home_url('/')); ?>contact/">無料相談・お問い合わせ</a></h3>
            </nav>
            <nav>
              <h3><a href="<?php echo esc_url(home_url('/')); ?>column/">お役立ちコラム</a></h3>
              <ul>
                <li><a href="<?php echo esc_url(home_url('/')); ?>column/category/information_system/">情報システム部門向けお役立ちコラム</a></li>
                <li><a href="<?php echo esc_url(home_url('/')); ?>column/category/accounting/">経理部門向けお役立ちコラム</a></li>
                <li><a href="<?php echo esc_url(home_url('/')); ?>column/category/borrowing/">貸出担当者向けお役立ちコラム</a></li>
              </ul>
            </nav>
            <nav>
              <h3><a href="<?php echo esc_url(home_url('/')); ?>news/">ニュース</a></h3>
            </nav>
            <nav>
              <h3><a href="https://support.assetmentneo.net/support/login" target="blank" class="blank">ご利用中の方</a></h3>
            </nav>
          </div>
        </nav>
      </div>
      <div class="group">
        <h2 class="group__ttl">基本情報</h2>
        <nav class="group__nav">
          <div class="group__nav--list">
            <nav>
              <h3><a href="https://www.assetment.co.jp/profile/" target="blank" class="blank">企業情報</a></h3>
            </nav>
            <nav>
              <h3><a href="https://www.assetment.co.jp/privacy/" target="blank" class="blank">プライバシーポリシー</a></h3>
            </nav>
            <nav>
              <h3><a href="https://www.assetment.co.jp/security/" target="blank" class="blank">情報セキュリティ基本方針</a></h3>
            </nav>
            <nav>
              <h3><a href="<?php echo esc_url(home_url('/')); ?>content/">コンテンツの引用・転載について</a></h3>
            </nav>
          </div>
        </nav>
      </div>
    </div>
  </section>

</main>

<?php get_footer(); ?>