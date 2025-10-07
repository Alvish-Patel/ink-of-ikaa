<?php
/**
 * Home hero section: image left, content right
 * Visible on home/front blog page only
 */
if ( ! is_home() ) {
    return;
}
?>

<section class="home-hero container">
    <div class="row">
        <div class="col-sm-6 hero-left">
            <?php
            // Set your target URL here
            $target_url = 'http://inkofikaa.com/behind-the-ink/'; // 🔁 Replace with your desired URL

            // Allow site owners to set an image from Customizer; fallback to first featured image of latest post
            $image_id = get_theme_mod( 'home_hero_image_id' );
            $img_html = '';

            if ( $image_id ) {
                $img = wp_get_attachment_image( $image_id, 'large', false, array( 'class' => 'img-responsive' ) );
                $img_html = '<a href="' . esc_url( $target_url ) . '">' . $img . '</a>';
            } else {
                $latest = get_posts( array( 'numberposts' => 1 ) );
                if ( $latest ) {
                    $img = get_the_post_thumbnail( $latest[0]->ID, 'large', array( 'class' => 'img-responsive' ) );
                    $img_html = '<a href="' . esc_url( $target_url ) . '">' . $img . '</a>';
                }
            }

            echo $img_html ? $img_html : '<div class="hero-image-placeholder"></div>';
            ?>
        </div>

        <div class="col-sm-6 hero-right">
            <h1 class="hero-title">
                <?php echo esc_html( get_theme_mod( 'home_hero_title', __( "I'm an Entrepreneur & Writer", 'inspiry-candor' ) ) ); ?>
            </h1>
            <p class="hero-subtitle">
                <?php echo esc_html( get_theme_mod( 'home_hero_subtitle', __( 'I am passionate about sharing my thoughts and I try to make my life more productive based on the feedback I get.', 'inspiry-candor' ) ) ); ?>
            </p>
        </div>
    </div>
</section>