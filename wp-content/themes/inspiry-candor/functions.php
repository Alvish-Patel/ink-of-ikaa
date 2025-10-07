<?php
/**
 * The current version of the theme.
 */
define( 'INSPIRY_THEME_VERSION', '1.1.5' );

if ( ! function_exists( 'inspiry_theme_setup' ) ) {
	/**
	 * Sets up theme defaults and registers support for various WordPress features.
	 *
	 * Note that this function is hooked into the after_setup_theme hook, which
	 * runs before the init hook. The init hook is too late for some features, such
	 * as indicating support for post thumbnails.
	 *
	 * @since 1.0.0
	 */
	function inspiry_theme_setup() {

		/*
		 * Make theme available for translation.
		 * Translations can be filed in the /languages/ directory.
		 */
		load_theme_textdomain( 'inspiry-candor', get_template_directory() . '/languages' );

		/* Add default posts and comments RSS feed links to head. */
		add_theme_support( 'automatic-feed-links' );

		/*
         * Let WordPress manage the document title.
         * By adding theme support, we declare that this theme does not use a
         * hard-coded <title> tag in the document head, and expect WordPress to
         * provide it for us.
         */
		add_theme_support( 'title-tag' );

		/*
         * Set the default content width.
         */
		$GLOBALS['content_width'] = apply_filters( 'inspiry_candor_content_width', 650 );

		/*
		 * Custom Background Support
		 */
		add_theme_support( 'custom-background' );

		/*
		 * Custom Logo
		 */
		add_theme_support( 'custom-logo' );

		/*
		 * Custom Header Support
		 */
		$header_args = array(
			'width'  => 2000,
			'height' => 1200,
		);
		add_theme_support( 'custom-header', $header_args );

		/*
		 * Enable support for Post Thumbnails on posts and pages.
		 *
		 * See: https://codex.wordpress.org/Function_Reference/add_theme_support#Post_Thumbnails
		 */
		add_theme_support( 'post-thumbnails' );
		set_post_thumbnail_size( 1140, 9999, true );
		add_image_size( 'carousel-post-thumb', 570, 430, true );
		add_image_size( 'navigation-post-thumb', 457, 257, true );

		/*
		 * Theme theme uses wp_nav_menu in one location.
		 */
		register_nav_menus( array( 'primary' => esc_html__( 'Primary Menu', 'inspiry-candor' ), ) );

		/*
         * Block Style support for Posts.
         */
		add_theme_support( 'wp-block-styles' );

		/*
		 * Block Style Align Wide support for Posts.
		 */
		add_theme_support( 'align-wide' );

		/*
         * Gutenberg Editor Style support for Posts.
         */
		add_theme_support( 'editor-styles' );

		/*
         * Enqueue editor styles.
         */
        add_editor_style( array( get_template_directory_uri() . '/css/editor-style.css', inspiry_google_fonts() ) );

		/*
         * Add support for responsive embeds.
         */
		add_theme_support( 'responsive-embeds' );

        /*
         * Removed Widget Block Editor
         */
		remove_theme_support( 'widgets-block-editor' );
	}
}
add_action( 'after_setup_theme', 'inspiry_theme_setup' );

/**
 * Category color counter
 */
if ( ! isset( $category_color_counter ) ) {
	$category_color_counter = 0;
}

/*
 * TGM plugin activation
 */
require_once( get_template_directory() . '/inc/tgm/inspiry-required-plugins.php' );

/**
 * Demo contents import
 */
require_once( get_template_directory() . '/inc/demo-import/demo-import.php' );

/**
 * Customizer
 */
require_once( get_template_directory() . '/inc/customizer/customizer.php' );

/**
 * Google Fonts
 */
require_once( get_template_directory() . '/inc/google-fonts/google-fonts.php' );

