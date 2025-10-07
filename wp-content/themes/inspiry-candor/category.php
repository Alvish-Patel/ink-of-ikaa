<?php
/*
 * Category archive page
 */
get_header(); ?>

    <div class="category-section">
        <div class="container">
            <h3 class="category-title"><?php single_cat_title(); ?></h3>
			<?php echo category_description(); ?>
        </div>
    </div>

<?php
$inspiry_blog_variation = get_theme_mod( 'inspiry_blog_layout', 'one' );

get_template_part( 'partials/blog-' . $inspiry_blog_variation );

get_footer();