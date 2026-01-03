<?php

/**
 * @package Prodigypro Blog Starter
 */

get_header();
?>

<div class="container py-md-4 py-3">
	<div class="row">
		<div class="col-lg-8 col-12">
			<?php if (have_posts()) :
				while (have_posts()) :
					the_post();

					get_template_part('template-parts/content');

					// the_post_navigation();

					if (comments_open() || get_comments_number()) :
						comments_template();
					endif;
				endwhile;
			endif; ?>
		</div>
		<div class="col-lg-4 col-12">
			<?php get_template_part('sidebar'); ?>
		</div>
	</div>
</div>

<?php
get_footer();
