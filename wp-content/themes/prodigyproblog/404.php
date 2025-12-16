<?php

/**
 * @package prodigypro-blog-starter
 */

get_header();

?>


<style>
	.error-404 {
		padding: 40px 0;
		background: #fff;
	}

	.error-404 img {
		width: 100%;
	}

	.four_zero_four_bg {
		background-image: url('<?php echo get_template_directory_uri(); ?>/img/dribbble_1.gif');
		height: 400px;
		background-position: center;
		filter: hue-rotate(45deg);
	}

	.link_404 {
		color: #fff !important;
		padding: 10px 20px;
		background: #04b488;
		margin: 20px 0;
		display: inline-block;
	}

	.contant_box_404 {
		margin-top: -50px;
	}

	.four_zero_four_bg h1 {
		font-size: 80px;
	}

	.four_zero_four_bg h3 {
		font-size: 80px;
	}
</style>

<section class="error-404 not-found ">
	<div class="container">
		<div class="row justify-content-center">
			<div class="col-10">
				<div class="col-sm-offset-1  text-center">
					<div class="four_zero_four_bg">
						<h1 class="text-center text">404</h1>

					</div>

					<div class="contant_box_404">

						<h1 class="page-title"><?php esc_html_e('Look like you are lost', 'prodigypro-blog-starter'); ?></h1>

						<p><?php esc_html_e('It looks like nothing was found at this location. Maybe try a search?', 'prodigypro-blog-starter'); ?></p>
						<div class="py-2"><?php get_search_form(); ?></div>
						<a href="<?php echo esc_url(home_url('/')) ?>" class="link_404">Go to Home</a>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<?php
get_footer();
