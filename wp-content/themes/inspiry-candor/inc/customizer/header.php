<?php
/**
 * Customizer settings for Header
 */

if ( ! function_exists( 'inspiry_header_customizer' ) ) :
	function inspiry_header_customizer( WP_Customize_Manager $wp_customize ) {

		/**
		 * Header Section
		 */
		$wp_customize->add_section( 'inspiry_header_section', array(
			'title'    => esc_html__( 'Header', 'inspiry-candor' ),
			'priority' => 22,
		) );

		/* header variation */
		$wp_customize->add_setting( 'inspiry_header_variation', array(
			'default'           => 'left-aligned-header',
			'sanitize_callback' => 'inspiry_sanitize',
		) );
		$wp_customize->add_control( 'inspiry_header_variation', array(
			'label'   => esc_html__( 'Header Layout Variation', 'inspiry-candor' ),
			'type'    => 'radio',
			'section' => 'inspiry_header_section',
			'choices' => array(
				'left-aligned-header'   => esc_html__( 'Logo or Site Title on Left', 'inspiry-candor' ),
				'center-aligned-header' => esc_html__( 'Logo or Site Title in Center', 'inspiry-candor' ),
			)
		) );

		/* Search Toggle Icon  */
		$wp_customize->add_setting( 'inspiry_search_toggle', array(
			'default'           => 'true',
			'sanitize_callback' => 'inspiry_sanitize',
		) );
		$wp_customize->add_control( 'inspiry_search_toggle', array(
			'label'   => esc_html__( 'Search Icon', 'inspiry-candor' ),
			'type'    => 'radio',
			'section' => 'inspiry_header_section',
			'choices' => array(
				'true'  => esc_html__( 'Show', 'inspiry-candor' ),
				'false' => esc_html__( 'Hide', 'inspiry-candor' ),
			),
		) );

		/* Slidable Sidebar Button */
		$wp_customize->add_setting( 'inspiry_slidable_sidebar', array(
			'default'           => 'true',
			'sanitize_callback' => 'inspiry_sanitize',
		) );
		$wp_customize->add_control( 'inspiry_slidable_sidebar', array(
			'label'           => esc_html__( 'Slidable Sidebar Icon', 'inspiry-candor' ),
			'description'     => esc_html__( 'It is not required for 2nd blog layout.', 'inspiry-candor' ),
			'type'            => 'radio',
			'section'         => 'inspiry_header_section',
			'choices'         => array(
				'true'  => esc_html__( 'Show', 'inspiry-candor' ),
				'false' => esc_html__( 'Hide', 'inspiry-candor' ),
			),
			'active_callback' => 'inspiry_is_slideable_sidebar_required',
		) );
	}

	add_action( 'customize_register', 'inspiry_header_customizer' );
endif;


if ( ! function_exists( 'inspiry_header_defaults' ) ) :
	/**
	 * Set default values for header settings
	 *
	 * @param WP_Customize_Manager $wp_customize
	 */
	function inspiry_header_defaults( WP_Customize_Manager $wp_customize ) {
		$header_settings_ids = array(
			'inspiry_header_variation',
			'inspiry_search_toggle',
			'inspiry_slidable_sidebar',
		);
		inspiry_initialize_defaults( $wp_customize, $header_settings_ids );
	}

	add_action( 'customize_save_after', 'inspiry_header_defaults' );
endif;


if ( ! function_exists( 'inspiry_is_slideable_sidebar_required' ) ) :
	/**
	 * Checks if slideable sidebar is required or not
	 * @return bool
	 */
	function inspiry_is_slideable_sidebar_required() {
		$inspiry_blog_variation = get_theme_mod( 'inspiry_blog_layout', 'one' );
		if ( 'two' != $inspiry_blog_variation ) {
			return true;
		}

		return false;
	}
endif;
