<?php

/**
 * The file that defines the core plugin class
 *
 * A class definition that includes attributes and functions used across both the
 * public-facing side of the site and the admin area.
 *
 * @link       https://example.com
 * @since      1.0.0
 *
 * @package    Custom_Mobile_Case_Designer
 * @subpackage Custom_Mobile_Case_Designer/includes
 */

/**
 * The core plugin class.
 *
 * This is used to define internationalization, admin-specific hooks, and
 * public-facing site hooks.
 *
 * Also maintains the unique identifier of this plugin as well as the current
 * version of the plugin.
 *
 * @since      1.0.0
 * @package    Custom_Mobile_Case_Designer
 * @subpackage Custom_Mobile_Case_Designer/includes
 * @author     Jules <your-email@example.com>
 */
class Custom_Mobile_Case_Designer {

    /**
     * The loader that's responsible for maintaining and registering all hooks that power
     * the plugin.
     *
     * @since    1.0.0
     * @access   protected
     * @var      Custom_Mobile_Case_Designer_Loader    $loader    Maintains and registers all hooks for the plugin.
     */
    protected $loader;

    /**
     * The unique identifier of this plugin.
     *
     * @since    1.0.0
     * @access   protected
     * @var      string    $plugin_name    The string used to uniquely identify this plugin.
     */
    protected $plugin_name;

    /**
     * The current version of the plugin.
     *
     * @since    1.0.0
     * @access   protected
     * @var      string    $version    The current version of the plugin.
     */
    protected $version;

    /**
     * Define the core functionality of the plugin.
     *
     * Set the plugin name and the plugin version that can be used throughout the plugin.
     * Load the dependencies, define the locale, and set the hooks for the admin area and
     * the public-facing side of the site.
     *
     * @since    1.0.0
     */
    public function __construct() {
        if ( defined( 'CUSTOM_MOBILE_CASE_DESIGNER_VERSION' ) ) {
            $this->version = CUSTOM_MOBILE_CASE_DESIGNER_VERSION;
        } else {
            $this->version = '1.0.0';
        }
        $this->plugin_name = 'custom-mobile-case-designer';

        $this->load_dependencies();
        $this->set_locale();
        $this->define_admin_hooks();
        $this->define_public_hooks();

    }

    /**
     * Load the required dependencies for this plugin.
     *
     * Include the following files that make up the plugin:
     *
     * - Custom_Mobile_Case_Designer_Loader. Orchestrates the hooks of the plugin.
     * - Custom_Mobile_Case_Designer_i18n. Defines internationalization functionality.
     * - Custom_Mobile_Case_Designer_Admin. Defines all hooks for the admin area.
     * - Custom_Mobile_Case_Designer_Public. Defines all hooks for the public side of the site.
     *
     * Create an instance of the loader which will be used to register the hooks
     * with WordPress.
     *
     * @since    1.0.0
     * @access   private
     */
    private function load_dependencies() {

        /**
         * The class responsible for orchestrating the actions and filters of the
         * core plugin.
         */
        require_once plugin_dir_path( dirname( __FILE__ ) ) . 'includes/class-custom-mobile-case-designer-loader.php';

        /**
         * The class responsible for defining internationalization functionality
         * of the plugin.
         */
        require_once plugin_dir_path( dirname( __FILE__ ) ) . 'includes/class-custom-mobile-case-designer-i18n.php';

        /**
         * The class responsible for defining all actions that occur in the admin area.
         */
        require_once plugin_dir_path( dirname( __FILE__ ) ) . 'admin/class-custom-mobile-case-designer-admin.php';

        /**
         * The class responsible for defining all actions that occur in the public-facing
         * side of the site.
         */
        require_once plugin_dir_path( dirname( __FILE__ ) ) . 'public/class-custom-mobile-case-designer-public.php';

        $this->loader = new Custom_Mobile_Case_Designer_Loader();

    }

