<?php
get_header();
$cats = taxonomy_exists('product_cat') ? get_terms(array('taxonomy' => 'product_cat', 'hide_empty' => true, 'number' => 12, 'parent' => 0)) : array();
if (is_wp_error($cats)) $cats = array();
$ids = function_exists('wc_get_product_ids_on_sale') ? wc_get_product_ids_on_sale() : array();
$sale = $ids ? df_products(array('include' => $ids), 8) : array();
$fa = function ($n) { return number_format_i18n($n); };
?>

<?php if ($cats) : ?>
<section class="row stories">
<?php foreach ($cats as $t) : $img = get_term_meta($t->term_id, 'thumbnail_id', true); ?>
	<a href="<?php echo esc_url(get_term_link($t)); ?>"><div class="c"><?php if ($img) echo wp_get_attachment_image($img, 'thumbnail'); ?></div><span><?php echo esc_html($t->name); ?></span><em><?php echo esc_html($fa($t->count)); ?> کالا</em></a>
<?php endforeach; ?>
</section>
<?php endif; ?>

<section>
	<div class="row slider" id="hero">
	<?php for ($i = 1; $i <= 4; $i++) : $title = df("slide{$i}_title"); if (!$title && $i > 1) continue; $img = df("slide{$i}_img"); ?>
		<div class="slide" <?php if ($img) echo 'style="background-image:url(\'' . esc_url($img) . '\')"'; ?>>
			<h2><?php echo esc_html($title ?: 'فروشگاه آنلاین لوازم‌التحریر'); ?></h2>
			<p><?php echo esc_html(df("slide{$i}_sub") ?: 'انواع چسب‌های فانتزی، قیچی و ابزار کاردستی'); ?></p>
			<a class="btn dark" href="<?php echo esc_url(df("slide{$i}_link") ?: home_url('/shop/')); ?>">مشاهده و خرید ‹</a>
		</div>
	<?php endfor; ?>
	</div>
	<div class="dots" data-for="hero"></div>
</section>

<?php if ($sale) : $end = df('sale_end'); $ts = $end ? date_create($end, wp_timezone()) : false; $live = $ts && $ts->getTimestamp() > time(); ?>
<section class="panel saleHead">
	<div class="head"><a class="btn" href="<?php echo esc_url(function_exists('wc_get_page_permalink') ? wc_get_page_permalink('shop') : '#'); ?>">مشاهده همه ←</a><h2>حراج لوازم‌التحریر <span class="flame">🔥</span></h2></div>
	<?php if ($live) : ?><div class="timer" data-end="<?php echo (int) $ts->getTimestamp(); ?>"><span>باقی‌مانده:</span><b data-u="s"></b>:<b data-u="m"></b>:<b data-u="h"></b></div><?php endif; ?>
</section>

<section class="deckSec">
	<div class="deck" id="deck">
	<?php foreach ($sale as $p) : ?>
		<div class="deckItem"><?php df_card($p); ?></div>
	<?php endforeach; ?>
	</div>
	<div class="deckNav"><button id="dPrev" aria-label="قبلی">›</button><span id="dCount"></span><button id="dNext" aria-label="بعدی">‹</button></div>
</section>

<section class="sale">
	<div class="head"><a class="chip light" href="<?php echo esc_url(function_exists('wc_get_page_permalink') ? wc_get_page_permalink('shop') : '#'); ?>">مشاهده همه ‹</a><h2>حراج لوازم‌التحریر</h2></div>
	<div class="row"><?php foreach ($sale as $p) df_card($p, 'white'); ?></div>
</section>
<?php endif; ?>

<?php $bundle = wp_parse_id_list(df('bundle')); $items = $bundle ? df_products(array('include' => $bundle), 8) : array();
if ($items) : $sum = 0; $reg = 0; foreach ($items as $p) { $sum += (float) $p->get_price(); $reg += (float) $p->get_regular_price(); } ?>
<section class="panel">
	<div class="head"><h2>🎁 پکیج پیشنهادی</h2></div>
	<div class="thumbs"><?php foreach ($items as $p) echo '<a href="' . esc_url($p->get_permalink()) . '">' . $p->get_image('thumbnail') . '</a>'; ?></div>
	<div class="bundleInfo">
		<span class="chip"><?php echo esc_html($fa(count($items))); ?> محصول در پکیج</span>
		<?php if ($reg > $sum) : ?><span class="chip ok">سود پکیج: <?php echo esc_html($fa($reg - $sum)); ?> تومان</span><?php endif; ?>
		<div class="total">جمع پکیج: <b><?php echo esc_html($fa($sum)); ?> تومان</b></div>
	</div>
	<form method="post"><?php wp_nonce_field('df_bundle', '_df'); ?><button class="btn" name="df_bundle" value="1">افزودن پکیج به سبد 🛍</button></form>