if ( ! function_exists( 'inspiry_google_fonts' ) ) {
	/**
	 * Google fonts enqueue url
	 */
	function inspiry_google_fonts() {
		$fonts_url            = '';
		$font_families        = array();
		$inspiry_heading_font = get_theme_mod( 'inspiry_heading_font', 'Default' );
		$inspiry_body_font    = get_theme_mod( 'inspiry_body_font', 'Default' );

		if ( 'Default' !== $inspiry_heading_font && ! empty( $inspiry_heading_font ) ) {
			/*
			* Translators: If there are characters in your language that are not
			* supported by Josefin Sans, translate this to 'off'. Do not translate
			* into your own language.
			*/
			$selected_heading_font = _x( 'on', 'Heading Font: on or off', 'inspiry-candor' );
			if ( 'off' !== $selected_heading_font ) {
				$font_families[] = $inspiry_heading_font;
			}
		} else {
			/*
			* Translators: If there are characters in your language that are not
			* supported by selected heading font, translate this to 'off'. Do not translate
			* into your own language.
			*/
			$Josefin_Sans = _x( 'on', 'Josefin Sans Font: on or off', 'inspiry-candor' );

			if ( 'off' !== $Josefin_Sans ) {
				$font_families[] = 'Josefin Sans:400,400italic,300italic,600,600italic,700,300,700italic';
			}
		}

		if ( 'Default' !== $inspiry_body_font && ! empty( $inspiry_heading_font ) ) {
			/*
			* Translators: If there are characters in your language that are not
			* supported by selected body font, translate this to 'off'. Do not translate
			* into your own language.
			*/
			$selected_body_font = _x( 'on', 'Body Font: on or off', 'inspiry-candor' );
			if ( 'off' !== $selected_body_font ) {
				$font_families[] = $inspiry_body_font;
			}
		} else {
			/*
			* Translators: If there are characters in your language that are not
			* supported by PT Serif, translate this to 'off'. Do not translate
			* into your own language.
			*/
			$PT_Serif = _x( 'on', 'PT Serif Font: on or off', 'inspiry-candor' );

			if ( 'off' !== $PT_Serif ) {
				$font_families[] = 'PT Serif:400,400italic,700,700italic';
			}
		}

		if ( $font_families ) {
			$query_args = array(
				'family' => urlencode( implode( '|', $font_families ) ),
				'subset' => urlencode( 'latin,latin-ext' ),
			);

			$fonts_url = add_query_arg( $query_args, 'https://fonts.googleapis.com/css' );
		}

		return esc_url_raw( $fonts_url );
	}
}

if ( ! function_exists( 'inspiry_enqueue_styles' ) ) {
	/**
	 * Enqueue required styles for front end
	 * @since   1.0.0
	 * @return  void
	 */
	function inspiry_enqueue_styles() {

		if ( ! is_admin() ) {

			$inspiry_template_directory_uri = get_template_directory_uri();

			// Google Font
			wp_enqueue_style(
				'inspiry-google-fonts',
				inspiry_google_fonts(),
				array(),
				INSPIRY_THEME_VERSION
			);

			// flexslider
			wp_enqueue_style( 'flexslider',
				$inspiry_template_directory_uri . '/js/flexslider/flexslider.css',
				array(),
				'2.5.0'
			);

			// owl carousel
			wp_enqueue_style( 'owl-carousel',
				$inspiry_template_directory_uri . '/js/owl.carousel/owl.carousel.css',
				array(),
				'2.0.0-beta.3'
			);

			// swipebox
			wp_enqueue_style( 'swipebox',
				$inspiry_template_directory_uri . '/js/swipebox/css/swipebox.min.css',
				array(),
				'1.3.0'
			);

			// Mean Menu
			wp_enqueue_style( 'mean-menu',
				$inspiry_template_directory_uri . '/js/meanmenu/meanmenu.min.css',
				array(),
				'2.0.7'
			);

			// font awesome
			wp_enqueue_style( 'font-awesome',
				$inspiry_template_directory_uri . '/css/font-awesome.min.css',
				array(),
				'4.5.0'
			);

			// main styles
			wp_enqueue_style( 'inspiry-main',
				$inspiry_template_directory_uri . '/css/main.css',
				array( 'font-awesome' ),
				INSPIRY_THEME_VERSION
			);

			// theme styles
			wp_enqueue_style( 'inspiry-theme',
				$inspiry_template_directory_uri . '/css/theme.css',
				array( 'inspiry-main' ),
				INSPIRY_THEME_VERSION
			);

			// if rtl is enabled
			if ( is_rtl() ) {

				wp_enqueue_style(
					'inspiry-main-rtl',
					$inspiry_template_directory_uri . '/css/main-rtl.css',
					array( 'inspiry-main' ),
					INSPIRY_THEME_VERSION
				);

				wp_enqueue_style(
					'inspiry-theme-rtl',
					$inspiry_template_directory_uri . '/css/theme-rtl.css',
					array( 'inspiry-main', 'inspiry-theme', 'inspiry-main-rtl' ),
					INSPIRY_THEME_VERSION
				);
			}

			// parent theme style.css
			wp_enqueue_style( 'inspiry-parent-default',
				get_stylesheet_uri(),
				array( 'inspiry-main' ),
				INSPIRY_THEME_VERSION
			);

			// parent theme css/custom.css
			wp_enqueue_style( 'inspiry-parent-custom',
				$inspiry_template_directory_uri . '/css/custom.css',
				array( 'inspiry-parent-default' ),
				INSPIRY_THEME_VERSION
			);

		}
	}
}
add_action( 'wp_enqueue_scripts', 'inspiry_enqueue_styles' );

