<?php
/**
 * Plugin Name: Candor Pack
 * Plugin URI: https://themeforest.net/item/candor-responsive-wordpress-blog-theme/16227135
 * Description: Provides widgets, shortcodes and other plugin territory functionality for candor theme.
 * Version: 1.0.2
 * Author: Inspiry Themes
 * Author URI: https://inspirythemes.com
 * Text Domain: candor-pack
 * Domain Path: /languages
 */

/**
 * Load plugin textdomain.
 */
function cp_load_text_domain(){
	load_plugin_textdomain( 'candor-pack', false, dirname( plugin_basename( __FILE__ ) ) . '/languages' );
}
add_action('plugins_loaded','cp_load_text_domain');

/**
 * The core plugin widgets
 */
require plugin_dir_path( __FILE__ ) . 'widgets/author_profile_widget.php';
require plugin_dir_path( __FILE__ ) . 'widgets/recent_posts_widget.php';
require plugin_dir_path( __FILE__ ) . 'widgets/top_posts_widget.php';

/**
 * Social Icons
 */
require plugin_dir_path( __FILE__ ) . 'social-networks.php';

if ( ! function_exists( 'inspiry_social_sharing_buttons' ) ) {
	/**
	 * Output social sharing buttons
	 *
	 * @since 1.0.0
	 *
	 * @param null|string $title
	 *
	 * @return string
	 */
	function inspiry_social_sharing_buttons( $title = null ) {

		global $post;

		// Holds HTML structure of social sharing buttons
		$inspiry_html = '';

		// Get current page URL
		$inspiry_URL = get_permalink();

		// Get current page title
		$inspiry_title = str_replace( ' ', '%20', get_the_title() );

		// Get Post Thumbnail for pinterest
		$inspiry_thumbnail = wp_get_attachment_image_src( get_post_thumbnail_id( $post->ID ), 'full' );

		// Social Sharing Links data array
		$social_sharing_links = array(
			'facebook'    => array(
				'icon'          => '<i class="fa fa-facebook"></i>',
				'url'           => 'https://www.facebook.com/sharer/sharer.php?u=' . $inspiry_URL,
				'new_window'    => true,
				'window_width'  => 600,
				'window_height' => 300,
			),
			'twitter'     => array(
				'icon'          => '<i class="fa fa-twitter"></i>',
				'url'           => 'https://twitter.com/intent/tweet?text=' . esc_html( $inspiry_title ) . '&amp;url=' . $inspiry_URL,
				'new_window'    => true,
				'window_width'  => 600,
				'window_height' => 300,
			),
			'pinterest'   => array(
				'icon'          => '<i class="fa fa-pinterest"></i>',
				'url'           => 'https://pinterest.com/pin/create/button/?url=' . $inspiry_URL . '&amp;media=' . $inspiry_thumbnail[0] . '&amp;description=' . esc_html( $inspiry_title ),
				'new_window'    => true,
				'window_width'  => 600,
				'window_height' => 600,
			),
			'mail'        => array(
				'icon'       => '<i class="fa fa-envelope"></i>',
				'url'        => 'mailto:?body=' . $inspiry_URL,
				'new_window' => false,
			),
		);

		$title = $title ? $title : esc_html__( 'Share', 'candor-pack' );

		$inspiry_html .= '<div class="inspiry-post-share">';
		$inspiry_html .= '<h3 class="inspiry-post-share-title">' . $title . '</h3>';
		$inspiry_html .= '<div class="inspiry-post-share-links">';

		foreach ( $social_sharing_links as $social_media_title => $social_sharing_data ) {

			$icon                    = $social_sharing_data['icon'];
			$url                     = $social_sharing_data['url'];
			$new_window              = $social_sharing_data['new_window'];
			$open_in_separate_window = '';

			if ( $new_window ) {
				$window_width            = $social_sharing_data['window_width'];
				$window_height           = $social_sharing_data['window_height'];
				$open_in_separate_window = sprintf( 'onclick="window.open(this.href, \'%s\', \'width=%d,height=%d\'); return false;"', $social_media_title, $window_width, $window_height );
			}

			$inspiry_html .= sprintf( '<a rel="nofollow" href="%s" ' . $open_in_separate_window . '" title="Share on %s">%s</a>', $url, $social_media_title, $icon );
		}

		$inspiry_html .= '</div>';
		$inspiry_html .= '</div>';

		return $inspiry_html;
	}
}