    /**
     * Define the locale for this plugin for internationalization.
     *
     * Uses the Custom_Mobile_Case_Designer_i18n class in order to set the domain and to register the hook
     * with WordPress.
     *
     * @since    1.0.0
     * @access   private
     */
    private function set_locale() {

        $plugin_i18n = new Custom_Mobile_Case_Designer_i18n();

        $this->loader->add_action( 'plugins_loaded', $plugin_i18n, 'load_plugin_textdomain' );

    }

    /**
     * Register all of the hooks related to the admin area functionality
     * of the plugin.
     *
     * @since    1.0.0
     * @access   private
     */
    private function define_admin_hooks() {

        $plugin_admin = new Custom_Mobile_Case_Designer_Admin( $this->get_plugin_name(), $this->get_version() );

        $this->loader->add_action( 'admin_enqueue_scripts', $plugin_admin, 'enqueue_styles' );
        $this->loader->add_action( 'admin_enqueue_scripts', $plugin_admin, 'enqueue_scripts' );
        $this->loader->add_action( 'add_meta_boxes', $plugin_admin, 'add_meta_box' );
        $this->loader->add_action( 'woocommerce_process_product_meta', $plugin_admin, 'save_meta_box' );
    }

    /**
     * Register all of the hooks related to the public-facing functionality
     * of the plugin.
     *
     * @since    1.0.0
     * @access   private
     */
    private function define_public_hooks() {

        $plugin_public = new Custom_Mobile_Case_Designer_Public( $this->get_plugin_name(), $this->get_version() );

        $this->loader->add_action( 'wp_enqueue_scripts', $plugin_public, 'enqueue_styles' );
        $this->loader->add_action( 'wp_enqueue_scripts', $plugin_public, 'enqueue_scripts' );

        // Add customize button to product page
        $this->loader->add_action( 'woocommerce_single_product_summary', $plugin_public, 'add_customize_button', 31 );

        // Use custom template for customize page
        $this->loader->add_filter( 'template_include', $plugin_public, 'use_customize_template' );

        // Setup post types
        $this->loader->add_action( 'init', $this, 'setup_post_types' );

        // AJAX handlers
        $this->loader->add_action( 'wp_ajax_get_clipart_categories', $plugin_public, 'get_clipart_categories' );
        $this->loader->add_action( 'wp_ajax_nopriv_get_clipart_categories', $plugin_public, 'get_clipart_categories' );
        $this->loader->add_action( 'wp_ajax_get_clipart_images', $plugin_public, 'get_clipart_images' );
        $this->loader->add_action( 'wp_ajax_nopriv_get_clipart_images', $plugin_public, 'get_clipart_images' );
        $this->loader->add_action( 'wp_ajax_save_customized_design', $plugin_public, 'save_customized_design' );
        $this->loader->add_action( 'wp_ajax_nopriv_save_customized_design', $plugin_public, 'save_customized_design' );

        // WooCommerce hooks
        $this->loader->add_filter( 'woocommerce_add_cart_item_data', $plugin_public, 'add_cart_item_data', 10, 2 );
        $this->loader->add_filter( 'woocommerce_cart_item_thumbnail', $plugin_public, 'cart_item_thumbnail', 10, 3 );
        $this->loader->add_action( 'woocommerce_checkout_create_order_line_item', $plugin_public, 'save_design_to_order_item_meta', 10, 4 );
    }

