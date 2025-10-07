<nav id="site-navigation" class="main-navigation" aria-label="Primary Menu">
	<?php
	if ( has_nav_menu( 'primary' ) ) {
		wp_nav_menu( array(
			'theme_location' => 'primary',
			'container'      => false,
			'menu_class'     => 'primary-menu clearfix',
			'fallback_cb'    => false, // Do not fall back to wp_page_menu().
		) );
	} elseif( is_user_logged_in() && current_user_can('manage_options') ) {
        ?>
        <div class="primary-menu clearfix">
            <ul>
                <li><a target="_blank" href="<?php echo esc_url( home_url( '/' ) ) . 'wp-admin/nav-menus.php'; ?>"><?php esc_html_e( 'Add Menu', 'inspiry-candor' ); ?></a></li>
            </ul>
        </div>
		<?php
	}
	?>
</nav><!-- .main-navigation -->