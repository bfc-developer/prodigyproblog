<?php

/**
 * @package prodigypro-blog-starter
 */

?>

<form class="searchform input-group rounded-0" method="get" action="<?php echo esc_url(home_url('/')); ?>">
	<input type="text" name="s" class="form-control rounded-0" required placeholder="<?php _e('Search', 'prodigypro-blog-starter'); ?>" />
	<button type="submit" class="rounded-0 input-group-text btn btn-outline-secondary">
		Search
		<span class="visually-hidden-focusable">Search</span>
	</button>
</form>