if ( ! function_exists( 'inspiry_generate_dynamic_css' ) ) {
	/**
	 * Add dynamic styling from theme.
	 */
	function inspiry_generate_dynamic_css() {

		$inspiry_text_color       = get_theme_mod( 'inspiry_text_color' );
		$inspiry_heading_color    = get_theme_mod( 'inspiry_heading_color' );
		$inspiry_link_color       = get_theme_mod( 'inspiry_link_color' );
		$inspiry_link_hover_color = get_theme_mod( 'inspiry_link_hover_color' );
		$inspiry_body_font        = get_theme_mod( 'inspiry_body_font', 'Default' );
		$inspiry_heading_font     = get_theme_mod( 'inspiry_heading_font', 'Default' );

		$custom_css = "
            body{
                color: {$inspiry_text_color};
            }
            h1, h2, h3, h4, h5, h6, .h1, .h2, .h3, .h4, .h5, .h6{
                color: {$inspiry_heading_color};
            }
            a{
                color: {$inspiry_link_color};
            }
            a:hover{
                color: {$inspiry_link_hover_color};
            }
            ";

		if ( 'Default' !== $inspiry_body_font && ! empty( $inspiry_body_font ) ) {
			$custom_css .= "
                body{
                    font-family: {$inspiry_body_font};
                } 
            ";
		}

		if ( 'Default' !== $inspiry_heading_font && ! empty( $inspiry_heading_font ) ) {
			$custom_css .= "
                 h1, h2, h3, h4, h5, h6, .h1, .h2, .h3, .h4, .h5, .h6,
                .post-author-section small, .btn, .pagination, .site-title, .main-navigation,
                .site-footer, .post-carousel .read-more-text, .post-meta-common .entry-meta,
                .position-cat-link .cat-links:not(:empty), cite, .inspiry-blog-variation-three
                .site-main .read-more-text, .error-404 small, .widget_latest_tweets_widget .tweet-details,
                .instagram-feeds .widget-title, .post-carousel .cat-links:not(:empty), button[type=submit],
                input[type=submit], .post-common .entry-meta, .blog-post .cat-links:not(:empty),
                .single-post .entry-meta, .single-post .cat-links:not(:empty), .widget-post-content .entry-meta,
                .top-posts-carousel .top-post-cat-links:not(:empty), .top-posts-carousel .top-post-entry-meta,
                .null-instagram-feed p a{
                    font-family: {$inspiry_heading_font};
                }
                
                .btn, button[type='submit'], input[type='submit'].submit, input[type='submit'], .null-instagram-feed p a {
		         padding-bottom: 12px;  
                }
                
                input[type='submit'].submit {
				padding-bottom: 16px;  
                }
            ";
		}

		wp_add_inline_style( 'inspiry-main', $custom_css );
	}
}
add_action( 'wp_enqueue_scripts', 'inspiry_generate_dynamic_css' );