    /**
     * Setup custom post types and taxonomies.
     *
     * @since    1.0.0
     */
    public function setup_post_types() {
        // Clipart custom post type
        $labels = array(
            'name'               => _x( 'Clipart', 'post type general name', 'custom-mobile-case-designer' ),
            'singular_name'      => _x( 'Clipart', 'post type singular name', 'custom-mobile-case-designer' ),
            'menu_name'          => _x( 'Clipart', 'admin menu', 'custom-mobile-case-designer' ),
            'name_admin_bar'     => _x( 'Clipart', 'add new on admin bar', 'custom-mobile-case-designer' ),
            'add_new'            => _x( 'Add New', 'Clipart', 'custom-mobile-case-designer' ),
            'add_new_item'       => __( 'Add New Clipart', 'custom-mobile-case-designer' ),
            'new_item'           => __( 'New Clipart', 'custom-mobile-case-designer' ),
            'edit_item'          => __( 'Edit Clipart', 'custom-mobile-case-designer' ),
            'view_item'          => __( 'View Clipart', 'custom-mobile-case-designer' ),
            'all_items'          => __( 'All Clipart', 'custom-mobile-case-designer' ),
            'search_items'       => __( 'Search Clipart', 'custom-mobile-case-designer' ),
            'parent_item_colon'  => __( 'Parent Clipart:', 'custom-mobile-case-designer' ),
            'not_found'          => __( 'No clipart found.', 'custom-mobile-case-designer' ),
            'not_found_in_trash' => __( 'No clipart found in Trash.', 'custom-mobile-case-designer' )
        );

        $args = array(
            'labels'             => $labels,
            'public'             => true,
            'publicly_queryable' => true,
            'show_ui'            => true,
            'show_in_menu'       => true,
            'query_var'          => true,
            'rewrite'            => array( 'slug' => 'clipart' ),
            'capability_type'    => 'post',
            'has_archive'        => true,
            'hierarchical'       => false,
            'menu_position'      => null,
            'supports'           => array( 'title', 'thumbnail' ),
            'menu_icon'          => 'dashicons-art'
        );

        register_post_type( 'cmcd_clipart', $args );

        // Clipart categories taxonomy
        $labels = array(
            'name'              => _x( 'Clipart Categories', 'taxonomy general name', 'custom-mobile-case-designer' ),
            'singular_name'     => _x( 'Clipart Category', 'taxonomy singular name', 'custom-mobile-case-designer' ),
            'search_items'      => __( 'Search Clipart Categories', 'custom-mobile-case-designer' ),
            'all_items'         => __( 'All Clipart Categories', 'custom-mobile-case-designer' ),
            'parent_item'       => __( 'Parent Clipart Category', 'custom-mobile-case-designer' ),
            'parent_item_colon' => __( 'Parent Clipart Category:', 'custom-mobile-case-designer' ),
            'edit_item'         => __( 'Edit Clipart Category', 'custom-mobile-case-designer' ),
            'update_item'       => __( 'Update Clipart Category', 'custom-mobile-case-designer' ),
            'add_new_item'      => __( 'Add New Clipart Category', 'custom-mobile-case-designer' ),
            'new_item_name'     => __( 'New Clipart Category Name', 'custom-mobile-case-designer' ),
            'menu_name'         => __( 'Clipart Categories', 'custom-mobile-case-designer' ),
        );

        $args = array(
            'hierarchical'      => true,
            'labels'            => $labels,
            'show_ui'           => true,
            'show_admin_column' => true,
            'query_var'         => true,
            'rewrite'           => array( 'slug' => 'clipart-category' ),
        );

        register_taxonomy( 'cmcd_clipart_category', array( 'cmcd_clipart' ), $args );
    }

    /**
     * Run the loader to execute all of the hooks with WordPress.
     *
     * @since    1.0.0
     */
    public function run() {
        $this->loader->run();
    }

    /**
     * The name of the plugin used to uniquely identify it within the context of
     * WordPress and to define internationalization functionality.
     *
     * @since     1.0.0
     * @return    string    The name of the plugin.
     */
    public function get_plugin_name() {
        return $this->plugin_name;
    }

    /**
     * The reference to the class that orchestrates the hooks with the plugin.
     *
     * @since     1.0.0
     * @return    Custom_Mobile_Case_Designer_Loader    Orchestrates the hooks of the plugin.
     */
    public function get_loader() {
        return $this->loader;
    }

    /**
     * Retrieve the version number of the plugin.
     *
     * @since     1.0.0
     * @return    string    The version number of the plugin.
     */
    public function get_version() {
        return $this->version;
    }

}
