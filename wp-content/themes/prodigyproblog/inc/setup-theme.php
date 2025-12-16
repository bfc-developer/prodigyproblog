<?php

if (!defined('ABSPATH')) {
	exit;
}


function prodigypro_blog_starter_widger_render()
{ ?>
	<h3><strong><?php esc_html_e('Theme Overwrite Warning', 'prodigypro-blog-starter'); ?></strong></h3>
	<p>
		<?php esc_html_e('Please do not directly make changes to code of this theme. You can customise with a plugin or by creating a child theme, otherwise your changes will be overwritten when theme updates.', 'prodigypro-blog-starter'); ?><br />
		<?php esc_html_e('Contact for tech support:', 'prodigypro-blog-starter'); ?> <a href="<?php esc_attr_e('mailto:customersupport@prodigypro.com', 'prodigypro-blog-starter'); ?>"><?php esc_html_e('customersupport@prodigypro.com', 'prodigypro-blog-starter'); ?></a>
	</p>
<?php }
add_action('wp_dashboard_setup', 'prodigypro_blog_starter_dashboard_notice');
function prodigypro_blog_starter_dashboard_notice()
{
	wp_add_dashboard_widget('prodigypro_blog_starter_widget', 'prodigypro blog starter Theme', 'prodigypro_blog_starter_widger_render');
}

if (!function_exists('prodigypro_blog_starter_setup')) {
	function prodigypro_blog_starter_setup()
	{
		add_theme_support('automatic-feed-links');
		add_theme_support('custom-background', array(
			'default-color' => 'ffffff',
		));
		add_theme_support('custom-header', array(
			'height' => '40',
			'flex-height' => true,
			'width' => '140',
			'flex-width' => true,
			'uploads' => true,
			'header-text' => true,
		));
		add_theme_support(
			'custom-logo',
			array(
				'height' => 100,
				'weight' => 100,
				'flex-height' => true,
				'flex-weight' => true,
			)
		);
		add_theme_support('customize-selective-refresh-widgets');
		add_theme_support(
			'html5',
			array(
				'search-form',
				'comment-form',
				'comment-list',
				'gallery',
				'caption',
				'style',
				'script',
				'navigation-widgets'
			)
		);
		add_theme_support('post-thumbnails');
		add_theme_support('title-tag');

		register_nav_menus(array(
			'primary' => __('Primary', 'prodigypro-blog-starter'),
		));

		// Set the content width in pixels, based on the theme's design and stylesheet
		// Priority 0 to make it available to lower priority callbacks.
		if (!isset($content_width)) {
			$content_width = 900;
		}
		function prodigypro_blog_starter_content_width()
		{
			$GLOBALS['content-width'] = apply_filters('prodigypro_blog_starter_content_width', 1400);
		}
		add_action('after_setup_theme', 'prodigypro_blog_starter_content_width', 0);

		/**
		 * Make theme available for translation.
		 * Translations can be filed in the /languages/ directory.
		 * If you're building a theme based on prodigypro-blog-starter, use a find and replace
		 * to change 'prodigypro-blog-starter' to the name of your theme in all the template files.
		 */
		load_theme_textdomain('prodigypro-blog-starter', get_template_directory() . '/languages');
	}
}
add_action('after_setup_theme', 'prodigypro_blog_starter_setup');



function prodigypro_blog_starter_enqueue_scripts()
{
	$tpl_dir = get_template_directory();
	$tpl_dir_uri = get_template_directory_uri();

	// Bootstrap Style
	$path = '/css/bootstrap.min.css';
	if (file_exists($tpl_dir . '' . $path)) {
		wp_register_style('bws-bootstrap-style', $tpl_dir_uri . '' . $path, array(), filemtime($tpl_dir . '' . $path));
	}

	// Bootstrap Bundle Script with PopperJS
	$path = '/js/bootstrap.bundle.min.js';
	if (file_exists($tpl_dir . '' . $path)) {
		wp_register_script('bws-bootstrap-script', $tpl_dir_uri . '' . $path, array(), filemtime($tpl_dir . '' . $path), true);
	}

	// Main Style
	$path = '/css/main.css';
	if (file_exists($tpl_dir . '' . $path)) {
		wp_register_style('bws-main-style', $tpl_dir_uri . '' . $path, array('bws-bootstrap-style'), filemtime($tpl_dir . '' . $path));
	}

	// Main Script
	$path = '/js/main.js';
	if (file_exists($tpl_dir . '' . $path)) {
		wp_register_script('bws-main-script', $tpl_dir_uri . '' . $path, array('bws-bootstrap-script'), filemtime($tpl_dir . '' . $path), true);
	}

	wp_enqueue_style('bws-bootstrap-style');
	wp_enqueue_script('bws-bootstrap-script');
	wp_enqueue_style('bws-main-style');
	wp_enqueue_script('bws-main-script');
}
add_action('wp_enqueue_scripts', 'prodigypro_blog_starter_enqueue_scripts');



function prodigypro_blog_starter_preload($hints, $relation_type)
{
	if ('preconnect' === $relation_type) {
		// Google fonts CDN
		$hints[] = [
			'href'        => 'https://fonts.googleapis.com',
		];
		$hints[] = [
			'href'        => 'https://fonts.gstatic.com',
			'crossorigin' => 'anonymous',
		];
	}
	return $hints;
}
add_filter('wp_resource_hints', 'prodigypro_blog_starter_preload', 10, 2);


