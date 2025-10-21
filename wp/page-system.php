<?php if (!empty($_SESSION['site_view'])) : ?>
  <?php get_header($_SESSION['site_view']); ?>
<?php else : ?>
  <?php get_header(); ?>
<?php endif; ?>

<main class="system">

  <section class="hero-lower md core">
    <div class="containers">
      <div class="breadcrumb">
        <ul class="flex fS">
          <li><a href="<?php echo esc_url(home_url('/')); ?>">TOP</a></li>
          <li>仕様・セキュリティ</li>
        </ul>
      </div>
      <h1 class="ttl-primary-lower">仕様・セキュリティ</h1>
      <div class="hero-lower__lead">Assetment Neoのシステム構成や動作環境、<br class="pc-only">セキュリティなどについてご紹介しています。</div>
    </div>
  </section>

  <section class="intro">
    <div class="containers">
      <h2 class="ttl-secondary">Assetment Neoのセキュリティ</h2>
      <div class="lead">安心して利用できるセキュリティレベルの高い<br class="sp-only">クラウドサービスです。</div>
      <figure class="intro__img">
        <a data-fancybox href="<?php echo assets_path() ?>img/system/img-intro.webp" class="image">
          <img src="<?php echo assets_path() ?>img/system/img-intro.webp" alt="Assetment Neoのセキュリティ" loading="lazy" decoding="async" width="1040" height="375">
        </a>
      </figure>
    </div>
  </section>

  <section class="spec">
    <div class="containers-s">
      <h2 class="ttl-secondary">サービス内容と仕様</h2>
      <div class="flex">
        <table>
          <tr>
            <th>Assetment Neo 利用方法</th>
            <td>クラウド環境での各機能の利用</td>
          </tr>
          <tr>
            <th>サポート</th>
            <td>サポートサイトでのFAQ公開<br>メールによる問い合わせ対応</td>
          </tr>
          <tr>
            <th>契約終了時のデータ提供</th>
            <td>資産マスタおよび各種マスタデータ<br><small>※ 履歴など一部対象外</small></td>
          </tr>
          <tr>
            <th>バージョンアップ</th>
            <td>マイナーバージョンアップ<small>（機能追加）</small><br>ディビジョンアップ<small>（障害対応）</small></td>
          </tr>
          <tr>
            <th>システム監視</th>
            <td>httpsからのサービス稼働監視</td>
          </tr>
          <tr>
            <th>バックアップ</th>
            <td>全体バックアップ<br>1日1回夜間実施、3世代保持</td>
          </tr>
          <tr>
            <th>障害対応</th>
            <td>
              <div>
                <dl class="flex inherit">
                  <dt>RPO：</dt>
                  <dd>直前の日次バックアップから復元</dd>
                </dl>
                <dl class="flex inherit">
                  <dt>RLO：</dt>
                  <dd>障害前と同様のサービス提供</dd>
                </dl>
              </div>
            </td>
          </tr>
        </table>
        <table>
          <tr>
            <th>利用可能時間</th>
            <td>24時間365日（計画停止を除く）<br><small>※ 計画停止は通常夜間実施</small><br><small>※ 土曜深夜に定期システムメンテナンス</small></td>
          </tr>
          <tr>
            <th>利用ユーザー数</th>
            <td>無制限</td>
          </tr>
          <tr>
            <th>冗長化対応</th>
            <td>AWS（Amazon Web Services）による冗長構成</td>
          </tr>
          <tr>
            <th>サービスレベル</th>
            <td>目標稼働率99.9%以上</td>
          </tr>
          <tr>
            <th>対応ブラウザ</th>
            <td>Chrome / Edge<br><small>※ 他のブラウザは非推奨</small><br><small>※ iOSやAndroidでのブラウザ利用は非対応</small></td>
          </tr>
          <tr>
            <th>スマホ対応OS</th>
            <td>iOS 15/16/17/18、Android 11/12/13/14<br><small>※ 移動管理アプリはiOSのみ</small></td>
          </tr>
          <tr>
            <th>制約事項</th>
            <td>画像ファイルは640×640pxに自動圧縮<br>添付ファイルの最大ファイルサイズ10MB</td>
          </tr>
        </table>
      </div>
    </div>
  </section>

  <h2 class="ttl-secondary pt100">社内資産管理システムの導入を<br class="sp-only">ご検討中の方へ</h2>
  <?php get_template_part('template-parts/inquiry'); ?>

</main>

<?php get_footer(); ?>