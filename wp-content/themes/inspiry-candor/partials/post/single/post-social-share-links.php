<?php
if ( 'show' === get_theme_mod( 'inspiry_social_share' ) && function_exists( 'inspiry_social_sharing_buttons' ) ) {
	echo wp_kses_post( inspiry_social_sharing_buttons() );
}