</section>
<?php endif; ?>

<?php if ($cats) : ?>
<section>
	<div class="title"><i>///</i><h2>دسته‌های تحریر</h2><i>///</i></div>
	<div class="row">
	<?php foreach (array_slice($cats, 0, 6) as $t) : $pp = df_products(array('category' => array($t->slug)), 6); ?>
		<div class="panel cats"><div class="head"><a class="add" href="<?php echo esc_url(get_term_link($t)); ?>">‹</a><div><h2><?php echo esc_html($t->name); ?></h2><small>محصولات پیشنهادی از دسته</small></div></div>
		<div class="mini"><?php foreach ($pp as $p) df_card($p); ?></div></div>
	<?php endforeach; ?>
	</div>
</section>

<section class="collection">
	<small class="eyebrow">● کالکشن منتخب</small>
	<h2><?php echo esc_html($cats[0]->name); ?></h2>
	<div class="row seg"><?php foreach (array_slice($cats, 0, 4) as $n => $t) : ?><button class="chip<?php echo $n ? '' : ' on'; ?>" data-tab="c<?php echo (int) $t->term_id; ?>" data-grp="col"><?php echo esc_html($t->name); ?></button><?php endforeach; ?></div>
	<?php foreach (array_slice($cats, 0, 4) as $n => $t) : ?><div class="pane" data-grp="col" id="c<?php echo (int) $t->term_id; ?>" <?php if ($n) echo 'hidden'; ?>><?php df_row(df_products(array('category' => array($t->slug)), 8)); ?></div><?php endforeach; ?>
</section>
<?php endif; ?>

<?php $orbit = df_products(array('orderby' => 'date', 'order' => 'DESC'), 6); if (count($orbit) > 1) : ?>
<section class="panel orbitBox">
	<div class="head"><h2>چیدمان میز و ژورنال</h2></div>
	<div class="orbit" id="orbit">
		<div class="ring"></div>
		<?php foreach ($orbit as $n => $p) : ?>
		<button class="sat" data-i="<?php echo (int) $n; ?>" data-name="<?php echo esc_attr($p->get_name()); ?>" data-link="<?php echo esc_url($p->get_permalink()); ?>" data-price="<?php echo esc_attr(wp_strip_all_tags(wc_price($p->get_price()))); ?>"><?php echo $p->get_image('thumbnail'); ?></button>
		<?php endforeach; ?>
		<a class="core" href="#"><span class="off"></span></a>
	</div>
	<div class="orbitInfo"><h3 id="oName"></h3><div class="foot"><a class="chip" id="oLink" href="#">← مشاهده</a><b id="oPrice"></b></div></div>
</section>
<?php endif; ?>

<?php
$q = new WP_Query(array('post_type' => 'product', 'posts_per_page' => 6, 'meta_key' => 'total_sales', 'orderby' => 'meta_value_num', 'order' => 'DESC', 'fields' => 'ids'));
$best = function_exists('wc_get_product') ? array_filter(array_map('wc_get_product', $q->posts)) : array();
if ($best) : ?>
<section>
	<div class="head"><span class="ico sm">☺</span><div><h2>محبوب‌ترین لوازم تحریر</h2><small>پرفروش‌ترین‌ها بر اساس خرید مشتریان</small></div></div>
	<div class="list">
	<?php $n = 0; foreach ($best as $p) : ?>
		<a class="item" href="<?php echo esc_url($p->get_permalink()); ?>"><b><?php echo esc_html($fa(++$n)); ?></b><span><small><?php echo esc_html(wp_strip_all_tags(wc_get_product_category_list($p->get_id(), '، '))); ?></small><?php echo esc_html($p->get_name()); ?></span><?php echo $p->get_image('thumbnail'); ?></a>
	<?php endforeach; ?>
	</div>
</section>
<?php endif; ?>

<section class="grid">
<?php foreach (array(array('🚚', 'سریع', 'ارسال سریع به سراسر کشور', 'بسته‌بندی ایمن و ارسال روزانه به تمام شهرها'), array('🛡️', 'تضمین‌شده', 'ضمانت ۱۰۰٪ اصالت کالا', 'تمامی محصولات با گارانتی اصالت و سلامت ارائه می‌شوند'), array('🔒', 'امن', 'پرداخت امن و مطمئن', 'اتصال مستقیم به درگاه‌های بانکی معتبر'), array('🎧', 'پاسخگو', 'پشتیبانی و مشاوره خرید', 'همراهی سریع پیش و پس از ثبت سفارش')) as $k => $f) : ?>
	<div class="feature f<?php echo (int) $k; ?>"><div class="top2"><span class="ico sm"><?php echo $f[0]; ?></span><span class="chip"><?php echo esc_html($f[1]); ?></span></div><h3><?php echo esc_html($f[2]); ?></h3><p><?php echo esc_html($f[3]); ?></p></div>
