<?php
/**
 * Recommended way to include parent theme styles.
 * (Please see http://codex.wordpress.org/Child_Themes#How_to_Create_a_Child_Theme)
 *
 */  

add_action( 'wp_enqueue_scripts', 'inspiry_candor_child_style' );
				function inspiry_candor_child_style() {
					wp_enqueue_style( 'parent-style', get_template_directory_uri() . '/style.css' );
					wp_enqueue_style( 'child-style', get_stylesheet_directory_uri() . '/style.css', array('parent-style') );
				}

/**
 * Your code goes below.
 */

function remove_comment_fields($fields) {
    unset($fields['url']);
    return $fields;
}
add_filter('comment_form_default_fields', 'remove_comment_fields');



// ❌ Block publishing if no featured image
add_action('transition_post_status', 'block_publish_without_featured_image', 10, 3);

function block_publish_without_featured_image($new_status, $old_status, $post) {
    if (
        $new_status === 'publish' &&
        $old_status !== 'publish' &&
        $post->post_type === 'post' &&
        !has_post_thumbnail($post->ID)
    ) {
        // Revert to draft
        wp_update_post([
            'ID' => $post->ID,
            'post_status' => 'draft'
        ]);

        // Show message after redirect
        add_filter('redirect_post_location', function ($location) {
            return add_query_arg('missing_featured_image', '1', $location);
        });
    }
}

// ⚠️ Show error in admin after redirect
add_action('admin_notices', function () {
    if (isset($_GET['missing_featured_image'])) {
        echo '<div class="notice notice-error is-dismissible">';
        echo '<p><strong>❌ Error:</strong> Featured Image is required before publishing a post.</p>';
        echo '<p>Please add a featured image in the right sidebar and then try publishing again.</p>';
        echo '</div>';
    }
});



// Add to functions.php or via Code Snippets (admin only)
add_action('admin_head', function() {
    if ( isset($_GET['page']) && $_GET['page'] === 'vxcf_leads' ) {
        echo '<style>
            /* Hide only the top menu tab bar */
            h2.nav-tab-wrapper {
                display: none !important;
            }
        </style>';
    }
});


function hide_comment_approve_unapprove_links_and_filters() {
    echo '
    <style>
        /* Hide Approve/Unapprove action links */
        .comment .approve,
        .comment .unapprove {
            display: none !important;
        }

        /* Hide the "Approved" link in the filter tabs (Comments page only) */
        body.edit-comments-php ul.subsubsub li:nth-child(4) {
            display: none !important;
        }
    </style>
    ';
}




function custom_admin_footer_text() {
    echo ' ';
}
add_filter('admin_footer_text', 'custom_admin_footer_text');

function custom_admin_footer_version() {
    return '';
}
add_filter('update_footer', 'custom_admin_footer_version', 11);


function remove_tags_meta_box() {
    remove_meta_box('tagsdiv-post_tag', 'post', 'side');
}
add_action('admin_menu', 'remove_tags_meta_box');




function custom_editor_placeholder_script() {
    wp_enqueue_script(
        'custom-editor-placeholder',
        get_stylesheet_directory_uri() . '/custom-gutenberg.js',
        array('wp-blocks', 'wp-dom-ready', 'wp-edit-post', 'wp-hooks'),
        '1.0',
        true
    );
}
add_action('enqueue_block_editor_assets', 'custom_editor_placeholder_script');




// Hide only "Unapprove" and "Approved" labels in Comments admin
function hide_unapprove_and_approved_labels() {
    echo '
    <style>
        /* Hide "Unapprove" link */
        .comment .unapprove {
            display: none !important;
        }

        /* Hide "Approved" status text */
        .comment .approve {
            display: none !important;
        }
    </style>
    ';
}
add_action( 'admin_head', 'hide_unapprove_and_approved_labels' );

// Hide "Unapprove" + "Approved" labels in comments list 
// and hide "Approved" tab in comments filter
function hide_unapprove_and_approved_everywhere() {
    echo '
    <style>
        /* 🔹 Hide "Unapprove" link in each comment row */
        .comment .unapprove {
            display: none !important;
        }

        /* 🔹 Hide "Approved" status text in each comment row */
        .comment .approve {
            display: none !important;
        }

        /* 🔹 Hide the "Approved (#)" tab in the filter menu */
        body.edit-comments-php ul.subsubsub li.approved {
            display: none !important;
        }
    </style>
    ';
}
add_action( 'admin_head', 'hide_unapprove_and_approved_everywhere' );



function hide_comment_row_action_pipes() {
    wp_enqueue_style('admin-custom', get_template_directory_uri() . '/wp-admin/css/admin.css', array(), '1.0');
}
add_action('admin_enqueue_scripts', 'hide_comment_row_action_pipes');

// Completely hide the "Pending" tab from the Comments admin filter
function remove_pending_from_comment_filters( $views ) {
    if ( isset( $views['moderated'] ) ) {
        unset( $views['moderated'] ); // Remove the Pending tab
    }
    return $views;
}
add_filter( 'comment_status_links', 'remove_pending_from_comment_filters' );
function hide_approve_unapprove_css() {
    echo '<style>
        select#bulk-action-selector-top option[value="approve"],
        select#bulk-action-selector-top option[value="unapprove"],
        select#bulk-action-selector-bottom option[value="approve"],
        select#bulk-action-selector-bottom option[value="unapprove"] {
            display: none !important;
        }
    </style>';
}
add_action('admin_head', 'hide_approve_unapprove_css');


// Remove Screen Options and Help tabs in WordPress admin
add_filter('screen_options_show_screen', '__return_false');
add_action('admin_head', function () {
    echo '<style>#contextual-help-link-wrap, #screen-options-link-wrap { display: none !important; }</style>';
});

