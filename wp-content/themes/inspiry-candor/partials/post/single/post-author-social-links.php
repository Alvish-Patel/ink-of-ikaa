<?php
if ( function_exists( 'inspiry_author_social_profiles' ) ) {
	echo wp_kses_post( inspiry_author_social_profiles() );
}