if ( ! function_exists( 'inspiry_user_social_profiles' ) ) {
	/**
	 * Adds user social profiles to contact info.
	 *
	 * @since 1.0.0
	 *
	 * @param array $user_contact
	 *
	 * @return array Array of contact methods with theme additions.
	 */
	function inspiry_user_social_profiles( $user_contact ) {
		$user_contact['inspiry_facebook_url']   = esc_html__( 'Facebook URL', 'candor-pack' );
		$user_contact['inspiry_twitter_url']    = esc_html__( 'Twitter URL', 'candor-pack' );
		$user_contact['inspiry_linkedin_url']   = esc_html__( 'LinkedIn URL', 'candor-pack' );
		$user_contact['inspiry_instagram_url']  = esc_html__( 'Instagram URL', 'candor-pack' );
		$user_contact['inspiry_skype_username'] = esc_html__( 'Skype Username', 'candor-pack' );
		$user_contact['inspiry_youtube_url']    = esc_html__( 'Youtube URL', 'candor-pack' );
		$user_contact['inspiry_pinterest_url']  = esc_html__( 'Pinterest URL', 'candor-pack' );

		return $user_contact;
	}
}
add_filter( 'user_contactmethods', 'inspiry_user_social_profiles' );

if ( ! function_exists( 'inspiry_author_social_profiles' ) ) {

	function inspiry_author_social_profiles() {
		global $post;
		$user_link_facebook  = esc_url( get_the_author_meta( 'inspiry_facebook_url', $post->post_author ) );
		$user_link_twitter   = esc_url( get_the_author_meta( 'inspiry_twitter_url', $post->post_author ) );
		$user_link_linkedin  = esc_url( get_the_author_meta( 'inspiry_linkedin_url', $post->post_author ) );
		$user_link_instagram = esc_url( get_the_author_meta( 'inspiry_instagram_url', $post->post_author ) );
		$user_link_skype     = esc_url( get_the_author_meta( 'inspiry_skype_username', $post->post_author ) );
		$user_link_youtube   = esc_url( get_the_author_meta( 'inspiry_youtube_url', $post->post_author ) );
		$user_link_pinterest = esc_url( get_the_author_meta( 'inspiry_pinterest_url', $post->post_author ) );

		if ( ! empty( $user_link_facebook ) || ! empty( $user_link_twitter ) || ! empty( $user_link_linkedin ) || ! empty( $user_link_instagram )
		     || ! empty( $user_link_skype ) || ! empty( $user_link_youtube ) || ! empty( $user_link_pinterest )
		) :
			?>
            <div class="social-networks">
				<?php
				if ( ! empty( $user_link_facebook ) ) :
					?>
                    <a class="facebook" target="_blank" href="<?php echo esc_url( $user_link_facebook ); ?>"><i
                                class="fa fa-facebook"></i></a>
					<?php
				endif;

				if ( ! empty( $user_link_twitter ) ) :
					?>
                    <a class="twitter" target="_blank" href="<?php echo esc_url( $user_link_twitter ); ?>"><i
                                class="fa fa-twitter"></i></a>
					<?php
				endif;

				if ( ! empty( $user_link_linkedin ) ) :
					?>
                    <a class="linkedin" target="_blank" href="<?php echo esc_url( $user_link_linkedin ); ?>"><i
                                class="fa fa-linkedin"></i></a>
					<?php
				endif;

				if ( ! empty( $user_link_instagram ) ) :
					?>
                    <a class="instagram" target="_blank" href="<?php echo esc_url( $user_link_instagram ); ?>"><i
                                class="fa fa-instagram"></i></a>
					<?php
				endif;

				if ( ! empty( $user_link_youtube ) ) :
					?>
                    <a class="youtube" target="_blank" href="<?php echo esc_url( $user_link_youtube ); ?>"><i
                                class="fa fa-youtube"></i></a>
					<?php
				endif;

				if ( ! empty( $user_link_skype ) ) :
					?>
                    <a class="skype" target="_blank" href="skype:<?php echo esc_attr( $user_link_skype ); ?>?add"><i
                                class="fa fa-skype"></i></a>
					<?php
				endif;

				if ( ! empty( $user_link_pinterest ) ) :
					?>
                    <a class="pinterest" target="_blank" href="<?php echo esc_url( $user_link_pinterest ); ?>"><i
                                class="fa fa-pinterest"></i></a>
					<?php
				endif;
				?>
            </div>
		<?php endif;
	}
}

if ( ! function_exists( 'inspiry_log' ) ) {
	/**
	 * Log a given message to wp-content/debug.log file, if debug is enabled from wp-config.php file
	 *
	 * @param $message
	 */
	function inspiry_log( $message ) {
		if ( WP_DEBUG === true ) {
			if ( is_array( $message ) || is_object( $message ) ) {
				error_log( print_r( $message, true ) );
			} else {
				error_log( $message );
			}
		}
	}
}

