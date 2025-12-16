<?php
get_header();
?>
<div class="container py-4">
	<?php
	if (have_posts()) :
	?>
		<header class="page-header alignwide">
			<h1 class="page-title"><?php echo esc_html('Results for'); ?><span><?php echo esc_html(get_search_query()); ?></span></h1>
			<p class="search-result-count default-max-width lead fw-normal">
				<?php
				printf(
					esc_html(
						/* translators: %d: The number of search results. */
						_n(
							'We found %d result for your search.',
							'We found %d results for your search.',
							(int) $wp_query->found_posts,
							'prodigypro-blog-starter'
						)
					),
					(int) $wp_query->found_posts
				);
				?>
			</p>
		</header><!-- .page-header -->
		<div class="loop-container py-3">
			<div class="row">

				<?php
				while (have_posts()) :
					the_post();
				?>
					<div class="col-12 col-sm-6 col-lg-4 mb-3 mt-0">
						<?php
						get_template_part('template-parts/content-excerpt');
						?>
					</div>
				<?php
				endwhile;
				?>

			</div>
		</div>
	<?php
		the_posts_pagination();
	else :
		get_template_part('template-parts/content-none');
	endif;
	?>
</div>

<?php
get_footer();
