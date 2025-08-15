<?php

/**
 * Fired during plugin activation
 *
 * @link       https://example.com
 * @since      1.0.0
 *
 * @package    Custom_Mobile_Case_Designer
 * @subpackage Custom_Mobile_Case_Designer/includes
 */

/**
 * Fired during plugin activation.
 *
 * This class defines all code necessary to run during the plugin's activation.
 *
 * @since      1.0.0
 * @package    Custom_Mobile_Case_Designer
 * @subpackage Custom_Mobile_Case_Designer/includes
 * @author     Jules <your-email@example.com>
 */
class Custom_Mobile_Case_Designer_Activator {

    /**
     * Short Description. (use period)
     *
     * Long Description.
     *
     * @since    1.0.0
     */
    public static function activate() {
        // Check if the page already exists
        $page = get_page_by_path('customize');

        if ( ! $page ) {
            // Create post object
            $page_data = array(
                'post_title'    => wp_strip_all_tags( 'Customize' ),
                'post_content'  => '',
                'post_status'   => 'publish',
                'post_author'   => 1,
                'post_type'     => 'page',
                'post_name'     => 'customize',
                'comment_status' => 'closed',
                'ping_status'    => 'closed',
            );

            // Insert the post into the database
            $page_id = wp_insert_post( $page_data );

            if ( $page_id && ! is_wp_error( $page_id ) ) {
                update_option( 'cmcd_customize_page_id', $page_id );
            }
        }
    }

}
