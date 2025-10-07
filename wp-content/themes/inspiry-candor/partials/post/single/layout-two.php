<div class="row">
    <div class="col-md-8 <?php candor_content_width('default-sidebar'); ?>">
        <div id="primary" class="content-area">
            <main id="main" class="site-main" >
                <?php
                /* Single Post Content */
                get_template_part( 'partials/post/single/post-content' );

                /* Post Social Share Links  */
                get_template_part( 'partials/post/single/post-social-share-links' );

                /* Related Posts */
                get_template_part( 'partials/post/single/related-posts' );

                /* Posts Author */
                get_template_part( 'partials/post/single/post-author' );

                /* Post Navigation */
                get_template_part( 'partials/post/single/post-navigation' );

                /* comments */
                get_template_part( 'partials/post/entry-comments' );
                ?>
            </main><!-- .site-main -->
        </div><!-- .content-area -->
    </div><!-- .col-md-8 -->
    <?php get_sidebar(); ?>
</div><!-- .row -->