if ( ! function_exists( 'inspiry_enqueue_scripts' ) ) {
	/**
	 * Enqueue required java scripts for front end
	 * @since   1.0.0
	 * @return  void
	 */
	function inspiry_enqueue_scripts() {

		if ( ! is_admin() ) {

			$inspiry_template_directory_uri = get_template_directory_uri();

			// Flex Slider
			wp_enqueue_script( 'jquery-flexslider',
				$inspiry_template_directory_uri . '/js/flexslider/jquery.flexslider-min.js',
				array( 'jquery' ),
				'2.5.0',
				true
			);

			// owl Carousel
			wp_enqueue_script( 'jquery-owl-carousel',
				$inspiry_template_directory_uri . '/js/owl.carousel/owl.carousel.min.js',
				array( 'jquery' ),
				'2.0.0-beta.3',
				true
			);

			// swipebox
			wp_enqueue_script( 'jquery-swipebox',
				$inspiry_template_directory_uri . '/js/swipebox/js/jquery.swipebox.min.js',
				array( 'jquery' ),
				'1.4.1',
				true
			);

			// Mean Menu
			wp_enqueue_script( 'jquery-meanmenu',
				$inspiry_template_directory_uri . '/js/meanmenu/jquery.meanmenu.min.js',
				array( 'jquery' ),
				'2.0.8',
				true
			);

			// Isotope
			wp_enqueue_script( 'jquery-isotope',
				$inspiry_template_directory_uri . '/js/isotope.pkgd.min.js',
				array( 'jquery' ),
				'2.2.2',
				true
			);

			// Images Loaded
			wp_enqueue_script( 'jquery-imagesLoaded',
				$inspiry_template_directory_uri . '/js/imagesloaded.pkgd.min.js',
				array( 'jquery' ),
				'4.1.0',
				true
			);

			// Infinite Scroll
			wp_enqueue_script( 'jquery-infinite-scroll',
				$inspiry_template_directory_uri . '/js/infinite-scroll/jquery.infinitescroll.min.js',
				array( 'jquery' ),
				'2.1.0',
				true
			);

			// Comment reply script
			if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
				wp_enqueue_script( 'comment-reply' );
			}

			// Main js
			wp_enqueue_script( 'custom',
				$inspiry_template_directory_uri . '/js/custom.js',
				array( 'jquery' ),
				INSPIRY_THEME_VERSION,
				true
			);
		}
	}
}
add_action( 'wp_enqueue_scripts', 'inspiry_enqueue_scripts' );

if ( ! function_exists( 'inspiry_theme_sidebars' ) ) {
	/**
	 * Register theme sidebars
	 *
	 * @since 1.0.0
	 */
	function inspiry_theme_sidebars() {

		// Location: Default Sidebar
		register_sidebar( array(
			'name'          => esc_html__( 'Default Sidebar', 'inspiry-candor' ),
			'id'            => 'default-sidebar',
			'description'   => esc_html__( 'Sidebar for main blog page and archive pages.', 'inspiry-candor' ),
			'before_widget' => '<section id="%1$s" class="widget clearfix %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h3 class="widget-title">',
			'after_title'   => '</h3>',
		) );

		// Location: Post Sidebar
		register_sidebar( array(
			'name'          => esc_html__( 'Post Sidebar', 'inspiry-candor' ),
			'id'            => 'post-sidebar',
			'description'   => esc_html__( 'Sidebar for single blog post.', 'inspiry-candor' ),
			'before_widget' => '<section id="%1$s" class="widget clearfix %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h3 class="widget-title">',
			'after_title'   => '</h3>',
		) );

		// Location: Page Sidebar
		register_sidebar( array(
			'name'          => esc_html__( 'Page Sidebar', 'inspiry-candor' ),
			'id'            => 'page-sidebar',
			'description'   => esc_html__( 'Sidebar for single page.', 'inspiry-candor' ),
			'before_widget' => '<section id="%1$s" class="widget clearfix %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h3 class="widget-title">',
			'after_title'   => '</h3>',
		) );

		// Location: Slidable Sidebar
		register_sidebar( array(
			'name'          => esc_html__( 'Slidable Sidebar', 'inspiry-candor' ),
			'id'            => 'slidable-sidebar',
			'description'   => esc_html__( 'Widget area for slidable sidebar', 'inspiry-candor' ),
			'before_widget' => '<section id="%1$s" class="widget clearfix %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h3 class="widget-title">',
			'after_title'   => '</h3>',
		) );

		// Location: Instagram Sidebar
		register_sidebar( array(
			'name'          => esc_html__( 'Instagram Feed', 'inspiry-candor' ),
			'id'            => 'instagram-feed',
			'description'   => esc_html__( 'Widget area for instagram feed on bottom.', 'inspiry-candor' ),
			'before_widget' => '<section id="%1$s" class="widget clearfix %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h3 class="widget-title">',
			'after_title'   => '</h3>',
		) );
	}
}
add_action( 'widgets_init', 'inspiry_theme_sidebars' );

