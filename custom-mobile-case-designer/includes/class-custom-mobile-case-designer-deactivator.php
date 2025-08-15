<?php

/**
 * Fired during plugin deactivation
 *
 * @link       https://example.com
 * @since      1.0.0
 *
 * @package    Custom_Mobile_Case_Designer
 * @subpackage Custom_Mobile_Case_Designer/includes
 */

/**
 * Fired during plugin deactivation.
 *
 * This class defines all code necessary to run during the plugin's deactivation.
 *
 * @since      1.0.0
 * @package    Custom_Mobile_Case_Designer
 * @subpackage Custom_Mobile_Case_Designer/includes
 * @author     Jules <your-email@example.com>
 */
class Custom_Mobile_Case_Designer_Deactivator {

    /**
     * Short Description. (use period)
     *
     * Long Description.
     *
     * @since    1.0.0
     */
    public static function deactivate() {
        // For example, you could delete the page on deactivation:
        // $customize_page_id = get_option( 'cmcd_customize_page_id' );
        // if ( $customize_page_id ) {
        //     wp_delete_post( $customize_page_id, true );
        //     delete_option( 'cmcd_customize_page_id' );
        // }
    }

}