/**
 * Columns
 */
/* columns wrapper */
if ( ! function_exists( 'inspiry_columns' ) ) :
	function inspiry_columns( $atts, $content = null ) {
		return '<div class="row">' . do_shortcode( $content ) . '</div>';
	}

	add_shortcode( 'inspiry_columns', 'inspiry_columns' );
endif;

/* single column*/
if ( ! function_exists( 'inspiry_single_column' ) ) :
	function inspiry_single_column( $atts, $content = null ) {
		return '<div class="col-lg-12 col-md-12 col-sm-12">' . do_shortcode( $content ) . '</div>';
	}

	add_shortcode( 'inspiry_single_column', 'inspiry_single_column' );
endif;

/* one half */
if ( ! function_exists( 'inspiry_two_column' ) ) :
	function inspiry_two_column( $atts, $content = null ) {
		return '<div class="col-lg-6 col-md-6 col-sm-6">' . do_shortcode( $content ) . '</div>';
	}

	add_shortcode( 'inspiry_two_column', 'inspiry_two_column' );
endif;

/* one third */
if ( ! function_exists( 'inspiry_one_third' ) ) :
	function inspiry_one_third( $atts, $content = null ) {
		return '<div class="col-lg-4 col-md-4 col-sm-4">' . do_shortcode( $content ) . '</div>';
	}

	add_shortcode( 'inspiry_one_third', 'inspiry_one_third' );
endif;

/* two third */
if ( ! function_exists( 'inspiry_two_third' ) ) :
	function inspiry_two_third( $atts, $content = null ) {
		return '<div class="col-lg-8 col-md-8 col-sm-8">' . do_shortcode( $content ) . '</div>';
	}

	add_shortcode( 'inspiry_two_third', 'inspiry_two_third' );
endif;

/* one fourth */
if ( ! function_exists( 'inspiry_one_fourth' ) ) :
	function inspiry_one_fourth( $atts, $content = null ) {
		return '<div class="col-lg-3 col-md-3 col-sm-3">' . do_shortcode( $content ) . '</div>';
	}

	add_shortcode( 'inspiry_one_fourth', 'inspiry_one_fourth' );
endif;

/* one sixth */
if ( ! function_exists( 'inspiry_one_sixth' ) ) :
	function inspiry_one_sixth( $atts, $content = null ) {
		return '<div class="col-lg-2 col-md-2 col-sm-2">' . do_shortcode( $content ) . '</div>';
	}

	add_shortcode( 'inspiry_one_sixth', 'inspiry_one_sixth' );
endif;

/* three fourth */
if ( ! function_exists( 'inspiry_three_fourth' ) ) :
	function inspiry_three_fourth( $atts, $content = null ) {
		return '<div class="col-lg-9 col-md-9 col-sm-9">' . do_shortcode( $content ) . '</div>';
	}

	add_shortcode( 'inspiry_three_fourth', 'inspiry_three_fourth' );
endif;

/**
 * Buttons
 */
/* Default Button */
if ( ! function_exists( 'inspiry_button' ) ) :
	function inspiry_button( $atts, $content = null ) {
		extract( shortcode_atts( array(
			'type'   => '',
			// possible value are info, success, warning and danger. Leave empty for default style.
			'link'   => '#',
			'target' => ''
		), $atts ) );

		$button_class = '';
		if ( ! empty( $type ) ) {
			$button_class = 'btn-' . $type;
		}

		return '<a class="btn ' . $button_class . '" href="' . $link . '" target="' . $target . '">' . do_shortcode( $content ) . '</a>';
	}

	add_shortcode( 'inspiry_button', 'inspiry_button' );
endif;

/**
 * Tabs
 */
if ( ! function_exists( 'inspiry_tabs' ) ) :
	function inspiry_tabs( $atts, $content = null ) {
		extract( shortcode_atts( array(
			"titles" => '',
		), $atts ) );
		$all_title = explode( ',', $titles );
		$html      = '<div class="tabs-container"><ul class="tabs-nav clearfix">';
		foreach ( $all_title as $title ) {
			$html .= '<li>' . $title . '</li>';
		}
		$html .= '</ul>' . do_shortcode( $content ) . '</div>';

		return $html;
	}

	add_shortcode( 'inspiry_tabs', 'inspiry_tabs' );
endif;

if ( ! function_exists( 'inspiry_tab_pane' ) ) :
	function inspiry_tab_pane( $atts, $content = null ) {
		return '<div class="tab-content">' . do_shortcode( $content ) . '</div>';
	}

	add_shortcode( 'inspiry_tab_pane', 'inspiry_tab_pane' );
