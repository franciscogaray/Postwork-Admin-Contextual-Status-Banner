<?php
/**
 * Plugin Name: Woven & Wild Admin Contextual Status Banner
 * Description: Displays a high-visibility warning banner for Draft, Pending, or Private content.
 * Version: 1.0.0
 * Author: Francisco Garay
 * Text Domain: woven-wild-banner
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Main function to render the status banner.
 * Linked to wp_body_open to ensure it appears at the top of the page.
 */
function ww_render_status_banner() {
    // Permission Check: Only for users who can edit posts.
    if ( ! current_user_can( 'edit_posts' ) ) {
        return;
    }

    // Context Check: Only on single posts, pages, or products.
    if ( ! is_singular() ) {
        return;
    }

    $post_id = get_the_ID();
    $status  = get_post_status( $post_id );
    $allowed_statuses = array( 'draft', 'pending', 'private' );

    // Status Check: Only show for specific non-published statuses.
    if ( ! in_array( $status, $allowed_statuses ) ) {
        return;
    }

    // Prepare dynamic labels and editor link.
    $status_label = strtoupper( str_replace( '-', ' ', $status ) );
    $edit_link    = get_edit_post_link( $post_id );

    // Output the Banner.
    ?>
    <style>
        :root {
            --ww-banner-bg: #FF8C00; /* Safety Orange */
            --ww-banner-text: #000000;
        }
        #ww-status-banner {
            background-color: var(--ww-banner-bg);
            color: var(--ww-banner-text);
            text-align: center;
            padding: 12px 20px;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Oxygen-Sans, Ubuntu, Cantarell, "Helvetica Neue", sans-serif;
            font-weight: bold;
            font-size: 14px;
            position: sticky;
            top: 0;
            z-index: 99998; /* Ensures visibility without obscuring WP Admin Bar */
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 15px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
            width: 100%;
            box-sizing: border-box;
        }
        /* Offset for WP Admin Bar visibility */
        .admin-bar #ww-status-banner {
            top: 32px;
        }
        #ww-status-banner a {
            color: var(--ww-banner-text);
            text-decoration: underline;
            background: rgba(255,255,255,0.3);
            padding: 4px 10px;
            border-radius: 4px;
            transition: background 0.2s;
        }
        #ww-status-banner a:hover {
            background: rgba(255,255,255,0.5);
        }
        @media screen and (max-width: 782px) {
            .admin-bar #ww-status-banner { top: 46px; }
            #ww-status-banner { flex-direction: column; gap: 5px; font-size: 12px; }
        }
    </style>

    <div id="ww-status-banner">
        <span>⚠️ PREVIEWING <?php echo esc_html( $status_label ); ?> CONTENT</span>
        <a href="<?php echo esc_url( $edit_link ); ?>">Return to Editor</a>
    </div>
    <?php
}

// Hook into wp_body_open for optimized performance.
add_action( 'wp_body_open', 'ww_render_status_banner' );