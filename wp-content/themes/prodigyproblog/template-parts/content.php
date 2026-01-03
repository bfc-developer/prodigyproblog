<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
	<header class="entry-header">
		<h1 class="entry-title default-max-width text-break prodigy-blog-titles"><?php the_title() ?></h1>
		<hr>
		<p class="mb-1 d-none"><?php the_tags(); ?></p>
		<p class="prodgyproblog-categoryname"><?php the_category(', '); ?></p>
		<!-- <?php if (has_post_thumbnail()): ?>
			<?php the_post_thumbnail('large', array('class' => 'w-100 h-auto rounded-3 mb-3 rounded-0 p-2')); ?>
		<?php endif; ?> -->
	</header>
	<div class="entry-content">
		<?php the_content(); ?>
	</div>

	<div class="p-3 bg-light bfc_share_btn_hide_1729 my-4">
		<?php prodigypro_social_share_buttons(); ?>
	</div>

	<footer class="entry-footer default-max-width">
		<?php wp_link_pages(); ?>
	</footer>
</article>