if ( ! function_exists( 'inspiry_generate_background' ) ) {
	/**
	 * Generate background styles
	 *
	 * @since 1.0.0
	 *
	 * @param null $color
	 * @param null $url
	 */
	function inspiry_generate_background( $color = null, $url = null ) {
		if ( ! empty( $url ) && ! empty( $color ) ) {
			echo 'background: url(' . esc_url( $url ) . ') ' . $color . ' no-repeat center top; background-size:cover;';
		} elseif ( ! empty( $url ) ) {
			echo 'background: url(' . esc_url( $url ) . ') no-repeat center top; background-size:cover;';
		} elseif ( ! empty( $color ) ) {
			echo 'background-color:' . $color . ';';
		}
	}
}

if ( ! function_exists( 'inspiry_standard_thumbnail' ) ) {
	/**
	 * Generate standard thumbnail for this theme
	 *
	 * @since 1.0.0
	 *
	 * @param   string $size
	 */
	function inspiry_standard_thumbnail( $size = 'post-thumbnail' ) {

		global $post;

		if ( has_post_thumbnail( $post->ID ) ) :

			if ( is_single() ) :
				$featured_image_id = get_post_thumbnail_id();
				$original_image_url = wp_get_attachment_url( $featured_image_id );
				?>
                <figure class="entry-thumbnail post-thumbnail">
                    <a class="swipebox" href="<?php echo esc_url( $original_image_url ); ?>" title="<?php the_title_attribute(); ?>">
						<?php the_post_thumbnail( $size, array( 'class' => "img-responsive" ) ); ?>
                    </a>
                </figure>
            <?php else : ?>
                <figure class="entry-thumbnail post-thumbnail">
                    <a href="<?php the_permalink(); ?>" title="<?php the_title_attribute(); ?>" rel="bookmark">
						<?php the_post_thumbnail( $size, array( 'class' => 'img-responsive' ) ); ?>
                    </a>
                </figure>
				<?php
			endif;

		endif;
	}
}

if ( ! function_exists( 'inspiry_nothing_found' ) ) {
	/**
	 * Display nothing found message
	 */
	function inspiry_nothing_found() {
		?>
        <section class="no-results not-found">
            <h2><?php esc_html_e( 'Nothing Found', 'inspiry-candor' ); ?></h2>
            <p><?php esc_html_e( 'It seems we can not find what you are looking for. Perhaps search can help.', 'inspiry-candor' ); ?></p>
			<?php get_search_form(); ?>
        </section>
        <!-- .no-results -->
		<?php
	}
}

if ( ! function_exists( 'inspiry_pagination' ) ) {
	/**
	 * Output pagination
	 *
	 * @param $query
	 */
	function inspiry_pagination( $query ) {

		echo "<nav class='paging-navigation pagination clearfix'>";

		$big = 999999999; // need an unlikely integer
		echo paginate_links( array(
			'base'      => str_replace( $big, '%#%', esc_url( get_pagenum_link( $big ) ) ),
			'format'    => '?paged=%#%',
			'prev_text' => esc_html__( 'Newer Posts', 'inspiry-candor' ),
			'next_text' => esc_html__( 'Older Posts', 'inspiry-candor' ),
			'current'   => max( 1, get_query_var( 'paged' ) ),
			'total'     => $query->max_num_pages,
		) );
		echo "</nav><!-- .pagination -->";

	}
}

if ( ! function_exists( 'inspiry_excerpt' ) ) {
	/**
	 * Output excerpt for given number of words
	 *
	 * @param int $len
	 * @param string $trim
	 */
	function inspiry_excerpt( $len = 15, $trim = "&hellip;" ) {
		echo get_inspiry_excerpt( $len, $trim );
	}
}

