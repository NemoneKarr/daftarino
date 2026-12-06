<?php
get_header();
$cats = taxonomy_exists('product_cat') ? get_terms(array('taxonomy' => 'product_cat', 'hide_empty' => true, 'number' => 10)) : array();
if (is_wp_error($cats)) $cats = array();
?>
<section class="row stories">
<?php foreach ($cats as $t) : $img = get_term_meta($t->term_id, 'thumbnail_id', true); ?>
	<a href="<?php echo esc_url(get_term_link($t)); ?>"><div class="c"><?php if ($img) echo wp_get_attachment_image($img, 'thumbnail'); ?></div><?php echo esc_html($t->name); ?></a>
<?php endforeach; ?>
</section>

<section class="row" id="hero">
<?php for ($i = 1; $i <= 3; $i++) : $title = df("slide{$i}_title"); if (!$title && $i > 1) continue; $img = df("slide{$i}_img"); ?>
	<div class="slide" <?php if ($img) echo 'style="background-image:url(\'' . esc_url($img) . '\')"'; ?>>
		<h2><?php echo esc_html($title ?: 'فروشگاه آنلاین لوازم‌التحریر'); ?></h2>
		<a class="btn" href="<?php echo esc_url(df("slide{$i}_link") ?: home_url('/shop/')); ?>">مشاهده و خرید</a>
	</div>
<?php endfor; ?>
</section>

<?php
$ids = function_exists('wc_get_product_ids_on_sale') ? wc_get_product_ids_on_sale() : array();
$sale = $ids ? df_products(array('include' => $ids)) : array();
if ($sale) : $end = df('sale_end'); $ts = $end ? date_create($end, wp_timezone()) : false; ?>
<section class="sale">
	<div class="panel head"><h2 style="color:var(--tx)">🔥 حراج لوازم‌التحریر</h2>
	<?php if ($ts && $ts->getTimestamp() > time()) : ?><div class="timer" data-end="<?php echo (int) $ts->getTimestamp(); ?>"><b></b>:<b></b>:<b></b></div><?php endif; ?></div>
	<?php df_row($sale); ?>
</section>
<?php endif; ?>

<?php $bundle = wp_parse_id_list(df('bundle')); $items = $bundle ? df_products(array('include' => $bundle)) : array(); if ($items) : ?>
<section class="panel"><div class="head"><h2>🎁 پکیج پیشنهادی</h2></div>
	<?php df_row($items); ?>
	<form method="post"><?php wp_nonce_field('df_bundle', '_df'); ?><button class="btn" name="df_bundle" value="1">افزودن پکیج به سبد</button></form>
</section>
<?php endif; ?>

<?php if ($cats) : ?>
<section><div class="head"><h2>/// دسته‌های تحریر</h2></div><div class="row">
<?php foreach (array_slice($cats, 0, 6) as $t) : ?>
	<div class="panel cats"><div class="head"><h2><?php echo esc_html($t->name); ?></h2><a class="add" href="<?php echo esc_url(get_term_link($t)); ?>">‹</a></div>
	<div class="mini"><?php foreach (df_products(array('category' => array($t->slug)), 4) as $p) df_card($p); ?></div></div>
<?php endforeach; ?>
</div></section>

<section><div class="head"><h2>محبوب‌ترین لوازم تحریر</h2></div>
	<div class="row" role="tablist"><?php foreach (array_slice($cats, 0, 4) as $n => $t) : ?><button class="chip<?php echo $n ? '' : ' on'; ?>" data-tab="t<?php echo (int) $t->term_id; ?>"><?php echo esc_html($t->name); ?></button><?php endforeach; ?></div>
	<?php foreach (array_slice($cats, 0, 4) as $n => $t) : ?><div class="pane" id="t<?php echo (int) $t->term_id; ?>" <?php if ($n) echo 'hidden'; ?>><?php df_row(df_products(array('category' => array($t->slug)))); ?></div><?php endforeach; ?>
</section>
<?php endif; ?>

<?php $best = array();
if (function_exists('wc_get_products')) {
	$q = new WP_Query(array('post_type' => 'product', 'posts_per_page' => 6, 'meta_key' => 'total_sales', 'orderby' => 'meta_value_num', 'order' => 'DESC', 'fields' => 'ids'));
	$best = array_filter(array_map('wc_get_product', $q->posts));
}
if ($best) : ?>
<section><div class="head"><h2>پرفروش‌ترین‌های تحریر</h2></div><div class="list">
<?php $n = 0; foreach ($best as $p) : ?>
	<a class="item" href="<?php echo esc_url($p->get_permalink()); ?>"><?php echo $p->get_image('thumbnail'); ?><b><?php echo esc_html(number_format_i18n(++$n)); ?></b><span><?php echo esc_html($p->get_name()); ?></span></a>
<?php endforeach; ?>
</div></section>
<?php endif; ?>

<section class="grid">
<?php foreach (array(array('🚚', 'ارسال به سراسر کشور', 'بسته‌بندی ایمن'), array('🛡️', 'ضمانت اصالت کالا', 'کالای سالم و اصل'), array('🔒', 'پرداخت امن', 'درگاه بانکی معتبر'), array('🎧', 'پشتیبانی خرید', 'همراه شما پیش و پس از خرید')) as $f) : ?>
	<div class="feature"><i><?php echo $f[0]; ?></i><h3><?php echo esc_html($f[1]); ?></h3><p><?php echo esc_html($f[2]); ?></p></div>
<?php endforeach; ?>
</section>

<?php $reviews = get_comments(array('post_type' => 'product', 'status' => 'approve', 'number' => 8, 'type' => 'review')); if ($reviews) : ?>
<section><div class="head"><h2>💬 نظرات خریداران</h2></div><div class="row">
<?php foreach ($reviews as $r) : $s = max(0, min(5, (int) get_comment_meta($r->comment_ID, 'rating', true))); ?>
	<div class="panel review"><b><?php echo esc_html($r->comment_author); ?></b><div class="stars"><?php echo str_repeat('★', $s); ?></div><p><?php echo esc_html(wp_trim_words($r->comment_content, 25)); ?></p></div>
<?php endforeach; ?>
</div></section>
<?php endif; ?>

<?php $posts = get_posts(array('numberposts' => 6)); if ($posts) : ?>
<section><div class="head"><h2>آموزش برنامه‌ریزی و ژورنال</h2></div><div class="row">
<?php foreach ($posts as $post_item) : $bg = get_the_post_thumbnail_url($post_item, 'medium_large'); ?>
	<a class="post" href="<?php echo esc_url(get_permalink($post_item)); ?>" <?php if ($bg) echo 'style="background-image:url(\'' . esc_url($bg) . '\')"'; ?>><span><?php echo esc_html(get_the_title($post_item)); ?></span></a>
<?php endforeach; ?>
</div></section>
<?php endif; ?>

<section>
<?php for ($i = 1; $i <= 4; $i++) : if (!df("q$i")) continue; ?>
	<details><summary><?php echo esc_html(df("q$i")); ?></summary><p><?php echo esc_html(df("a$i")); ?></p></details>
<?php endfor; ?>
	<div class="contact">
	<?php foreach (array('whatsapp' => 'واتساپ', 'telegram' => 'تلگرام', 'instagram' => 'اینستاگرام') as $k => $label) if (df($k)) echo '<a href="' . esc_url(df($k)) . '">' . esc_html($label) . '</a>';
	if (df('phone')) echo '<a href="' . esc_url('tel:' . df('phone')) . '">تماس مستقیم</a>'; ?>
	</div>
</section>
<?php get_footer();