// Add a pingback url auto-discovery header for single posts, pages, or attachments
function prodigypro_blog_starter_pingback_header()
{
	if (is_singular() && pings_open()) {
		echo '<link rel="pingback" href="', esc_url(get_bloginfo('pingback_url')), '" />';
	}
}
add_action('wp_head', 'prodigypro_blog_starter_pingback_header');



function prodigypro_blog_starter_widgets_init()
{
	register_sidebar(
		array(
			'name' => __('Footer Widgets', 'prodigypro-blog-starter'),
			'id' => 'sidebar-1',
			'description' => __('Add widgets here', 'prodigypro-blog-starter'),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget' => '</section>',
			'before_title' => '<h3 class="h4 widget-title mb-0 pb-2">',
			'after_title' => '</h3>',
		)
	);
}
add_action('widgets_init', 'prodigypro_blog_starter_widgets_init');



// Admin Login form section  

function add_custom_logo()
{

?>
	<style type="text/css">
		.login-action-login {
			background-color: #e7f5fd !important;
		}

		#login h1 a,
		.login h1 a {
			background-image: url('<?php echo get_template_directory_uri(); ?>/img/headerlogo.png');
			/* height: 65px; */
			width: 280px;
			background-size: contain;
			background-position: center center;
			background-repeat: no-repeat;
			/* padding-bottom: 30px; */
		}

		.wp-core-ui .button-primary {
			background: #ffff !important;
			color: #000 !important;
		}

		.wp-core-ui .button-primary:hover {
			background: #000 !important;
			color: #fff !important;
			transition: 0.8s;
		}

		#loginform,
		#registerform {
			background: #011EFE !important;
			color: #ffff !important;
			/* border-radius: 10px; */
		}

		#backtoblog {
			padding: 10px !important;
			width: fit-content;
			margin: 0 auto !important;
			margin-top: 14px !important;
			margin-bottom: 25px !important;
			background: #011EFE;
			border-radius: 25px;
		}

		#backtoblog a {
			color: #ffff !important;
		}

		.login form {
			background: #011EFE !important;
		}

		.login label {
			color: #fff !important;
		}
	</style>
<?php
}
add_action('login_enqueue_scripts', 'add_custom_logo', 99);

function my_login_logo_url()
{
	return home_url();
}
add_filter('login_headerurl', 'my_login_logo_url');

//  login logo style end 




// Share icone function 


add_action('wp_enqueue_scripts', 'theme_defaul_genericons');
function theme_defaul_genericons()
{
	wp_enqueue_style('theme-genericons-bfc', 'https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css');
}



function prodigypro_social_share_buttons()
{
	$services = array(
		'whatsapp' => array(
			'url'  => 'https://wa.me/?text=%1$s',
			'text' => esc_attr(__('Share on whatsapp.', 'prodigypro')),
			'icon' => '<snap class="whatsapp share-prodigy-blog"><i class="bi bi-whatsapp"></i></snap>'
		),
		'facebook' => array(
			'url'  => 'https://www.facebook.com/sharer.php?u=%1$s',
			'text' => esc_attr(__('Share on Facebook.', 'prodigypro')),
			'icon' => '<snap class="facebook share-prodigy-blog"><i class="bi bi-facebook"></i></snap>'
		),
		'twitter' => array(
			'url'  => 'http://twitter.com/?status=%1$s%%20-%%20%2$s',
			'text' => esc_attr(__('Tweet this post!', 'prodigypro')),
			'icon' => '<snap class="twitter share-prodigy-blog"><i class="bi bi-twitter-x"></i></snap>'
		),
		'googleplus' => array(
			'url'  => 'https://plus.google.com/share?url=%1$s',
			'text' => esc_attr(__('Google+1.', 'prodigypro')),
			'icon' => '<snap class="googleplus share-prodigy-blog"><i class="bi bi-google"></i></snap>'
		),
		'linkedin' => array(
			'url'  => 'https://www.linkedin.com/shareArticle?mini=true&url=%1$s&amp;title=%2$s&amp;summary=%3$s&amp;source=%4$s',
			'text' => esc_attr(__('linkedin.', 'prodigypro')),
			'icon' => '<snap class="linkedin share-prodigy-blog"><i class="bi bi-linkedin"></i></snap>'
		),
		'gmail' => array(
			'url'  => 'https://mail.google.com/mail/?view=cm&amp;fs=1&amp;to&amp;su=%1$s&amp;t=%2$s',
			'text' => esc_attr(__('Share with Gmail', 'prodigypro')),
			'icon' => '<snap class="gmail share-prodigy-blog"><i class="bi bi-envelope-at-fill"></i></snap>'
		)
	);

	$title    = the_title_attribute(array('echo' => FALSE));
	$url      = urlencode(get_permalink());
	$summary  = the_excerpt();
	$source   = '';

	print '<h4 class="mb-3">' . __('Share this post with others', 'prodigypro') . '</h4>';

	echo '<div class="socialgenericons service">';

	foreach ($services as $name  => $service) {
		$href = sprintf($service['url'], $url, urlencode($title), urlencode($summary), urlencode($source));
		$genericon = $service['icon'];

		printf(
			'<a href="%1$s" title="%2$s" alt="%2$s" target="_blank">%3$s</a>',
			$href,
			$service['text'],
			$genericon
		);
	}

	echo '</div>';
}