if ( ! function_exists( 'get_inspiry_excerpt' ) ) {
	/**
	 * Return excerpt for given number of words.
	 *
	 * @param int $len
	 * @param string $trim
	 *
	 * @return string
	 */
	function get_inspiry_excerpt( $len = 15, $trim = "&hellip;" ) {
		return wp_trim_words( get_the_excerpt(), $len, $trim );
	}
}

if ( ! function_exists( 'inspiry_theme_comment' ) ) {
	/**
	 * Theme Custom Comment Template
	 */
	function inspiry_theme_comment( $comment, $args, $depth ) {

		$GLOBALS['comment'] = $comment;
		switch ( $comment->comment_type ) :
			case 'pingback' :
			case 'trackback' :
				?>
                <li class="pingback">
                    <p><?php esc_html_e( 'Pingback:', 'inspiry-candor' ); ?><?php comment_author_link(); ?><?php edit_comment_link( esc_html__( '(Edit)', 'inspiry-candor' ), ' ' ); ?></p>
                </li>
				<?php
				break;

			default :
				?>
            <li <?php comment_class(); ?> id="li-comment-<?php comment_ID(); ?>">
                <article id="comment-<?php comment_ID(); ?>" class="comment-body">

                    <div class="author-photo">
                        <a class="avatar" href="<?php comment_author_url(); ?>">
							<?php echo get_avatar( $comment, 96 ) ?>
                        </a>
                    </div>

                    <div class="comment-wrapper">
                        <div class="comment-meta">
                            <div class="comment-author vcard">
                                <h5 class="fn"><?php echo get_comment_author_link(); ?></h5>
                            </div>
                            <div class="reply">
								<?php comment_reply_link( array_merge( array( 'before' => '' ), array(
									'depth'     => $depth,
									'max_depth' => $args['max_depth']
								) ) ); ?>
                            </div>
                        </div>

                        <div class="comment-content">
							<?php comment_text(); ?>
                        </div>
                        <div class="comment-metadata">
                            <time datetime="<?php comment_time( 'c' ); ?>"><?php echo get_comment_date(); ?></time>
                        </div>
                    </div>

                </article>
                <!-- end of comment -->
				<?php
				break;

		endswitch;
	}
}

if ( ! function_exists( 'inspiry_category_color_class' ) ) {
	/**
	 * return class for category color
	 *
	 * @since 1.0.0
	 *
	 * @return string
	 */
	function inspiry_category_color_class() {

		global $category_color_counter;
		$color_classes = 6;

		$category_color_counter ++;

		if ( $category_color_counter > $color_classes ) {
			$category_color_counter = 1;
		}

		return "cat-color-$category_color_counter";
	}
}

if ( ! function_exists( 'inspiry_get_header_image' ) ) {
	/**
	 *
	 * @return false|string
	 */
	function inspiry_get_header_image() {
		$inspiry_blog_variation = get_theme_mod( 'inspiry_blog_layout', 'one' );
		$inspiry_header_image = get_header_image();
		if ( ! $inspiry_header_image ) {
			if ( 'three' == $inspiry_blog_variation ) {
				$inspiry_header_image = get_template_directory_uri() . '/images/default-header-2.jpg';
			} else {
				$inspiry_header_image = get_template_directory_uri() . '/images/default-header.jpg';
			}
		}

		return $inspiry_header_image;
	}
}

if ( ! function_exists( 'candor_content_width' ) ) {
	/**
	 * Adds css class to content div when no sidebar is active
	 */
	function candor_content_width( $sidebar ) {
		if ( ! is_active_sidebar( $sidebar ) ) {
			echo esc_attr( 'candor-content-fullwidth' );
		}
	}
}

