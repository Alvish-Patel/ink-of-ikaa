<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="profile" href="http://gmpg.org/xfn/11">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Josefin+Sans:wght@500&display=swap" rel="stylesheet">
    <?php if ( is_singular() && pings_open( get_queried_object() ) ) : ?>
        <link rel="pingback" href="<?php bloginfo( 'pingback_url' ); ?>">
    <?php endif; ?>
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
    <?php
    $inspiry_blog_variation   = get_theme_mod( 'inspiry_blog_layout', 'one' );
    $inspiry_header_variation = get_theme_mod( 'inspiry_header_variation' );
    $inspiry_post_layout      = get_theme_mod( 'inspiry_post_layout' );
    $inspiry_search_toggle    = get_theme_mod( 'inspiry_search_toggle' );
    $inspiry_slidable_sidebar = get_theme_mod( 'inspiry_search_toggle' );

    if ( empty( $inspiry_header_variation ) ) {
	    $inspiry_header_variation = 'left-aligned-header';
    }

    if ( $inspiry_search_toggle == 'true' ) {
        get_template_part( 'partials/search-form-overlay' );
    }

    if ( $inspiry_slidable_sidebar == 'true' ) {
        if ( is_home() && 'two' != $inspiry_blog_variation || is_single() && 'two' != $inspiry_post_layout ) {
            get_template_part( 'partials/slidable-sidebar' );
        }
    }
    ?>
    <div class="page-wrapper">
        <!-- Desktop Header - Hidden on mobile/tablet -->
        <div class="site-branding-top container-fluid clearfix desktop-header">
            <div class="branding-left">
                <?php
                // Render the custom logo here; if none, fall back to the site title link.
                if ( function_exists( 'the_custom_logo' ) && has_custom_logo() ) {
                    the_custom_logo();
                } else {
                    ?>
                    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="site-branding-logo"><?php echo esc_html( get_bloginfo( 'name' ) ); ?></a>
                    <?php
                }
                ?>
            </div>
            <div class="branding-center">
                <div class="ink-of-ikaa-title">
                    <span class="ink-text">Ink</span> <span class="of-text">Of</span> <span class="ikaa-text">Ikaa</span>
                    <div class="title-underline"></div>
                </div>
            </div>
        </div>
        
        <!-- Mobile/Tablet Header - Hidden on desktop -->
        <div class="mobile-tablet-header">
            <div class="mobile-header-content">
                <div class="mobile-logo">
                    <?php
                    if ( function_exists( 'the_custom_logo' ) && has_custom_logo() ) {
                        the_custom_logo();
                    } else {
                        ?>
                        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="mobile-site-branding-logo"><?php echo esc_html( get_bloginfo( 'name' ) ); ?></a>
                        <?php
                    }
                    ?>
                </div>
                <div class="mobile-title">
                    <div class="ink-of-ikaa-title mobile-ink-title">
                        <span class="ink-text">Ink</span> <span class="Of-text">Of</span> <span class="ikaa-text">Ikaa</span>
                        <div class="title-underline"></div>
                    </div>
                </div>
                <div class="mobile-icons">
                    <?php if ( $inspiry_search_toggle == 'true' ) : ?>
                        <a class="search-toggle" href="#"><i class="fa fa-search"></i></a>
                    <?php endif; ?>
                    <a class="mobile-menu-toggle" href="#"><i class="fa fa-bars"></i></a>
                </div>
            </div>
        </div>
        
        <div id="mobile-menu" class="mobile-menu clearfix"></div>
        <header id="masthead" class="site-header <?php echo esc_attr( $inspiry_header_variation ); ?>" >
            <div class="site-header-main container-fluid clearfix">
                <div class="header-left">
                    <?php
                    // Removed additional header logo to avoid duplicate rendering.

                    get_template_part( 'partials/header/menu' );
                    ?>
                </div>
                <?php if ( 'center-aligned-header' == $inspiry_header_variation ) : ?>
                    <div class="header-center"></div>
                <?php endif; ?>
	            <?php if ( function_exists( 'inspiry_social_render' ) ) : ?>
                    <div class="header-right">
			            <?php inspiry_social_render(); ?>
                    </div>
	            <?php endif; ?>
            </div><!-- .site-header-main -->
        </header><!-- .site-header -->
        <?php
        if ( ! is_home() && in_array( $inspiry_blog_variation, array ( 'two', 'three' ) ) ) {
            get_template_part( 'partials/page-head' );
        }
        ?>