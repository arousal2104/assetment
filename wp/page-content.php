<?php if (!empty($_SESSION['site_view'])) : ?>
  <?php get_header($_SESSION['site_view']); ?>
<?php else : ?>
  <?php get_header(); ?>
<?php endif; ?>

<main class="content">

  <section class="content__box">
    <div class="containers">
      <div class="breadcrumb">
        <ul class="flex fS">
          <li><a href="<?php echo esc_url(home_url('/')); ?>">TOP</a></li>
          <li>コンテンツの引用・転載について</li>
        </ul>
      </div>
      <h1 class="ttl-primary-lower">コンテンツの引用・転載について</h1>

      <div class="group">
        <h2 class="group__ttl">著作権の帰属</h2>
        <div class="group__txt">
          <p>株式会社アセットメント（以下「当社」）が掲載・公開している文章、画像、動画等の著作物（総称して以下「コンテンツ」）に関する著作権は、当社または原著作者その他の権利者に帰属します。<br>著作権法により認められる場合を除き、コンテンツを当社、原著作者またはその他の権利者の許諾を得ることなく、複製、公衆送信、改変、修正、転載等する行為は著作権法により禁止されています。<br>コンテンツの転載・複製等による利用をご希望の場合、事前に当社にご連絡の上、許諾を得ていただきますようお願いいたします。</p>
        </div>
      </div>
      <div class="group">
        <h2 class="group__ttl">導入事例の引用・転載について</h2>
        <div class="group__txt">
          <p>当社のコンテンツにおけるすべての導入事例、および導入企業名は、各企業様から記載内容の許可をいただいたうえで作成・公開しております。他所への引用・複製・転載は各企業様へのご迷惑となる恐れがございますので、ご遠慮ください。</p>
        </div>
      </div>
      <div class="group">
        <h2 class="group__ttl">出典の明記</h2>
        <div class="group__txt">
          <p>当社コンテンツの引用・複製・転載をする場合には、必ず出典を明記ください。<br>また出典情報として引用元URLへのリンクを入れていただけますと幸いです。<br>なお、コンテンツの内容は予告なく変更される場合があります。</p>
          <p>出典記載例<br>　「記事タイトル」株式会社アセットメント、URL（アクセス日）<br>　「資料またはレポートタイトル」株式会社アセットメント、URL（公開日）</p>
          <p>第三者が著作権その他の権利を有しているコンテンツが含まれている場合や当社が不適切と判断する場合等、ご利用をお断りする場合もございます。</p>
        </div>
      </div>
      <div class="group">
        <h2 class="group__ttl">当社へのご連絡方法</h2>
        <div class="group__txt">
          <p>当社<a href="/contact/">問い合わせページ</a>よりご連絡ください。またお問い合わせ時に、以下の事項をお知らせください。</p>
          <p>（1）責任者のご氏名・ご所属・ご連絡先<br>（2）転載・複製等の目的<br>（3）転載・複製等の対象となるコンテンツ（URL、記事タイトルなど対象を特定できる情報）<br>（4）転載・複製等の範囲</p>
        </div>
      </div>

    </div>
  </section>

</main>

<?php get_footer(); ?>