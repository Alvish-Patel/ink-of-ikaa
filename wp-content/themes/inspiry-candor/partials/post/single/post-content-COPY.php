<?php
if ( have_posts() ): while ( have_posts() ): the_post(); ?>
    <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>

        <?php
        /* Display featured image */
        inspiry_standard_thumbnail();
        ?>

        <!-- ✅ Like & Comment Buttons -->
        <div class="custom-post-actions">
            <?php echo do_shortcode('[wp_ulike]'); ?>
            <button class="comment-button" onclick="document.getElementById('comments').scrollIntoView({ behavior: 'smooth' });">
                💬 Comment
            </button>
        </div>

        <header class="entry-header">
            <?php
            /* title */
            get_template_part( 'partials/post/entry-title' );

            /* meta */
            get_template_part( 'partials/post/entry-meta' );
            ?>
        </header>

        <div class="entry-content clearfix">
            <?php
            the_content();

            wp_link_pages( array(
                'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'inspiry-candor' ),
                'after'  => '</div>',
            ) );
            ?>
        </div>

        <?php the_tags( '<footer class="entry-footer"><h4>' . esc_html__( 'Tags', 'inspiry-candor' ) . '</h4><span class="tag-links">', '', '</span></footer>' ); ?>

    </article>
<?php endwhile; endif; ?>
