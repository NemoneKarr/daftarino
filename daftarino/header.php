<!doctype html>
<html <?php language_attributes(); ?> dir="rtl">
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width,initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<header class="top"><div class="wrap">
	<?php wp_nav_menu(array('theme_location' => 'top', 'container' => 'nav', 'container_class' => 'tabs', 'fallback_cb' => false, 'depth' => 1)); ?>
	<div class="bar">
		<button class="ico" id="menu" aria-label="منو">☰</button>
		<form class="search" action="<?php echo esc_url(home_url('/')); ?>">
			<span></span>
			<input name="s" value="<?php echo esc_attr(get_search_query()); ?>" placeholder="جستجو در <?php echo esc_attr(get_bloginfo('name')); ?>">
			<input type="hidden" name="post_type" value="product"><span>🔍</span>
		</form>
		<button class="ico" id="theme" aria-label="حالت شب">☀️</button>
	</div>
	<div class="drawer" id="drawer"><?php wp_nav_menu(array('theme_location' => 'drawer', 'container' => false)); ?></div>
</div></header>
<main class="wrap">
