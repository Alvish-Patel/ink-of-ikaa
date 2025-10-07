<?php
if ( ! function_exists( 'inspiry_social_render' ) ) :
	function inspiry_social_render() {
		?>
		<nav id="social-navigation" class="social-navigation clearfix" aria-label="Social Links Menu">
			<ul class="social-links-menu clearfix">
				<?php
				if ( 'true' == get_theme_mod( 'inspiry_show_social_menu' ) ) :
					$sl_facebook = get_theme_mod( 'inspiry_facebook_url' );
					$sl_twitter = get_theme_mod( 'inspiry_twitter_url' );
					$sl_linkedin = get_theme_mod( 'inspiry_linkedin_url' );
					$sl_instagram = get_theme_mod( 'inspiry_instagram_url' );
					$sl_skype = get_theme_mod( 'inspiry_skype_username' );
					$sl_youtube = get_theme_mod( 'inspiry_youtube_url' );
					$sl_pinterest = get_theme_mod( 'inspiry_pinterest_url' );
					$sl_rss = get_theme_mod( 'inspiry_rss_url' );

					if ( ! empty( $sl_facebook ) ) :
                        ?>
						<li class="facebook">
							<a target="_blank" href="<?php echo esc_url( $sl_facebook ); ?>"><i class="fa fa-facebook"></i></a>
						</li>
					<?php
					endif;

					if ( ! empty( $sl_twitter ) ) :
                        ?>
						<li class="twitter">
							<a target="_blank" href="<?php echo esc_url( $sl_twitter ); ?>"><i class="fa fa-twitter"></i></a>
						</li>
					<?php
					endif;

					if ( ! empty( $sl_linkedin ) ) :
                        ?>
						<li class="linkedin">
							<a target="_blank" href="<?php echo esc_url( $sl_linkedin ); ?>"><i class="fa fa-linkedin"></i></a>
						</li>
					<?php
					endif;

					if ( ! empty( $sl_instagram ) ) :
                        ?>
						<li class="instagram">
							<a target="_blank" href="<?php echo esc_url( $sl_instagram ); ?>"><i class="fa fa-instagram"></i></a>
						</li>
					<?php
					endif;

					if ( ! empty( $sl_youtube ) ) :
                        ?>
						<li class="youtube">
							<a target="_blank" href="<?php echo esc_url( $sl_youtube ); ?>"><i class="fa fa-youtube-square"></i></a>
						</li>
					<?php
					endif;

					if ( ! empty( $sl_skype ) ) :
                        ?>
						<li class="skype">
							<a target="_blank" href="skype:<?php echo esc_attr( $sl_skype ); ?>?add"><i class="fa fa-skype"></i></a>
						</li>
					<?php
					endif;

					if ( ! empty( $sl_pinterest ) ) :
                        ?>
						<li class="pinterest">
							<a target="_blank" href="<?php echo esc_url( $sl_pinterest ); ?>"><i class="fa fa-pinterest"></i></a>
						</li>
					<?php
					endif;

					if ( ! empty( $sl_rss ) ) :
                        ?>
						<li class="rss">
							<a target="_blank" href="<?php echo esc_url( $sl_rss ); ?>"> <i class="fa fa-rss"></i></a>
						</li>
					<?php
					endif;
				endif;

				// Search Toggle and Slidable Sidebar Toggle Button.
				$inspiry_search_toggle    = get_theme_mod( 'inspiry_search_toggle' );
				$inspiry_slidable_sidebar = get_theme_mod( 'inspiry_slidable_sidebar' );

				if ( 'true' == $inspiry_search_toggle || 'true' == $inspiry_slidable_sidebar ) :
					if ( 'true' == $inspiry_search_toggle ) :
						?>
						<li class="hidden-xs hidden-sm"><a class="search-toggle" href="#"><i class="fa fa-search"></i></a></li>
					<?php
					endif;

					if ( 'true' == $inspiry_slidable_sidebar ) :
						if ( is_home() && 'two' != get_theme_mod( 'inspiry_blog_layout' ) || is_single() && 'two' != get_theme_mod( 'inspiry_post_layout' ) ) :
							?>
							<li><a class="show-slidable-sidebar" href="#"><i class="fa fa-navicon"></i></a></li>
						<?php
						endif;
					endif;
				endif; ?>
			</ul>
		</nav><!-- .social-navigation -->
		<?php
	}
endif;

/**
 * Customizer settings for Social Header
 */

