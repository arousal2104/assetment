<?php get_template_part('template-parts/header', 'session'); ?>
<?php
if (strpos($_SERVER['REQUEST_URI'], 'column') !== false) {
  $current_column = "current";
} else {
  $current_column = "";
}
if (strpos($_SERVER['REQUEST_URI'], 'casestudy') !== false) {
  $current_casestudy = "current";
} else {
  $current_casestudy = "";
}
?>
<?php
$header_class = "";
if (strpos($_SERVER['REQUEST_URI'], '/ac/') === false) {
  $header_class = "session";
}
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
  <!-- Google Tag Manager -->
  <script>
    (function(w, d, s, l, i) {
      w[l] = w[l] || [];
      w[l].push({
        'gtm.start': new Date().getTime(),
        event: 'gtm.js'
      });
      var f = d.getElementsByTagName(s)[0],
        j = d.createElement(s),
        dl = l != 'dataLayer' ? '&l=' + l : '';
      j.async = true;
      j.src =
        'https://www.googletagmanager.com/gtm.js?id=' + i + dl;
      f.parentNode.insertBefore(j, f);
    })(window, document, 'script', 'dataLayer', 'GTM-NGTP4K');
  </script>
  <!-- End Google Tag Manager -->
  <meta charset="<?php esc_html(bloginfo('charset')); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <meta name="keywords" content="">
  <meta name="author" content="">
  <title><?php wp_title('|', true, 'right'); ?></title>
  <meta name="format-detection" content="telephone=no">

  <!-- Schema.org markup for Google+ -->
  <meta itemprop="name" content="">
  <meta itemprop="image" content="">

  <!-- Web font -->
  <!-- din-2014 -->
  <link rel="stylesheet" href="https://use.typekit.net/ncf8fus.css">
  <!-- Noto Sans JP -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+JP:wght@100..900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="//cdn.jsdelivr.net/gh/fancyapps/fancybox@3.5.7/dist/jquery.fancybox.min.css" />

  <!-- Style sheet -->
  <link rel="stylesheet" href="<?php echo assets_path() ?>css/main.css">
  <link rel="stylesheet" href="<?php echo assets_path() ?>css/style.css">
  <?php wp_head(); ?>

</head>

