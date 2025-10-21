<footer class="footer">
  <a href="#" class="totop"><img src="<?php echo assets_path() ?>img/common/totop.svg" alt="TOP" loading="lazy" decoding="async" width="40" height="41"></a>
  <div class="containers flex">
    <aside class="aside">
      <div class="aside__img"><img src="<?php echo assets_path() ?>img/common/f-logo.svg" alt="株式会社 アセットメント"></div>
      <div class="aside__txt">〒170-6054 <br class="pc-only">東京都豊島区東池袋3-1-1 <br class="pc-only">サンシャイン60 54F</div>
    </aside>
    <nav class="flex jcE inherit gap60 nav">
      <div class="nav__list">
        <a href="#" class="nav__list--ttl disabled">シリーズ</a>
        <ul class="nav__list--txt">
          <li><a href="<?php echo esc_url(home_url('/')); ?>is/">Assetment Neo for 情シス</a></li>
          <li><a href="<?php echo esc_url(home_url('/')); ?>ac/">Assetment Neo for 経理</a></li>
          <li><a href="<?php echo esc_url(home_url('/')); ?>lending/">Assetment Neo for 貸出</a></li>
        </ul>
        <a href="<?php echo esc_url(home_url('/')); ?>" class="nav__list--ttl disabled">サポート</a>
        <ul class="nav__list--txt">
          <li><a href="<?php echo esc_url(home_url('/')); ?>support/">導入時のサポート</a></li>
          <li><a href="<?php echo esc_url(home_url('/')); ?>support/operation/">運用時のサポート</a></li>
        </ul>
      </div>
      <div class="nav__list">
        <a href="<?php echo esc_url(home_url('/')); ?>system/" class="nav__list--ttl">仕様・セキュリティ</a><br>
        <a href="<?php echo esc_url(home_url('/')); ?>casestudy/" class="nav__list--ttl">実績・事例</a><br>
        <a href="<?php echo esc_url(home_url('/')); ?>faq/" class="nav__list--ttl">FAQ</a><br>
        <a href="<?php echo esc_url(home_url('/')); ?>column/" class="nav__list--ttl">お役立ちコラム</a><br>
        <a href="<?php echo esc_url(home_url('/')); ?>news/" class="nav__list--ttl">ニュース</a><br>
        <a href="https://www.assetment.co.jp/profile/" class="nav__list--ttl blank" target="_blank">企業情報</a><br>
        <a href="https://support.assetmentneo.net/support/login" class="nav__list--ttl blank" target="_blank">ご利用中の方</a>
      </div>
    </nav>
  </div>
  <div class="copy">
    <div class="flex copy__box">
      <ul class="flex gap30 copy__box--nav">
        <li><a href="https://www.assetment.co.jp/privacy/" target="_blank" class="blank">プライバシーポリシー</a></li>
        <li><a href="https://www.assetment.co.jp/security/" target="_blank" class="blank">情報セキュリティ基本方針</a></li>
        <li><a href="<?php echo esc_url(home_url('/')); ?>content/">コンテンツの引用・転載について</a></li>
        <li><a href="<?php echo esc_url(home_url('/')); ?>sitemap/">サイトマップ</a></li>
      </ul>
      <div class="copy__box--txt">copyright © Assetment CORP. all rights reserved.</div>
    </div>
  </div>
</footer>
<?php wp_footer(); ?>
<script src="<?php echo assets_path() ?>js/all.min.js"></script>
<script>
  window.currentPostType = "<?php echo get_post_type(); ?>";
</script>
<script src="//cdn.jsdelivr.net/gh/fancyapps/fancybox@3.5.7/dist/jquery.fancybox.min.js"></script>
<script>
  $('[data-fancybox]').fancybox({
    zoom: false,
    clickContent: false,
    toolbar: true,
    buttons: ['close'],
    touch: {
      vertical: false, // 垂直スワイプ無効化（必要なら）
      momentum: true
    },
    gestureHandling: "auto", // ←追加（試験的）
    Image: {
      zoom: true,
      panzoom: {
        maxScale: 2, // 最大倍率を制限
        friction: 0.8
      }
    }
  });
</script>
<script>
  const isPixel = /Pixel/.test(navigator.userAgent);
  if (isPixel) {
    document.addEventListener('touchstart', function(e) {
      if (e.target.closest('.fancybox__container')) {
        e.stopPropagation(); // ← Panzoomが巻き取る前に遮断
      }
    }, {
      passive: false
    });
  }
</script>
<script>
  jQuery(function($) {
    $("#gif").attr("src", "<?php echo assets_path(); ?>img/is/img-hero.gif?" + new Date().getTime());
  });
</script>

<style>
  /* FancyBoxの画像でピンチズームを許可する */
  .fancybox-slide--image,
  .fancybox-image {
    touch-action: auto !important;
  }
</style>

</body>

</html>