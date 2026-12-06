</main>
<footer class="wrap">
	<p><a class="chip back" href="#" id="up">بازگشت به بالا ↑</a></p><br>
	<?php foreach (array('f1', 'f2', 'f3') as $loc) : if (has_nav_menu($loc)) : ?>
		<details><summary><?php echo esc_html(wp_get_nav_menu_name($loc)); ?></summary><?php wp_nav_menu(array('theme_location' => $loc, 'container' => false)); ?></details>
	<?php endif; endforeach; ?>
	<div class="socials"><?php foreach (array('instagram' => 'IG', 'telegram' => 'TG', 'whatsapp' => 'WA') as $k => $l) if (df($k)) echo '<a href="' . esc_url(df($k)) . '">' . esc_html($l) . '</a>'; ?></div>
	<p class="cp">© <?php bloginfo('name'); ?> — <?php bloginfo('description'); ?></p>
</footer>
<?php if (df('whatsapp')) : ?><a class="ico support" href="<?php echo esc_url(df('whatsapp')); ?>" aria-label="پشتیبانی">🎧</a><?php endif; ?>
<?php $wc = function_exists('wc_get_page_permalink'); ?>
<nav class="bottom">
	<a data-home="1" href="<?php echo esc_url(home_url('/')); ?>"><i>🏠</i>خانه</a>
	<a href="<?php echo esc_url($wc ? wc_get_page_permalink('shop') : home_url('/')); ?>"><i>🗂️</i>دسته‌بندی</a>
	<a href="<?php echo esc_url($wc ? wc_get_cart_url() : home_url('/')); ?>"><i>🛒</i>سبد خرید</a>
	<a href="<?php echo esc_url($wc ? wc_get_page_permalink('myaccount') : wp_login_url()); ?>"><i>👤</i>حساب کاربری</a>
</nav>
<?php wp_footer(); ?>
</body></html>
