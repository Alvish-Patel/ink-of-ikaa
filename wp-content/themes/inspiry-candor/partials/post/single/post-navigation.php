<?php
global $post;

if ( 'show' == get_theme_mod( 'inspiry_post_navigation' ) ) :
    if ( is_singular( 'attachment' ) ) :
        the_post_navigation( array (
            'prev_text' =>  '<span class="meta-nav">' . _x( 'Published in:' , 'Parent post link', 'inspiry-candor' ) . '</span><span class="post-title"> %title </span>',
        ) );
    elseif ( is_singular( 'post' ) ) :
        $previous = get_previous_post();
        $next     = get_next_post();
        if ( $previous || $next ) :
            ?>
            <nav class="navigation post-navigation post-navigation-with-title" >
                <h2 class="screen-reader-text"><?php esc_html_e( 'Post navigation', 'inspiry-candor' ); ?></h2>
                <div class="nav-links clearfix">
                    <?php if ( $previous ) : ?>
                        <div class="nav-previous">
                            <a href="<?php echo esc_url( get_permalink( $previous->ID ) ); ?>">
                                <span class="meta-nav" aria-hidden="true"><i class="fa fa-long-arrow-left"></i> <?php esc_html_e( 'Previous', 'inspiry-candor' ); ?></span>
                                <span class="screen-reader-text"><?php esc_html_e( 'Previous post:', 'inspiry-candor' ); ?></span>
                                <span class="post-title"><?php echo esc_html( $previous->post_title ); ?></span>
                            </a>
                        </div>
                    <?php endif;
                    if ( $next ) : ?>
                        <div class="nav-next">
                            <a href="<?php echo esc_url( get_permalink( $next->ID ) ); ?>">
                                <span class="meta-nav" aria-hidden="true"><?php esc_html_e( 'Next', 'inspiry-candor' ); ?> <i class="fa fa-long-arrow-right"></i></span>
                                <span class="screen-reader-text"><?php esc_html_e( 'Next post:', 'inspiry-candor' ); ?></span>
                                <span class="post-title"><?php echo esc_html( $next->post_title ); ?></span>
                            </a>
                        </div>
                    <?php endif; ?>
                </div><!-- .nav-links -->
            </nav><!-- .navigation -->
        <?php endif;
    endif;
endif;