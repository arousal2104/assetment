<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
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

<!-- Style sheet -->
<link rel="stylesheet" href="<?php echo assets_path() ?>css/main.css">
<link rel="stylesheet" href="<?php echo assets_path() ?>css/style.css">
<?php wp_head(); ?>

</head>
<body <?php body_class(); ?>>
  <header class="lp-header">
    <a href="<?php echo esc_url(home_url('/')); ?>" class="lp-header__img">
      <img src="<?php echo assets_path() ?>img/common/logo.svg" alt="AssetmentNeo">
    </a>
  </header>