endif;

/**
 * Accordion
 */
if ( ! function_exists( 'inspiry_accordion' ) ) :
	function inspiry_accordion( $atts, $content = null ) {
		return '  <dl class="accordion clearfix">' . do_shortcode( $content ) . '</dl>';
	}

	add_shortcode( 'inspiry_accordion', 'inspiry_accordion' );
endif;

if ( ! function_exists( 'inspiry_accordion_block' ) ) :
	function inspiry_accordion_block( $atts, $content = null ) {
		extract( shortcode_atts( array(
			'title' => ''
		), $atts ) );

		return '<dt>' . $title . '</dt><dd>' . do_shortcode( $content ) . '</dd>';
	}

	add_shortcode( 'inspiry_accordion_block', 'inspiry_accordion_block' );
endif;

/**
 * Toggles Shortcode
 */
if ( ! function_exists( 'inspiry_toggles' ) ) :
	function inspiry_toggles( $atts, $content = null ) {
		return '<dl class="toggle clearfix">' . do_shortcode( $content ) . '</dl>';
	}

	add_shortcode( 'inspiry_toggles', 'inspiry_toggles' );
endif;

if ( ! function_exists( 'inspiry_toggle_block' ) ) :
	function inspiry_toggle_block( $atts, $content = null ) {
		extract( shortcode_atts( array(
			'title' => ''
		), $atts ) );

		return '<dt>' . $title . '</dt><dd>' . do_shortcode( $content ) . '</dd>';
	}

	add_shortcode( 'inspiry_toggle_block', 'inspiry_toggle_block' );
endif;

/**
 * Progress Bar
 */
if ( ! function_exists( 'inspiry_progress_bar' ) ) :
	function inspiry_progress_bar( $atts, $content = null ) {
		extract( shortcode_atts( array(
			'value' => '0', // possible values 0 to 100
			'color' => '',  // possible values are green, orange, red. Leave empty for blue
		), $atts ) );

		return '<div class="progress-bar-outer"><div class="progress-bar-inner ' . $color . '" style="width: ' . $value . '%"></div><div class="progress-bar-skill-level">' . $value . '%</div></div>';
	}

	add_shortcode( 'inspiry_progress_bar', 'inspiry_progress_bar' );
endif;

/**
 * Alert
 */
if ( ! function_exists( 'inspiry_alert' ) ) :
	function inspiry_alert( $atts, $content = null ) {
		extract( shortcode_atts( array(
			'type' => '',   // Possible values are success, warning, danger. Leave empty for blue
		), $atts ) );

		$alert_class = '';
		if ( ! empty( $type ) ) {
			$alert_class = 'alert-' . $type;
		}

		return '<div class="alert ' . $alert_class . '">' . do_shortcode( $content ) . '</div>';
	}

	add_shortcode( 'inspiry_alert', 'inspiry_alert' );
endif;

/**
 * Contrast Content
 */
if ( ! function_exists( 'inspiry_contrast_content' ) ) :
	function inspiry_contrast_content( $atts, $content = null ) {
		return '<div class="contrast-content">' . do_shortcode( $content ) . '</div>';
	}

	add_shortcode( 'inspiry_contrast_content', 'inspiry_contrast_content' );
endif;

/**
 * Wide Content
 */
if ( ! function_exists( 'inspiry_wide_content' ) ) :
	function inspiry_wide_content( $atts, $content = null ) {
		return '<div class="wide-content">' . do_shortcode( $content ) . '</div>';
	}

	add_shortcode( 'inspiry_wide_content', 'inspiry_wide_content' );
endif;

/**
 * Full Width Content
 */
if ( ! function_exists( 'inspiry_full_width_content' ) ) :
	function inspiry_full_width_content( $atts, $content = null ) {
		return '<div class="full-width-content">' . do_shortcode( $content ) . '</div>';
	}

	add_shortcode( 'inspiry_full_width_content', 'inspiry_full_width_content' );
endif;

if ( ! function_exists( 'candor_pack_overlay_search_form' ) ) :
	function candor_pack_overlay_search_form() {
		?>
        <form class="search-form" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>" role="search">
            <i class="fa fa-search"></i>
            <input type="search" class="search-field" placeholder="<?php esc_attr_e( 'Type your Keyword', 'candor-pack' ); ?>" value="" name="s"
                   title="<?php esc_attr_e( 'Search for:', 'candor-pack' ); ?>">
        </form>
		<?php
	}
endif;