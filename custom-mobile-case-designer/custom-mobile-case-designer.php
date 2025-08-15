<?php
/**
 * Plugin Name:       Custom Mobile Case Designer
 * Plugin URI:        https://example.com/plugins/the-basics/
 * Description:       Allows customers to customize mobile cases.
 * Version:           1.0.0
 * Author:            Jules
 * Author URI:        https://example.com/
 * License:           GPL v2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       custom-mobile-case-designer
 * Domain Path:       /languages
 */

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die;
}

/**
 * The code that runs during plugin activation.
 * This action is documented in includes/class-custom-mobile-case-designer-activator.php
 */
function activate_custom_mobile_case_designer() {
	require_once plugin_dir_path( __FILE__ ) . 'includes/class-custom-mobile-case-designer-activator.php';
	Custom_Mobile_Case_Designer_Activator::activate();
}

/**
 * The code that runs during plugin deactivation.
 * This action is documented in includes/class-custom-mobile-case-designer-deactivator.php
 */
function deactivate_custom_mobile_case_designer() {
	require_once plugin_dir_path( __FILE__ ) . 'includes/class-custom-mobile-case-designer-deactivator.php';
	Custom_Mobile_Case_Designer_Deactivator::deactivate();
}

register_activation_hook( __FILE__, 'activate_custom_mobile_case_designer' );
register_deactivation_hook( __FILE__, 'deactivate_custom_mobile_case_designer' );

/**
 * The core plugin class that is used to define internationalization,
 * admin-specific hooks, and public-facing site hooks.
 */
require plugin_dir_path( __FILE__ ) . 'includes/class-custom-mobile-case-designer.php';

/**
 * Begins execution of the plugin.
 *
 * Since everything within the plugin is registered via hooks,
 * then kicking off the plugin from this point in the file does
 * not affect the page life cycle.
 *
 * @since    1.0.0
 */
function run_custom_mobile_case_designer() {

    $plugin = new Custom_Mobile_Case_Designer();
    $plugin->run();

}
run_custom_mobile_case_designer();
