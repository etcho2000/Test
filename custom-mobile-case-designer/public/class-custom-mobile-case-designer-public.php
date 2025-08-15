<?php

/**
 * The public-facing functionality of the plugin.
 *
 * @link       https://example.com
 * @since      1.0.0
 *
 * @package    Custom_Mobile_Case_Designer
 * @subpackage Custom_Mobile_Case_Designer/public
 */

/**
 * The public-facing functionality of the plugin.
 *
 * Defines the plugin name, version, and two examples hooks for how to
 * enqueue the public-facing stylesheet and JavaScript.
 *
 * @package    Custom_Mobile_Case_Designer
 * @subpackage Custom_Mobile_Case_Designer/public
 * @author     Jules <your-email@example.com>
 */
class Custom_Mobile_Case_Designer_Public {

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
     * @param      string    $plugin_name       The name of the plugin.
     * @param      string    $version    The version of this plugin.
     */
    public function __construct( $plugin_name, $version ) {

        $this->plugin_name = $plugin_name;
        $this->version = $version;

    }

    /**
     * Register the stylesheets for the public-facing side of the site.
     *
     * @since    1.0.0
     */
    public function enqueue_styles() {

        // Only load on the customize page
        $customize_page_id = get_option( 'cmcd_customize_page_id' );
        if ( is_page( $customize_page_id ) ) {
            wp_enqueue_style( $this->plugin_name, plugin_dir_url( __FILE__ ) . 'css/custom-mobile-case-designer-public.css', array(), $this->version, 'all' );
        }

    }

    /**
     * Register the JavaScript for the public-facing side of the site.
     *
     * @since    1.0.0
     */
    public function enqueue_scripts() {

        // Only load on the customize page
        $customize_page_id = get_option( 'cmcd_customize_page_id' );
        if ( is_page( $customize_page_id ) ) {
            // Enqueue Fabric.js
            wp_enqueue_script( 'fabric-js', plugin_dir_url( __FILE__ ) . 'js/fabric.min.js', array(), '5.3.0', true );

            // Enqueue our custom script
            wp_enqueue_script( $this->plugin_name, plugin_dir_url( __FILE__ ) . 'js/custom-mobile-case-designer-public.js', array( 'jquery', 'fabric-js' ), $this->version, true );
        }

    }

    /**
     * Add "Customize" button to the single product page.
     *
     * @since    1.0.0
     */
    public function add_customize_button() {
        // For now, the link is a placeholder. We will create the customization page in the next step.
        $product_id = get_the_ID();
        $customize_page_id = get_option( 'cmcd_customize_page_id' );
        if ( ! $customize_page_id ) {
            return;
        }
        $customize_page_url = get_permalink( $customize_page_id );
        $customize_url = add_query_arg( 'product_id', $product_id, $customize_page_url );
        echo '<a href="' . esc_url( $customize_url ) . '" class="button customize-button">' . __( 'Customize', 'custom-mobile-case-designer' ) . '</a>';
    }

    /**
     * Use custom template for the "Customize" page.
     *
     * @since    1.0.0
     * @param    string    $template    The path of the template to include.
     * @return   string    The path of the new template.
     */
    public function use_customize_template( $template ) {
        $customize_page_id = get_option( 'cmcd_customize_page_id' );
        if ( is_page( $customize_page_id ) ) {
            $new_template = plugin_dir_path( dirname( __FILE__ ) ) . 'templates/customize-page-template.php';
            if ( '' != $new_template ) {
                return $new_template;
            }
        }
        return $template;
    }

    /**
     * Get clipart categories.
     *
     * @since    1.0.0
     */
    public function get_clipart_categories() {
        $terms = get_terms( array(
            'taxonomy' => 'cmcd_clipart_category',
            'hide_empty' => false,
        ) );
        wp_send_json_success( $terms );
    }

    /**
     * Get clipart images.
     *
     * @since    1.0.0
     */
    public function get_clipart_images() {
        $category_id = intval( $_POST['category_id'] );
        $args = array(
            'post_type' => 'cmcd_clipart',
            'posts_per_page' => -1,
            'tax_query' => array(
                array(
                    'taxonomy' => 'cmcd_clipart_category',
                    'field'    => 'term_id',
                    'terms'    => $category_id,
                ),
            ),
        );
        $posts = get_posts( $args );
        $images = array();
        foreach ( $posts as $post ) {
            $images[] = array(
                'id'  => $post->ID,
                'url' => get_the_post_thumbnail_url( $post->ID, 'full' ),
            );
        }
        wp_send_json_success( $images );
    }

    /**
     * Save customized design.
     *
     * @since    1.0.0
     */
    public function save_customized_design() {
        $upload_dir = wp_upload_dir();
        $customize_dir = $upload_dir['basedir'] . '/customize';
        if ( ! file_exists( $customize_dir ) ) {
            wp_mkdir_p( $customize_dir );
        }

        $image_data = $_POST['image_data'];
        $image_data = str_replace( 'data:image/png;base64,', '', $image_data );
        $image_data = str_replace( ' ', '+', $image_data );
        $decoded_image = base64_decode( $image_data );
        $filename = 'design-' . time() . '.png';
        $filepath = $customize_dir . '/' . $filename;
        file_put_contents( $filepath, $decoded_image );

        $fileurl = $upload_dir['baseurl'] . '/customize/' . $filename;
        wp_send_json_success( array( 'url' => $fileurl ) );
    }

    /**
     * Add custom design data to cart item.
     *
     * @since    1.0.0
     */
    public function add_cart_item_data( $cart_item_data, $product_id ) {
        if ( isset( $_POST['cmcd_design_url'] ) ) {
            $cart_item_data['cmcd_design_url'] = sanitize_text_field( $_POST['cmcd_design_url'] );
        }
        return $cart_item_data;
    }

    /**
     * Display custom design thumbnail in cart.
     *
     * @since    1.0.0
     */
    public function cart_item_thumbnail( $product_thumbnail, $cart_item, $cart_item_key ) {
        if ( isset( $cart_item['cmcd_design_url'] ) ) {
            $product_thumbnail = '<img src="' . esc_url( $cart_item['cmcd_design_url'] ) . '" width="100" />';
        }
        return $product_thumbnail;
    }

    /**
     * Save custom design url to order item meta.
     *
     * @since    1.0.0
     */
    public function save_design_to_order_item_meta( $item, $cart_item_key, $values, $order ) {
        if ( isset( $values['cmcd_design_url'] ) ) {
            $item->add_meta_data( '_cmcd_design_url', $values['cmcd_design_url'] );
        }
    }
}
