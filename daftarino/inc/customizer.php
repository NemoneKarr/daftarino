<?php
defined('ABSPATH') || exit;

add_action('customize_register', function ($c) {
	$c->add_panel('df', array('title' => 'تنظیمات دفترینو', 'priority' => 20));
	$groups = array(
		'hero' => array('اسلایدر', array()),
		'shop' => array('حراج و پکیج', array('sale_end' => array('پایان حراج (مثال: 2026-12-20 23:59)', 'text'), 'bundle' => array('شناسه محصولات پکیج (با ویرگول)', 'text'))),
		'faq' => array('سوالات متداول', array()),
		'contact' => array('تماس و شبکه‌ها', array('whatsapp' => array('لینک واتساپ', 'url'), 'telegram' => array('لینک تلگرام', 'url'), 'instagram' => array('لینک اینستاگرام', 'url'), 'phone' => array('شماره تماس', 'text'))),
	);
	for ($i = 1; $i <= 3; $i++) {
		$groups['hero'][1] += array("slide{$i}_img" => array("تصویر اسلاید $i", 'image'), "slide{$i}_title" => array("عنوان اسلاید $i", 'text'), "slide{$i}_link" => array("لینک اسلاید $i", 'url'));
	}
	for ($i = 1; $i <= 4; $i++) {
		$groups['faq'][1] += array("q$i" => array("سوال $i", 'text'), "a$i" => array("پاسخ $i", 'textarea'));
	}
	foreach ($groups as $gid => $g) {
		$c->add_section("df_$gid", array('title' => $g[0], 'panel' => 'df'));
		foreach ($g[1] as $key => $f) {
			$type = $f[1];
			$san = ($type === 'url' || $type === 'image') ? 'esc_url_raw' : ($type === 'textarea' ? 'sanitize_textarea_field' : 'sanitize_text_field');
			$c->add_setting("df_$key", array('sanitize_callback' => $san));
			$args = array('label' => $f[0], 'section' => "df_$gid");
			if ($type === 'image') $c->add_control(new WP_Customize_Image_Control($c, "df_$key", $args));
			else $c->add_control("df_$key", $args + array('type' => $type));
		}
	}
});
