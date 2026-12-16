<div class="sidebar">
<nav class="site-nav" aria-label="<?php esc_attr_e( 'Primary navigation', 'grayboy' ); ?>">
	<div class="shell">
		<a class="nav-home" href="<?php echo esc_url( home_url( '/' ) ); ?>"<?php echo is_front_page() ? ' aria-current="page"' : ''; ?>><?php esc_html_e( 'Home', 'grayboy' ); ?></a>
		<?php
		wp_nav_menu(
			array(
				'theme_location' => has_nav_menu( 'primary' ) ? 'primary' : 'top',
				'container'      => false,
				'depth'          => 2,
			)
		);
		?>

	</div>
</nav>
</div>
