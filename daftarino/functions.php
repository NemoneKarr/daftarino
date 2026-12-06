<?php
defined('ABSPATH') || exit;

add_action('after_setup_theme', function () {
	add_theme_support('title-tag');
	add_theme_support('post-thumbnails');
	add_theme_support('woocommerce');
	add_theme_support('custom-logo');
	register_nav_menus(array('top' => 'منوی بالای صفحه', 'drawer' => 'منوی کشویی', 'f1' => 'ستون فوتر ۱', 'f2' => 'ستون فوتر ۲', 'f3' => 'ستون فوتر ۳'));
});

add_action('wp_enqueue_scripts', function () {
	wp_enqueue_style('vazir', 'https://cdn.jsdelivr.net/gh/rastikerdar/vazirmatn@v33.003/Vazirmatn-font-face.css', array(), null);
	wp_enqueue_style('daftarino', get_stylesheet_uri(), array(), '2.0.0');
	wp_enqueue_script('daftarino', get_template_directory_uri() . '/assets/main.js', array(), '2.0.0', true);
});

require get_template_directory() . '/inc/customizer.php';

function df($key) { return get_theme_mod('df_' . $key, ''); }

function df_products($args, $limit = 10) {
	if (!function_exists('wc_get_products')) return array();
	return wc_get_products($args + array('limit' => $limit, 'status' => 'publish', 'visibility' => 'catalog'));
}

function df_card($p, $cls = '') {
	$off = '';
	$reg = (float) $p->get_regular_price();
	if ($p->is_on_sale() && $reg > 0) $off = round(100 - (float) $p->get_price() / $reg * 100) . '%';
	$cats = wc_get_product_category_list($p->get_id(), '|', '', '');
	$cat = $cats ? wp_strip_all_tags(explode('|', $cats)[0]) : '';
	$rate = (float) $p->get_average_rating();
	echo '<article class="card ' . esc_attr($cls) . '">';
	if ($off) echo '<span class="off">' . esc_html($off) . '</span>';
	echo '<a class="eye" href="' . esc_url($p->get_permalink()) . '" aria-label="مشاهده">👁</a>';
	echo '<a class="pic" href="' . esc_url($p->get_permalink()) . '">' . $p->get_image('woocommerce_thumbnail') . '</a>';
	if ($cat) echo '<span class="tag">' . esc_html($cat) . '</span>';
	if ($rate) echo '<span class="rate">★ ' . esc_html(number_format_i18n($rate, 1)) . '</span>';
	echo '<a href="' . esc_url($p->get_permalink()) . '"><h3>' . esc_html($p->get_name()) . '</h3></a>';
	echo '<div class="foot"><span class="price">' . wp_kses_post($p->get_price_html()) . '</span>';
	echo '<a class="add" aria-label="افزودن به سبد" href="' . esc_url($p->add_to_cart_url()) . '">🛍</a></div></article>';
}

function df_row($products) {
	echo '<div class="row">';
	foreach ($products as $p) df_card($p);
	echo '</div>';
}

/* افزودن یکجای پکیج به سبد */
add_action('wp_loaded', function () {
	if (empty($_POST['df_bundle']) || !function_exists('WC') || !WC()->cart) return;
	if (!isset($_POST['_df']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['_df'])), 'df_bundle')) return;
	foreach (wp_parse_id_list(df('bundle')) as $id) {
		$p = wc_get_product($id);
		if ($p && $p->is_type('simple') && $p->is_purchasable() && $p->is_in_stock()) WC()->cart->add_to_cart($id);
	}
	wp_safe_redirect(wc_get_cart_url());
	exit;
});
