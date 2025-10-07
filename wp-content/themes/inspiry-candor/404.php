<?php
/**
 * 404 page
 */

get_header(); ?>

    <div id="content" class="site-content">
        <div class="container">
            <div id="primary" class="content-area content-width">
                <main id="main" class="site-main">
                    <section class="error-404 not-found">
                        <small><?php esc_html_e( 'Page Not Found', 'inspiry-candor' ); ?></small>
                        <h2 class="title"><?php esc_html_e( '4', 'inspiry-candor' ); ?><span><?php esc_html_e( '0', 'inspiry-candor' ); ?></span><?php esc_html_e( '4', 'inspiry-candor' ); ?></h2>
                        <div class="content">
                            <p><?php esc_html_e( 'Oops! We are not able to find what you are looking for.', 'inspiry-candor' ); ?></p>
                            <a class="back-to-home" href="<?php echo esc_url( home_url( '/' ) ); ?>">
                                <?php esc_html_e( 'Go to Home', 'inspiry-candor' ); ?>
                            </a>
                        </div>
                    </section>
                </main><!-- .site-main -->
            </div><!-- .content-area -->
        </div><!-- .container -->
    </div><!-- .site-content -->

<?php get_footer(); ?>