<?php

/**
 * The admin-specific functionality of the plugin.
 *
 * @link       https://example.com
 * @since      1.0.0
 *
 * @package    Custom_Mobile_Case_Designer
 * @subpackage Custom_Mobile_Case_Designer/admin
 */

/**
 * The admin-specific functionality of the plugin.
 *
 * Defines the plugin name, version, and two examples hooks for how to
 * enqueue the admin-specific stylesheet and JavaScript.
 *
 * @package    Custom_Mobile_Case_Designer
 * @subpackage Custom_Mobile_Case_Designer/admin
 * @author     Jules <your-email@example.com>
 */
class Custom_Mobile_Case_Designer_Admin {

    /**
     * The ID of this plugin.
     *
     * @since    1.0.0
     * @access   private
     * @var      string    $plugin_name    The ID of this plugin.
     */
    private $plugin_name;

    /**
     * The version of this plugin.
     *
     * @since    1.0.0
     * @access   private
     * @var      string    $version    The current version of this plugin.
     */
    private $version;

    /**
     * Initialize the class and set its properties.
     *
     * @since    1.0.0
     * @param      string    $plugin_name       The name of this plugin.
     * @param      string    $version    The version of this plugin.
     */
    public function __construct( $plugin_name, $version ) {

        $this->plugin_name = $plugin_name;
        $this->version = $version;

    }

    /**
     * Register the stylesheets for the admin area.
     *
     * @since    1.0.0
     * @param    string    $hook    The current admin page.
     */
    public function enqueue_styles( $hook ) {

        if ( 'post.php' != $hook && 'post-new.php' != $hook ) {
            return;
        }

        wp_enqueue_style( $this->plugin_name, plugin_dir_url( __FILE__ ) . 'css/custom-mobile-case-designer-admin.css', array(), $this->version, 'all' );

    }

    /**
     * Register the JavaScript for the admin area.
     *
     * @since    1.0.0
     * @param    string    $hook    The current admin page.
     */
    public function enqueue_scripts( $hook ) {

        if ( 'post.php' != $hook && 'post-new.php' != $hook ) {
            return;
        }

        wp_enqueue_script( 'fabric-js', plugin_dir_url( __FILE__ ) . '../../public/js/fabric.min.js', array(), '5.3.0', true );
        wp_enqueue_script( $this->plugin_name, plugin_dir_url( __FILE__ ) . 'js/custom-mobile-case-designer-admin.js', array( 'jquery', 'fabric-js' ), $this->version, true );
    }

    /**
     * Add meta box to the product edit page.
     *
     * @since    1.0.0
     */
    public function add_meta_box() {
        add_meta_box(
            'cmcd_customization_area',
            __( 'Customization Area', 'custom-mobile-case-designer' ),
            array( $this, 'render_meta_box' ),
            'product',
            'normal',
            'high'
        );
    }

    /**
     * Render the meta box.
     *
     * @since    1.0.0
     */
    public function render_meta_box( $post ) {
        // Add a nonce field so we can check for it later.
        wp_nonce_field( 'cmcd_save_customization_area', 'cmcd_customization_area_nonce' );

        $customization_data = get_post_meta( $post->ID, '_cmcd_customization_area', true );
        $image_id = get_post_thumbnail_id( $post->ID );
        $image_url = wp_get_attachment_image_url( $image_id, 'full' );

        ?>
        <div id="cmcd-customization-area-container" style="position: relative;">
            <?php if ( $image_url ) : ?>
                <img id="cmcd-product-image" src="<?php echo esc_url( $image_url ); ?>" style="max-width: 100%; height: auto;">
                <canvas id="cmcd-admin-canvas" style="position: absolute; top: 0; left: 0;"></canvas>
            <?php else : ?>
                <p><?php _e( 'Please set a featured image for the product first.', 'custom-mobile-case-designer' ); ?></p>
            <?php endif; ?>
        </div>

        <input type="hidden" id="cmcd_customization_data" name="cmcd_customization_data" value="<?php echo esc_attr( json_encode( $customization_data ) ); ?>">
        <input type="hidden" id="cmcd_image_id" name="cmcd_image_id" value="<?php echo esc_attr( $image_id ); ?>">
        <?php
    }

    /**
     * Save the meta box data.
     *
     * @since    1.0.0
     * @param    int    $post_id    The ID of the post being saved.
     */
    public function save_meta_box( $post_id ) {
        // Check if our nonce is set.
        if ( ! isset( $_POST['cmcd_customization_area_nonce'] ) ) {
            return;
        }

        // Verify that the nonce is valid.
        if ( ! wp_verify_nonce( $_POST['cmcd_customization_area_nonce'], 'cmcd_save_customization_area' ) ) {
            return;
        }

        // If this is an autosave, our form has not been submitted, so we don't want to do anything.
        if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
            return;
        }

        // Check the user's permissions.
        if ( isset( $_POST['post_type'] ) && 'product' == $_POST['post_type'] ) {
            if ( ! current_user_can( 'edit_product', $post_id ) ) {
                return;
            }
        }

        // Sanitize user input.
        $customization_data = json_decode( stripslashes( $_POST['cmcd_customization_data'] ), true );

        // Update the meta field in the database.
        update_post_meta( $post_id, '_cmcd_customization_area', $customization_data );
    }
}