<?php endforeach; ?>
</section>

<?php if (df('st1') || df('st2') || df('st3')) : ?>
<section class="panel stats">
	<div><i>🛒</i><b><?php echo esc_html(df('st3')); ?></b><span>تنوع کالای فعال</span></div>
	<div><i>🛍</i><b><?php echo esc_html(df('st2')); ?></b><span>سفارش ارسال‌شده</span></div>
	<div><i>★</i><b><?php echo esc_html(df('st1')); ?></b><span>رضایت خریداران</span></div>
	<p class="status"><i class="live"></i> پردازش سفارش‌ها و پشتیبانی آنلاین فعال است</p>
</section>
<?php endif; ?>

<?php $reviews = get_comments(array('post_type' => 'product', 'status' => 'approve', 'number' => 8, 'type' => 'review')); if ($reviews) : ?>
<section>
	<div class="panel head"><div><h2>نظرات و تجربه خریداران دفتری</h2><small><?php echo esc_html($fa(count($reviews))); ?> دیدگاه ثبت‌شده</small></div><?php if (df('rating')) : ?><span class="chip gold">★★★★★ <?php echo esc_html(df('rating')); ?></span><?php endif; ?></div>
	<div class="row slider" id="rev">
	<?php foreach ($reviews as $r) : $s = max(0, min(5, (int) get_comment_meta($r->comment_ID, 'rating', true))); $v = wc_review_is_from_verified_owner($r->comment_ID); ?>
		<div class="panel review"><div class="who"><span class="av"><?php echo esc_html(mb_substr($r->comment_author, 0, 1)); ?></span><div><b><?php echo esc_html($r->comment_author); ?></b><small><?php echo esc_html(human_time_diff(strtotime($r->comment_date_gmt), time())); ?> پیش</small></div></div>
		<?php if ($v) : ?><span class="chip ok">✔ خرید تاییدشده</span><?php endif; ?><div class="stars"><?php echo str_repeat('★', $s); ?></div><p><?php echo esc_html(wp_trim_words($r->comment_content, 28)); ?></p></div>
	<?php endforeach; ?>
	</div>
	<div class="dots" data-for="rev"></div>
</section>
<?php endif; ?>

<?php $posts = get_posts(array('numberposts' => 6)); if ($posts) : ?>
<section>
	<div class="head"><a class="btn" href="<?php echo esc_url(get_permalink(get_option('page_for_posts')) ?: home_url('/')); ?>">مشاهده همه ‹</a><h2><span class="pu">آموزش</span> برنامه‌ریزی و ژورنال</h2></div>
	<div class="row">
	<?php foreach ($posts as $post_item) : $bg = get_the_post_thumbnail_url($post_item, 'medium_large'); ?>
		<a class="post" href="<?php echo esc_url(get_permalink($post_item)); ?>" <?php if ($bg) echo 'style="background-image:url(\'' . esc_url($bg) . '\')"'; ?>><span><?php echo esc_html(get_the_title($post_item)); ?><small><?php echo esc_html(get_the_date('', $post_item)); ?></small></span></a>
	<?php endforeach; ?>
	</div>
</section>
<?php endif; ?>

<section class="faq">
	<div class="head"><h2>❓ سوالات متداول</h2></div>
	<form class="search" onsubmit="return false"><input id="faqQ" placeholder="جستجوی سریع در سوالات..."><span>🔍</span></form>
	<?php for ($i = 1; $i <= 6; $i++) : if (!df("q$i")) continue; ?>
		<details class="qa"><summary><?php echo esc_html(df("q$i")); ?></summary><p><?php echo esc_html(df("a$i")); ?></p></details>
	<?php endfor; ?>
	<div class="panel ask"><b><i class="live"></i> جواب سوالت رو پیدا نکردی؟ همین الان بپرس:</b>
	<?php if (df('hours')) : ?><small><?php echo esc_html(df('hours')); ?></small><?php endif; ?>
	<div class="contact">
	<?php foreach (array('telegram' => array('تلگرام', 'tg'), 'whatsapp' => array('واتساپ', 'wa'), 'instagram' => array('اینستاگرام', 'ig')) as $k => $l) if (df($k)) echo '<a class="' . esc_attr($l[1]) . '" href="' . esc_url(df($k)) . '">' . esc_html($l[0]) . '</a>';
	if (df('phone')) echo '<a class="ph" href="' . esc_url('tel:' . df('phone')) . '">تماس مستقیم</a>'; ?>
	</div></div>
</section>

<?php if (df('seo_text')) : ?>
<section class="panel seo"><h2><?php echo esc_html(df('seo_title')); ?></h2><div class="clamp"><p><?php echo esc_html(df('seo_text')); ?></p></div><button class="more" id="seoMore">⌄ مشاهده بیشتر</button></section>
<?php endif; ?>
<?php get_footer();