if ( ! function_exists( 'inspiry_home_body_classes' ) ) {
	/**
	 * Adds custom classes to the array of body classes.
	 *
	 * @since 1.0.0
	 *
	 * @param array $classes Classes for the body element.
	 *
	 * @return array (Maybe) filtered body classes.
	 */
	function inspiry_body_classes( $classes ) {

		$inspiry_blog_variation = get_theme_mod( 'inspiry_blog_layout', 'one' );
		$inspiry_post_layout    = get_theme_mod( 'inspiry_post_layout', 'one' );
		$inspiry_header_shadow  = get_theme_mod( 'inspiry_header_shadow' );

		if ( is_single() ) {
			$classes[] = 'inspiry-blog-single-' . $inspiry_post_layout;
		}

		if ( is_home() || is_archive() || is_search() ) {
			$classes[] = 'inspiry-blog-variation-' . $inspiry_blog_variation;
		} else {
			if ( in_array( $inspiry_blog_variation, array( 'two', 'three' ) ) ) {
				$classes[] = 'floated-area';
			} else {
				$classes[] = 'none-floated-area';
			}
		}

		if ( in_array( $inspiry_blog_variation, array( 'two', 'three' ) ) ) {
			$classes[] = 'positioned-site-header';

			if ( 'true' == $inspiry_header_shadow ) {
				$classes[] = 'banner-overlay';
			}
		}

		return $classes;
	}
}
add_filter( 'body_class', 'inspiry_body_classes' );

if ( ! function_exists( 'candor_post_classes' ) ) {
	/**
	 * Adds custom classes to the array of post classes.
	 */
	function candor_post_classes( $classes ) {

		$inspiry_blog_variation = get_theme_mod( 'inspiry_blog_layout', 'one' );

		if ( is_single() ) {
			$inspiry_post_layout = get_theme_mod( 'inspiry_post_layout', 'one' );
			$classes[]           = 'positioned-categories single-post-variation-' . $inspiry_post_layout . ' clearfix';
		} elseif ( is_page() || is_page_template( 'full-width.php' ) ) {
			$classes[] = 'clearfix';
		} elseif ( is_home() || is_archive() || is_search() ) {
			if ( 'one' === $inspiry_blog_variation ) {
				$classes[] = 'blog-post positioned-categories post-common clearfix ' . inspiry_category_color_class();
			} elseif ( 'two' === $inspiry_blog_variation ) {
				$classes[] = 'blog-post positioned-categories post-common clearfix';
			} elseif ( in_array( $inspiry_blog_variation, array( 'three', 'four' ) ) ) {
				$classes[] = 'post-common clearfix';
			}
		}

		return $classes;
	}
}
add_filter( 'post_class', 'candor_post_classes' );

/*-----------------------------------------------------------------------------------*/
/* Customizer: Home Hero (image, title, subtitle)                                     */
/*-----------------------------------------------------------------------------------*/
if ( ! function_exists( 'inspiry_home_hero_customize' ) ) {
	function inspiry_home_hero_customize( $wp_customize ) {

		// Section
		$wp_customize->add_section( 'inspiry_home_hero', array(
			'title'       => esc_html__( 'Home Hero', 'inspiry-candor' ),
			'priority'    => 35,
			'capability'  => 'edit_theme_options',
			'description' => esc_html__( 'Controls for the image-left/text-right hero shown on the blog home.', 'inspiry-candor' ),
		) );

		// Image
		$wp_customize->add_setting( 'home_hero_image_id', array(
			'default'           => 0,
			'sanitize_callback' => 'absint',
		) );
		$wp_customize->add_control( new WP_Customize_Media_Control( $wp_customize, 'home_hero_image_id', array(
			'label'    => esc_html__( 'Hero Image', 'inspiry-candor' ),
			'section'  => 'inspiry_home_hero',
			'mime_type'=> 'image',
		) ) );

		// Title
		$wp_customize->add_setting( 'home_hero_title', array(
			'default'           => __( "I'm an Entrepreneur & Writer", 'inspiry-candor' ),
			'sanitize_callback' => 'wp_kses_post',
		) );
		$wp_customize->add_control( 'home_hero_title', array(
			'label'   => esc_html__( 'Hero Title', 'inspiry-candor' ),
			'section' => 'inspiry_home_hero',
			'type'    => 'text',
		) );

		// Subtitle
		$wp_customize->add_setting( 'home_hero_subtitle', array(
			'default'           => __( 'I am passionate about sharing my thoughts and I try to make my life more productive based on the feedback I get.', 'inspiry-candor' ),
			'sanitize_callback' => 'wp_kses_post',
		) );
		$wp_customize->add_control( 'home_hero_subtitle', array(
			'label'   => esc_html__( 'Hero Subtitle', 'inspiry-candor' ),
			'section' => 'inspiry_home_hero',
			'type'    => 'textarea',
		) );
	}
}
add_action( 'customize_register', 'inspiry_home_hero_customize' );