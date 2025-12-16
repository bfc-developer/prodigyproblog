<?php $menu_locations = get_nav_menu_locations(); ?>
<header id="masthead" class="site-header bg-white shadow-sm" role="banner">
	<nav class="navbar navbar-expand-md d-none">
		<div class="container-xxl">

			<a class="navbar-brand fw-bold m-0 p-0 text-truncate" href="<?php echo esc_url(home_url('/')); ?>" title="<?php bloginfo('name'); ?> - <?php bloginfo('description'); ?>">
				<?php if (get_header_image()) : ?>
					<img src="<?php header_image(); ?>" height="<?php echo esc_attr(get_custom_header()->height); ?>" alt="<?php bloginfo('name'); ?> - <?php bloginfo('description'); ?>">
				<?php endif; ?>
				<?php if (!get_header_image()) : ?>
					<?php bloginfo('name'); ?>
				<?php endif; ?>
			</a>

			<?php if (isset($menu_locations['primary'])) { ?>
				<?php $nav_items = wp_get_nav_menu_items($menu_locations['primary']); ?>
				<?php if ($nav_items) { ?>
					<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#primary-nav" aria-controls="primary-nav" title="<?php echo esc_attr('Toggle Menu'); ?>" aria-expanded="false">
						<span class="navbar-toggler-icon"></span>
					</button>
				<?php } ?>

				<?php
				if ($nav_items) {
					$child_items  = array();
					// pull all child menu items into separate object
					foreach ($nav_items as $key => $item) {
						if ($item->menu_item_parent) {
							array_push($child_items, $item);
							unset($nav_items[$key]);
						}
					}
					// push child items into their parent item in the original object
					foreach ($nav_items as $item) {
						foreach ($child_items as $key => $child) {
							if ($child->menu_item_parent == $item->ID) {
								if (!$item->child_items) {
									$item->child_items = [];
								}
								array_push($item->child_items, $child);
								unset($child_items[$key]);
							}
						}
					}
				?>
					<div class="collapse navbar-collapse" id="primary-nav">
						<ul class="navbar-nav ms-auto">
							<?php foreach ($nav_items as $menu_item) {
								$current = ($menu_item->object_id == get_queried_object_id()) ? 'active' : '';
								if ($menu_item->child_items) { ?>
									<li class="nav-item dropdown"><a href="<?php echo esc_url($menu_item->url); ?>" class="nav-link dropdown-toggle <?php echo esc_attr($current); ?>" role="button" data-bs-toggle="dropdown" aria-expanded="false"><?php echo esc_html($menu_item->title); ?></a>
										<ul class="dropdown-menu dropdown-menu-end">
											<?php foreach ($menu_item->child_items as $item) {
												$currentChild = ($item->object_id == get_queried_object_id()) ? 'active' : ''; ?>
												<li><a class="dropdown-item <?php echo esc_attr($currentChild); ?>" href="<?php echo esc_url($item->url); ?>"><?php echo esc_html($item->title); ?></a></li>
											<?php } ?>
										</ul>
									</li>
								<?php } else { ?>
									<li class="nav-item"><a href="<?php echo esc_url($menu_item->url); ?>" class="nav-link <?php echo esc_attr($current); ?>"><?php echo esc_html($menu_item->title); ?></a></li>
								<?php } ?>
							<?php } ?>
						</ul>
					</div>
				<?php } ?>
			<?php } ?>


		</div>
	</nav>

	<nav class="navbar navbar-expand-lg bg-body-tertiary prodigypro-header position-sticky top-0 zindex-set">
		<div class="container-xxl px-md-5 px-2 mx-md-3 m-auto">
			<a class="navbar-brand" href="<?php echo esc_url(home_url('/')); ?>">
				<?php if (get_header_image()) : ?>
					<img class="headerlogo" src="<?php header_image(); ?>" alt="<?php bloginfo('name'); ?> - <?php bloginfo('description'); ?>">
				<?php endif; ?>
				<?php if (!get_header_image()) : ?>
					<?php bloginfo('name'); ?>
				<?php endif; ?>
			</a>

			<!-- Offcanvas Toggle Button -->
			<button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasNavbar-expand-lg" aria-controls="offcanvasNavbar-expand-lg">
				<span class="navbar-toggler-icon"></span>
			</button>

			<!-- Offcanvas Menu -->
			<div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasNavbar-expand-lg" aria-labelledby="offcanvasNavbarLabel-expand-lg">
				<div class="offcanvas-header">
					<h5 class="offcanvas-title" id="offcanvasNavbarLabel-expand-lg">Menu</h5>
					<button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
				</div>

				<div class="offcanvas-body">
					<ul class="navbar-nav me-auto my-2 my-lg-0 m-auto align-items-lg-center nav_active_hover">
						<li class="nav-item">
							<a class="nav-link " href="https://prodigypro.co.in/">Home</a>
						</li>
						<li class="nav-item">
							<a class="nav-link" href="https://prodigypro.co.in/features">Features</a>
						</li>
						<li class="nav-item">
							<a class="nav-link" href="https://prodigypro.co.in/mutual-funds">Mutual Funds</a>
						</li>
						<li class="nav-item">
							<a class="nav-link" href="https://prodigypro.co.in/financial-planning">Financial Planning</a>
						</li>
						<li class="nav-item">
							<a class="nav-link" href="https://prodigypro.co.in/Sif">SIF</a>
						</li>

						<!-- Custom Dropdown -->
						<li class="nav-item dropdown more_menu_wrapper position-relative">
							<a href="#" class="nav-link btn btn-link" id="moreMenuBtn">More ▾</a>

							<div class="custom_dropdown_menu shadow-lg" id="megaMenu">
								<a href="https://prodigypro.co.in/calculators" class="dropdown_item_custom">
									<h6>Financial Calculators</h6>
									<p>Know returns from SIP or plan a future goal</p>
								</a>
								<a href="<?php echo esc_url(home_url('/')); ?>" class="dropdown_item_custom">
									<h6 class="active">Blog</h6>
									<p>Latest articles & insights on investments</p>
								</a>
								<a href="https://prodigypro.co.in/mutual-funds" class="dropdown_item_custom">
									<h6>Invest In Mutual Funds</h6>
									<p>Grow your wealth with our trusted funds</p>
								</a>
							</div>
						</li>
						<!-- End Dropdown -->
					</ul>

					<div class="greenbtn align-self-center">
						<a href="https://app.prodigypro.co.in/">Login / Sign-up</a>
					</div>
				</div>
			</div>
		</div>
	</nav>
</header>

<script>
	// Toggle custom mega menu
	const moreMenuBtn = document.getElementById('moreMenuBtn');
	const megaMenu = document.getElementById('megaMenu');

	moreMenuBtn.addEventListener('click', function(e) {
		e.preventDefault();
		megaMenu.classList.toggle('show');
	});

	// Close menu when clicking outside
	document.addEventListener('click', function(event) {
		if (!moreMenuBtn.contains(event.target) && !megaMenu.contains(event.target)) {
			megaMenu.classList.remove('show');
		}
	});
</script>