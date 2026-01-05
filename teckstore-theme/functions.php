<?php
/**
 * TeckStore React Theme functions and definitions
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Enqueue scripts and styles
function teckstore_react_enqueue_scripts() {
    // Only load React app assets if they exist
    $react_css = get_template_directory_uri() . '/dist/assets/index.css';
    $react_js = get_template_directory_uri() . '/dist/assets/index.js';
    
    // Check if built files exist before enqueuing
    if (file_exists(get_template_directory() . '/dist/assets/index.css')) {
        wp_enqueue_style('teckstore-react-css', $react_css, array(), filemtime(get_template_directory() . '/dist/assets/index.css'));
    }
    
    if (file_exists(get_template_directory() . '/dist/assets/index.js')) {
        wp_enqueue_script('teckstore-react-js', $react_js, array(), filemtime(get_template_directory() . '/dist/assets/index.js'), true);
    } else {
        // Fallback to a basic script that will show an error if dist doesn't exist
        wp_add_inline_script('jquery', '
            jQuery(document).ready(function($) {
                $("body").html("<div style=\"padding: 50px; text-align: center;\"><h2>React App Not Found</h2><p>Please build your React/Vite app and place the output in the /dist folder.</p></div>");
            });
        ');
    }
    
    // Enqueue WordPress REST API for WooCommerce integration
    wp_enqueue_script('wp-api');
    
    // Localize script to pass WordPress URLs to React app
    wp_localize_script('teckstore-react-js', 'wpApi', array(
        'root' => esc_url_raw(rest_url()),
        'nonce' => wp_create_nonce('wp_rest'),
        'siteUrl' => home_url(),
        'themeUrl' => get_template_directory_uri(),
        'woocommerce' => array(
            'enabled' => class_exists('WooCommerce'),
            'apiUrl' => class_exists('WooCommerce') ? rest_url('wc/v3/') : null
        )
    ));
}
add_action('wp_enqueue_scripts', 'teckstore_react_enqueue_scripts');

// Disable WordPress default styles that might conflict
function teckstore_remove_default_styles() {
    // Remove any conflicting styles if needed
    wp_dequeue_style('wp-block-library');
    wp_dequeue_style('global-styles');
}
add_action('wp_enqueue_scripts', 'teckstore_remove_default_styles', 100);

// Theme support
function teckstore_theme_setup() {
    // Add theme support for various features
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
    ));
}
add_action('after_setup_theme', 'teckstore_theme_setup');

// Remove admin bar for cleaner React app display
add_filter('show_admin_bar', '__return_false');

// WooCommerce integration functions
if (class_exists('WooCommerce')) {
    // Add WooCommerce support
    add_theme_support('woocommerce');
    
    // Remove WooCommerce styles if React app has its own
    add_filter('woocommerce_enqueue_styles', '__return_empty_array');
    
    // Optional: Add custom WooCommerce API endpoints
    function teckstore_add_woocommerce_endpoints() {
        // This would allow React app to communicate with WooCommerce
        // Implementation depends on specific needs
    }
    add_action('init', 'teckstore_add_woocommerce_endpoints');
}

// Custom REST API endpoint for products (if WooCommerce is active)
function teckstore_register_products_endpoint() {
    register_rest_route('teckstore/v1', '/products', array(
        'methods' => 'GET',
        'callback' => 'teckstore_get_products',
        'permission_callback' => '__return_true',
    ));
}
add_action('rest_api_init', 'teckstore_register_products_endpoint');

function teckstore_get_products($request) {
    if (class_exists('WooCommerce')) {
        // Fetch products from WooCommerce
        $products = wc_get_products(array(
            'limit' => 20,
            'status' => 'publish'
        ));
        
        $formatted_products = array();
        
        foreach ($products as $product) {
            $formatted_products[] = array(
                'id' => $product->get_id(),
                'name' => $product->get_name(),
                'price' => $product->get_price(),
                'regular_price' => $product->get_regular_price(),
                'sale_price' => $product->get_sale_price(),
                'description' => $product->get_description(),
                'short_description' => $product->get_short_description(),
                'images' => array_map(function($image) {
                    return array(
                        'src' => wp_get_attachment_url($image->get_id()),
                        'alt' => $image->get_alt()
                    );
                }, $product->get_gallery_image_ids()),
                'featured_image' => array(
                    'src' => wp_get_attachment_url($product->get_image_id()),
                    'alt' => get_post_meta($product->get_image_id(), '_wp_attachment_image_alt', true)
                ),
                'categories' => wp_get_post_terms($product->get_id(), 'product_cat', array('fields' => 'names')),
                'tags' => wp_get_post_terms($product->get_id(), 'product_tag', array('fields' => 'names')),
                'in_stock' => $product->is_in_stock(),
                'stock_quantity' => $product->get_stock_quantity(),
                'sku' => $product->get_sku()
            );
        }
        
        return new WP_REST_Response($formatted_products, 200);
    } else {
        return new WP_REST_Response(array('error' => 'WooCommerce not installed'), 404);
    }
}
?>