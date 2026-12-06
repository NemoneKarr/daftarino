<?php get_header(); ?>
<div class="content">
<?php if (have_posts()) : while (have_posts()) : the_post(); ?>
	<article class="panel" style="margin-bottom:14px">
	<?php
	if (is_singular()) {
		the_title('<h1>', '</h1>');
		the_post_thumbnail('large');
		the_content();
		wp_link_pages();
		if (comments_open() || get_comments_number()) {
			comments_template();
		}
	} else {
		the_title('<h2><a href="' . esc_url(get_permalink()) . '">', '</a></h2>');
		the_excerpt();
	}
	?>
	</article>
<?php endwhile; the_posts_pagination(); else : ?>
	<p>چیزی پیدا نشد.</p>
<?php endif; ?>
</div>
<?php get_footer();
