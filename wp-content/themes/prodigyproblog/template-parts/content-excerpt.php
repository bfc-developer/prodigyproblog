<article id="post-<?php the_ID(); ?>" <?php post_class('card h-100 bg-white overflow-hidden border-0 mb-lg-0 mb-2 prodigyPro_blog1729'); ?>>
	<?php if (has_post_thumbnail()): ?>
		<header class="entry-header">
			<a href="<?php the_permalink(); ?>" title="<?php esc_attr(the_title()); ?>">
				<?php the_post_thumbnail('thumbnail', array('class' => 'card-img-top h-auto rounded-0 p-2')); ?>
			</a>
		</header>
	<?php endif; ?>

	<div class="entry-content card-body prodigyproblog_card">
		<div class="prodgyproblog-categoryname mb-2"><?php the_category(); ?></div>
		<h3 class="card-title h5 mb-0">
			<a href="<?php the_permalink(); ?>" class="text-decoration-none blog_titles" title="<?php esc_attr(the_title()); ?>">
				<?php the_title(); ?>
			</a>
		</h3>
		<p class="mt-1">
			<?php echo get_the_content(); ?>
		</p>
	</div>
	<footer class="entry-footer card-footer border-0 pb-3 d-flex justify-content-between bg-white">
		<small class="d-inline-block text-truncate pe-3">
			<a class="readmore-blogprodigypro" href="<?php the_permalink(); ?>">
				Read More
			</a>
		</small>
		<small class="d-inline-block text-truncate"><?php echo get_the_date('j M, Y'); ?></small>
	</footer>
</article>