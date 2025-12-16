<?php
get_header();
?>
<style>
	.blog_breadcrum_title {
		background-image: url('<?php echo get_template_directory_uri(); ?>/img/blog-banner.png');
		width: 100%;
		height: 450px;
		background-repeat: no-repeat;
		background-size: cover;
	}


	@media (min-width:768px) and (max-width:1024px) {
		.blog_breadcrum_title {
			height: 430px;
		}
	}
	@media (min-width:320px) and (max-width:768px) {
		.blog_breadcrum_title {
			height: 340px;
		}
	}
</style>
<section class="blog_breadcrum_title">
	<div class="container py-md-5 py-4">
		<ul class="d-flex gap-1 px-0">
			<li><a href="#">Home</a></li>
			<li>/</li>
			<li>Blogs</li>
		</ul>
		<div class="row justify-content-between">
			<div class="col-6 align-self-center pt-2 mb-md-0 mb-3">
				<h1>Blogs</h1>
			</div>
			<div class="col-6 align-self-center text-md-end">
				<!-- <button class="rounded-pill subscribe_blogbtn px-3">Subscribe Now</button> -->
				<?php echo do_shortcode('[newsletter_popup_button]'); ?>
			</div>
		</div>
	</div>
	<!-- <div>
		<img src="<?php echo get_template_directory_uri(); ?>/img/blog-banner.png" alt="">
	</div> -->
</section>
<div class="container pb-4 prodigy_blog_area_setup">
	<?php if (have_posts()) : ?>
		<div class="row gy-4">
			<?php
			while (have_posts()) :
				the_post();
			?>
				<div class="col-12 col-sm-6 col-lg-4 mb-3 mt-0">
					<?php get_template_part('template-parts/content-excerpt'); ?>
				</div>
			<?php
			endwhile;
			?>
		</div>
	<?php
		bws_pagination();
	else :
		get_template_part('template-parts/content-none');
	endif; ?>
</div>

<?php

get_footer();