if ( ! function_exists( 'inspiry_theme_customizer' ) ) :
	function inspiry_theme_customizer( WP_Customize_Manager $wp_customize ) {

		/* Social Icons */
		$wp_customize->add_setting( 'inspiry_show_social_menu', array(
			'default'           => 'true',
			'sanitize_callback' => 'inspiry_sanitize',
		) );
		$wp_customize->add_control( 'inspiry_show_social_menu', array(
			'label'   => esc_html__( 'Social Icons', 'candor-pack' ),
			'type'    => 'radio',
			'section' => 'inspiry_header_section',
			'choices' => array(
				'true'  => esc_html__( 'Show', 'candor-pack' ),
				'false' => esc_html__( 'Hide', 'candor-pack' ),
			)
		) );

		/* Facebook URL */
		$wp_customize->add_setting( 'inspiry_facebook_url', array(
			'sanitize_callback' => 'esc_url_raw',
		) );
		$wp_customize->add_control( 'inspiry_facebook_url', array(
			'label'           => esc_html__( 'Facebook URL', 'candor-pack' ),
			'type'            => 'url',
			'section'         => 'inspiry_header_section',
			'active_callback' => 'inspiry_is_social_icons_enabled',
		) );

		/* Twitter URL */
		$wp_customize->add_setting( 'inspiry_twitter_url', array(
			'sanitize_callback' => 'esc_url_raw',
		) );
		$wp_customize->add_control( 'inspiry_twitter_url', array(
			'label'           => esc_html__( 'Twitter URL', 'candor-pack' ),
			'type'            => 'url',
			'section'         => 'inspiry_header_section',
			'active_callback' => 'inspiry_is_social_icons_enabled',
		) );

		/* LinkedIn URL */
		$wp_customize->add_setting( 'inspiry_linkedin_url', array(
			'sanitize_callback' => 'esc_url_raw',
		) );
		$wp_customize->add_control( 'inspiry_linkedin_url', array(
			'label'           => esc_html__( 'LinkedIn URL', 'candor-pack' ),
			'type'            => 'url',
			'section'         => 'inspiry_header_section',
			'active_callback' => 'inspiry_is_social_icons_enabled',
		) );

		/* Instagram URL */
		$wp_customize->add_setting( 'inspiry_instagram_url', array(
			'sanitize_callback' => 'esc_url_raw',
		) );
		$wp_customize->add_control( 'inspiry_instagram_url', array(
			'label'           => esc_html__( 'Instagram URL', 'candor-pack' ),
			'type'            => 'url',
			'section'         => 'inspiry_header_section',
			'active_callback' => 'inspiry_is_social_icons_enabled',
		) );

		/* YouTube URL */
		$wp_customize->add_setting( 'inspiry_youtube_url', array(
			'sanitize_callback' => 'esc_url_raw',
		) );
		$wp_customize->add_control( 'inspiry_youtube_url', array(
			'label'           => esc_html__( 'YouTube URL', 'candor-pack' ),
			'type'            => 'url',
			'section'         => 'inspiry_header_section',
			'active_callback' => 'inspiry_is_social_icons_enabled',
		) );

		/* Skype Username */
		$wp_customize->add_setting( 'inspiry_skype_username', array(
			'sanitize_callback' => 'sanitize_text_field',
		) );
		$wp_customize->add_control( 'inspiry_skype_username', array(
			'label'           => esc_html__( 'Skype Username', 'candor-pack' ),
			'type'            => 'text',
			'section'         => 'inspiry_header_section',
			'active_callback' => 'inspiry_is_social_icons_enabled',
		) );

		/* Pinterest URL */
		$wp_customize->add_setting( 'inspiry_pinterest_url', array(
			'sanitize_callback' => 'esc_url_raw',
		) );
		$wp_customize->add_control( 'inspiry_pinterest_url', array(
			'label'           => esc_html__( 'Pinterest URL', 'candor-pack' ),
			'type'            => 'url',
			'section'         => 'inspiry_header_section',
			'active_callback' => 'inspiry_is_social_icons_enabled',
		) );

		/* RSS URL */
		$wp_customize->add_setting( 'inspiry_rss_url', array(
			'sanitize_callback' => 'esc_url_raw',
		) );
		$wp_customize->add_control( 'inspiry_rss_url', array(
			'label'           => esc_html__( 'RSS URL', 'candor-pack' ),
			'type'            => 'url',
			'section'         => 'inspiry_header_section',
			'active_callback' => 'inspiry_is_social_icons_enabled',
		) );
	}

	add_action( 'customize_register', 'inspiry_theme_customizer', 11 );
endif;


if ( ! function_exists( 'inspiry_theme_customizer_defaults' ) ) :
	/**
	 * Set default values for header settings
	 *
	 * @param WP_Customize_Manager $wp_customize
	 */
	function inspiry_theme_customizer_defaults( WP_Customize_Manager $wp_customize ) {
		$header_settings_ids = array(
			'inspiry_show_social_menu',
		);
		inspiry_initialize_defaults( $wp_customize, $header_settings_ids );
	}

	add_action( 'customize_save_after', 'inspiry_theme_customizer_defaults' );
endif;

if ( ! function_exists( 'inspiry_is_social_icons_enabled' ) ) :
	function inspiry_is_social_icons_enabled() {
		$inspiry_show_social_icons = get_theme_mod( 'inspiry_show_social_menu', 'true' );
		if ( 'true' == $inspiry_show_social_icons ) {
			return true;
		}

		return false;
	}
endif;