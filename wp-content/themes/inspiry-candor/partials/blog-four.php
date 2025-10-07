<?php
/*
 *  Blog Variation Four
 */
?>
<div id="content" class="site-content">
    <div class="container">
        <div id="primary" class="content-area">
            <main id="main" class="site-main">
                <?php
                /* Main loop */
                if ( have_posts() ) :
                    ?>
                    <div id="blog-masonry" class="row blog-masonry">
                        <?php
                        while ( have_posts() ) :
                            the_post();
                            ?>
                            <div class="col-post col-xs-6 col-md-4">
                                <article id="post-<?php the_ID(); ?>" <?php post_class(); ?> style="position: relative;">

                                    <!-- ✅ Full card clickable link -->
                                    <a href="<?php the_permalink(); ?>" class="full-card-link" aria-label="<?php the_title_attribute(); ?>"></a>

                                    <!-- Featured image + Buttons wrapper -->
                                    <div class="post-thumbnail-wrapper" style="position: relative;">
                                        <?php
                                        /* Display featured image */
                                        inspiry_standard_thumbnail();
                                        ?>

                                        <div class="custom-post-actions-listing">
                                            <?php echo do_shortcode('[wp_ulike]'); ?>
                                            <button class="custom-comment-btn"
                                                onclick="window.location='<?php echo esc_url( get_permalink() ); ?>#comments';">
                                                💬 <span class="comment-count"><?php echo get_comments_number(); ?></span>
                                            </button>
                                        </div>

                                    </div>

                                    <div class="post-content-wrapper">
                                        <header class="entry-header">
                                            <span class="cat-links"><?php the_category( ', ' ); ?></span>
                                            <?php get_template_part( 'partials/post/entry-title' ); ?>
                                            <div class="entry-meta">
                                                <span class="entry-meta-item author">
                                                    <?php echo sprintf( '<a class="vcard fn" href="%1$s">%2$s</a>',
                                                        esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ),
                                                        esc_html( get_the_author() )
                                                    ); ?>
                                                </span>
                                                <span class="entry-meta-item">
                                                    <time class="entry-date published" datetime="<?php the_time( 'c' ); ?>">
                                                        <?php the_time( 'M d, Y' ); ?>
                                                    </time>
                                                </span>
                                            </div><!-- .entry-meta -->
                                        </header><!-- .entry-header -->

                                        <div class="entry-summary">
                                            <?php
                                            if ( strpos( get_the_content(), 'more-link' ) === false ) {
                                                the_excerpt();
                                            } else {
                                                the_content( '' );
                                            }
                                            ?>
                                        </div><!-- .entry-summary -->
                                    </div>
                                </article><!-- .hentry -->
                            </div>
                            <?php
                        endwhile;

                        global $wp_query;
                        ?>
                    </div><!-- .blog-masonry -->

                    <div id="loader" class="loader-img-wrapper text-center"
                         data-page-num="<?php echo esc_attr( $wp_query->max_num_pages ); ?>"
                         data-loader-img="<?php echo get_template_directory_uri(); ?>/images/loader.gif">
                    </div>

                    <div class="load-more-wrapper text-center">
                        <a rel="nofollow" id="load-more-btn" class="btn" href="#">
                            <?php esc_html_e('Load More', 'inspiry-candor'); ?>
                        </a>
                        <div id="load-more-msg" class="load-more-msg">
                            <p><?php esc_html_e('No More Posts To Load', 'inspiry-candor'); ?></p>
                        </div>
                    </div>

                    <?php
                    inspiry_pagination( $wp_query );
                else :
                    inspiry_nothing_found();
                endif;
                ?>
                <script>
                // Make the entire like widget box clickable (not just the heart)
                (function () {
                    function handleLikeBoxClick(event) {
                        // Ignore clicks on the comment button
                        if (event.target.closest('.custom-comment-btn')) {
                            return;
                        }

                        // Look for any wp-ulike like box inside the actions container
                        var likeBox = event.target.closest(
                            '.custom-post-actions-listing .wp_ulike_general_class,\
                             .custom-post-actions-listing .wpulike,\
                             .custom-post-actions-listing .wpulike-heart,\
                             .custom-post-actions-listing .wpulike-default'
                        );

                        if (!likeBox) {
                            return;
                        }

                        // If the direct button itself was clicked, let it proceed
                        if (event.target.closest('.wp_ulike_btn, .wpulike-btn, .wpulike_button')) {
                            return;
                        }

                        // Otherwise, trigger the underlying like button
                        var likeBtn = likeBox.querySelector('.wp_ulike_btn, .wpulike-btn, .wpulike_button, button');
                        if (likeBtn) {
                            event.preventDefault();
                            event.stopPropagation();
                            likeBtn.click();
                        }
                    }

                    document.addEventListener('click', handleLikeBoxClick, true);
                })();
                </script>
            </main><!-- .site-main -->
        </div><!-- .content-area -->
    </div><!-- .container -->
</div><!-- .site-content -->