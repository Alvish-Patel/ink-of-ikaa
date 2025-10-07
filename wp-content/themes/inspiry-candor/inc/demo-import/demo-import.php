<?php
if ( ! function_exists( 'inspiry_import_files' ) ) :
	/**
	 * Demo contents files path
	 */
	function inspiry_import_files() {

		return array(
			array(
				'import_file_name'             => esc_html__( 'Candor Demo Content Import', 'inspiry-candor' ),
				'local_import_file'            => trailingslashit( get_template_directory() ) . 'inc/demo-import/import-files/demo-content.xml',
				'local_import_widget_file'     => trailingslashit( get_template_directory() ) . 'inc/demo-import/import-files/widgets.wie',
				'local_import_customizer_file' => trailingslashit( get_template_directory() ) . 'inc/demo-import/import-files/customizer.dat',
				'import_preview_image_url'     => get_stylesheet_directory_uri() . '/screenshot.png',
				'import_notice'                => esc_html__( 'After you import this demo, you will have to setup the permalinks settings to Post name from Settings > Permalinks page.', 'inspiry-candor' ),
			)
		);
	}

	add_filter( 'pt-ocdi/import_files', 'inspiry_import_files' );
endif;


// Disable branding notice at the end of import.
add_filter( 'pt-ocdi/disable_pt_branding', '__return_true' );