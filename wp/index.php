<?php
global $body_class;
$body_class = '';
?>

<?php if (!empty($_SESSION['site_view'])) : ?>
  <?php get_header($_SESSION['site_view']); ?>
<?php else : ?>
  <?php get_header(); ?>
<?php endif; ?>



<?php get_footer(); ?>