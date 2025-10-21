<!-- SNSシェアボタン -->
<ul class="flex gap20 fS aiC sns-share">
  <li><a href="https://twitter.com/intent/tweet?url=<?php echo urlencode(get_the_permalink()); ?>&text=<?php echo urlencode(get_the_title()); ?>" target="_blank" rel="noopener noreferrer"><img src="<?php echo assets_path(); ?>img/common/tw.svg" alt="Xでシェア" loading="lazy" decoding="async" width="32" height="32"></a></li>
  <li><a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode(get_the_permalink()); ?>" target="_blank" rel="noopener noreferrer"><img src="<?php echo assets_path(); ?>img/common/fb.svg" alt="Facebookでシェア" loading="lazy" decoding="async" width="32" height="32"></a></li>
</ul>