<body <?php body_class(); ?>>
  <!-- Google Tag Manager (noscript) -->
  <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-NGTP4K"
      height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
  <!-- End Google Tag Manager (noscript) -->
  <header class="<?php echo $header_class; ?>">
    <div class="in">
      <div class="flex aiC inherit">
        <div class="in__logo">
          <a href="<?php echo esc_url(home_url('/')); ?>" class="in__logo__img"><img src="<?php echo assets_path() ?>img/common/logo.svg" alt="AssetmentNeo"></a>
        </div>
        <div class="in__box">
          <aside class="in__box--aside">
            <ul class="flex aiC fS">
              <li class="parent gen">
                <span>シリーズ</span>
                <div class="petit">
                  <div class="petit__box">
                    <div class="petit__box--ttl">業務内容ごとに最適なコンテンツを<br>ご提供します</div>
                    <ul class="petit__box--list">
                      <li><a href="<?php echo esc_url(home_url('/')); ?>is/">Assetment Neo for 情シス</a></li>
                      <li><a href="<?php echo esc_url(home_url('/')); ?>ac/">Assetment Neo for 経理</a></li>
                      <li><a href="<?php echo esc_url(home_url('/')); ?>lending/">Assetment Neo for 貸出</a></li>
                    </ul>
                  </div>
                </div>
              </li>
              <li class="parent">
                <span>サポート</span>
                <div class="petit">
                  <div class="petit__box">
                    <div class="petit__box--ttl">豊富なサポートメニューを<br>ご用意しています</div>
                    <ul class="petit__box--list">
                      <li><a href="<?php echo esc_url(home_url('/')); ?>support/">導入時のサポート</a></li>
                      <li><a href="<?php echo esc_url(home_url('/')); ?>support/operation/">運用時のサポート</a></li>
                    </ul>
                  </div>
                </div>
              </li>
              <li><a href="<?php echo esc_url(home_url('/')); ?>system/" class="<?php echo $current_casestudy; ?>">仕様・セキュリティ</a></li>
              <li><a href="<?php echo esc_url(home_url('/')); ?>casestudy/">実績・事例</a></li>
              <li><a href="<?php echo esc_url(home_url('/')); ?>faq/">FAQ</a></li>
              <li><a href="<?php echo esc_url(home_url('/')); ?>column/category/accounting/" class="<?php echo $current_column; ?>">お役立ちコラム</a></li>
              <li><a href="https://www.assetment.co.jp/profile/" target="_blank" class="blank">企業情報</a></li>
              <li class="parent">
                <span><img src="<?php echo assets_path() ?>img/common/search.svg" alt="検索"></span>
                <div class="petit v2">
                  <div class="petit__box">
                    <div class="petit__box--ttl">キーワードを検索いたします</div>
                    <div class=" aiC jcC petit__box--search">
                      <script>
                        (function() {
                          var cx = '006343266051496712743:hdp494ckoge';
                          var gcse = document.createElement('script');
                          gcse.type = 'text/javascript';
                          gcse.async = true;
                          gcse.src = (document.location.protocol == 'https:' ? 'https:' : 'http:') +
                            '//cse.google.com/cse.js?cx=' + cx;
                          var s = document.getElementsByTagName('script')[0];
                          s.parentNode.insertBefore(gcse, s);
                        })();
                      </script>
                      <div class="gcse-searchbox-only"></div>
                    </div>
                  </div>
                </div>
              </li>
              <li><a href="https://support.assetmentneo.net/support/login" class="btn" target="_blank">ご利用中の方</a></li>
            </ul>
          </aside>
          <nav class="flex in__box--nav">
            <ul class="flex aiE">
              <li class=""><a href="<?php echo esc_url(home_url('/')); ?>ac/" class="arrow non first">for 経理 TOP</a></li>
              <li class="parent">
                <span class="arrow">特長</span>
                <div class="mega">
                  <div class="mega__in flex">
                    <span class="disabled mega__ttl core non">特長</span>
                    <div class="mega__box flex fS gap60">
                      <ul class="mega__box--list">
                        <li><a href="<?php echo esc_url(home_url('/')); ?>ac/rfid/">ラベル管理で正確かつ効率的な棚卸</a><br><small>Excelから脱却し、ミスの削減と工数短縮を実現</small></li>
                      </ul>
                      <ul class="mega__box--list">
                        <li><a href="<?php echo esc_url(home_url('/')); ?>ac/discard/">組織変更の対応や廃棄管理も重要</a><br><small>減価償却費が計上できない問題や不正を抑止</small></li>
                      </ul>
                      <ul class="mega__box--list">
                        <li><a href="<?php echo esc_url(home_url('/')); ?>ac/workflow/">ワークフローで「責任所在」を明確化</a><br><small>固定資産の棚卸をシステム化し、実査結果を正確に報告</small></li>
                      </ul>
                    </div>
                  </div>
                </div>
              </li>
              <li><a href="<?php echo esc_url(home_url('/')); ?>ac/function/" class="arrow non">機能</a></li>
              <li><a href="<?php echo esc_url(home_url('/')); ?>ac/price/" class="arrow non">価格</a></li>
              <li><a href="<?php echo esc_url(home_url('/')); ?>ac/reason/" class="arrow non">選ばれる理由</a></li>
            </ul>
            <div class="info">
              <a href="<?php echo esc_url(home_url('/')); ?>ac/materials/" class="btn">サービス資料</a>
              <a href="<?php echo esc_url(home_url('/')); ?>ac/contact/" class="btn v2">無料相談・お問い合わせ</a>
            </div>
          </nav>
        </div>

        <div id="nav-toggle">
          <span></span>
          <span></span>
          <span></span>
        </div>
      </div>
    </div>

    <div id="gloval-nav">
      <ul class="list">
        <!-- <li>
          <form action="">
            <div class="flex aiC jcC">
              <input type="search">
              <button type="submit"><img src="<?php echo assets_path() ?>img/common/search.svg" alt="検索"></button>
            </div>
          </form>
        </li> -->
        <li><span>シリーズ</span></li>
        <li class="child"><a href="<?php echo esc_url(home_url('/')); ?>is/">Assetment Neo for 情シス</a></li>
        <li class="child"><a href="<?php echo esc_url(home_url('/')); ?>ac/">Assetment Neo for 経理</a></li>
        <li class="grandchild"><a href="<?php echo esc_url(home_url('/')); ?>ac/rfid/">特長① ラベル管理で正確かつ効率的な棚卸</a></li>
        <li class="grandchild"><a href="<?php echo esc_url(home_url('/')); ?>ac/discard/">特長② 組織変更の対応や廃棄管理も重要</a></li>
        <li class="grandchild"><a href="<?php echo esc_url(home_url('/')); ?>ac/workflow/">特長③ ワークフローで「責任所在」を明確化</a></li>
        <li class="grandchild"><a href="<?php echo esc_url(home_url('/')); ?>ac/function/">機能</a></li>
        <li class="grandchild"><a href="<?php echo esc_url(home_url('/')); ?>ac/price/">価格</a></li>
        <li class="grandchild"><a href="<?php echo esc_url(home_url('/')); ?>ac/reason/">選ばれる理由</a></li>
        <li class="child"><a href="<?php echo esc_url(home_url('/')); ?>lending/">Assetment Neo for 貸出</a></li>
        <li><span>サポート</span></li>
        <li class="child"><a href="<?php echo esc_url(home_url('/')); ?>support/">導入時のサポート</a></li>
        <li class="child"><a href="<?php echo esc_url(home_url('/')); ?>support/operation/">運用時のサポート</a></li>
        <li><a href="<?php echo esc_url(home_url('/')); ?>system/">仕様・セキュリティ</a></li>
        <li><a href="<?php echo esc_url(home_url('/')); ?>casestudy/">実績・事例</a></li>
        <li><a href="<?php echo esc_url(home_url('/')); ?>faq/">FAQ</a></li>
        <li><a href="<?php echo esc_url(home_url('/')); ?>column/category/accounting/">お役立ちコラム</a></li>
        <li><a href="https://www.assetment.co.jp/profile/" target="_blank"><span class="blank">企業情報</span></a></li>
        <li><a href="https://support.assetmentneo.net/support/login" class="btn" target="_blank">ご利用中の方</a></li>
      </ul>
      <ul class="flex inherit jcC gap10 btn">
        <li><a href="<?php echo esc_url(home_url('/')); ?>ac/materials/">サービス資料</a></li>
        <li><a href="<?php echo esc_url(home_url('/')); ?>ac/contact/">無料相談・お問い合わせ</a></li>
      </ul>
      <!-- <div class="taC"><a href="tel:0344557504" class="tel">03-4455-7504</a></div> -->
    </div>
  </header>