<?php
/**
 * React App Theme functions and definitions
 */

// Theme setup
function react_app_theme_setup() {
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
add_action('after_setup_theme', 'react_app_theme_setup');

// Enqueue React app assets from /dist folder
function react_app_theme_enqueue_scripts() {
    // Set a default timestamp for cache busting
    $timestamp = time();
    
    // Update timestamp if we can find a main React JS file
    $main_js_path = get_template_directory() . '/dist/main.js';
    if (file_exists($main_js_path)) {
        $timestamp = filemtime($main_js_path);
    } else {
        // Try other common React build file names
        $react_js_files = array('bundle.js', 'app.js', 'main.js', 'index.js');
        foreach ($react_js_files as $file) {
            $path = get_template_directory() . '/dist/' . $file;
            if (file_exists($path)) {
                $timestamp = filemtime($path);
                break;
            }
        }
    }
    
    // Enqueue React CSS file if it exists
    if (file_exists(get_template_directory() . '/dist/style.css')) {
        wp_enqueue_style('react-app-css', get_template_directory_uri() . '/dist/style.css', array(), $timestamp, 'all');
    }
    
    // Enqueue React JS file
    if (file_exists(get_template_directory() . '/dist/main.js')) {
        wp_enqueue_script('react-app-js', get_template_directory_uri() . '/dist/main.js', array(), $timestamp, true);
    } else {
        // If main.js doesn't exist, try common React build file names
        $react_js_files = array('bundle.js', 'app.js', 'main.js', 'index.js');
        foreach ($react_js_files as $file) {
            if (file_exists(get_template_directory() . '/dist/' . $file)) {
                wp_enqueue_script('react-app-js', get_template_directory_uri() . '/dist/' . $file, array(), $timestamp, true);
                break;
            }
        }
    }
    
    // Enqueue WooCommerce integration script
    wp_enqueue_script('woocommerce-integration-js', get_template_directory_uri() . '/woocommerce-integration.js', array('react-app-js'), $timestamp, true);
    
    // Localize script to pass WordPress data to React app if needed
    wp_localize_script('react-app-js', 'wpApi', array(
        'root' => esc_url_raw(rest_url()),
        'nonce' => wp_create_nonce('wp_rest'),
        'siteName' => get_bloginfo('name'),
        'homeUrl' => home_url('/'),
        'themeUrl' => get_template_directory_uri(),
    ));
}
add_action('wp_enqueue_scripts', 'react_app_theme_enqueue_scripts');

// Register navigation menus
function react_app_theme_menus() {
    register_nav_menus(array(
        'primary' => __('Primary Menu', 'react-app-theme'),
    ));
}
add_action('init', 'react_app_theme_menus');

// Disable WordPress's built-in jQuery as React doesn't need it
function remove_default_jquery() {
    wp_deregister_script('jquery');
}
add_action('wp_enqueue_scripts', 'remove_default_jquery', 100);

// Add custom body class to identify this theme
function react_app_theme_body_class($classes) {
    $classes[] = 'react-app-theme';
    return $classes;
}
add_filter('body_class', 'react_app_theme_body_class');

// Create custom endpoints for React app and WooCommerce integration
function react_app_custom_endpoints() {
    // React app status endpoint
    register_rest_route('react-theme/v1', '/status', array(
        'methods' => 'GET',
        'callback' => function() {
            $dist_path = get_template_directory() . '/dist';
            $files = array();
            
            if (is_dir($dist_path)) {
                $dist_files = scandir($dist_path);
                foreach ($dist_files as $file) {
                    if ($file !== '.' && $file !== '..') {
                        $files[] = $file;
                    }
                }
            }
            
            return array(
                'react_app_exists' => is_dir($dist_path),
                'dist_files' => $files,
                'status' => 'react-app-theme-active'
            );
        },
        'permission_callback' => '__return_true',
    ));
    
    // Cart endpoints (requires WooCommerce)
    if (class_exists('WooCommerce')) {
        // Get cart contents
        register_rest_route('react-theme/v1', '/cart', array(
            'methods' => 'GET',
            'callback' => 'react_theme_get_cart',
            'permission_callback' => '__return_true',
        ));
        
        // Add to cart
        register_rest_route('react-theme/v1', '/cart/add', array(
            'methods' => 'POST',
            'callback' => 'react_theme_add_to_cart',
            'permission_callback' => '__return_true',
        ));
        
        // Remove from cart
        register_rest_route('react-theme/v1', '/cart/remove', array(
            'methods' => 'POST',
            'callback' => 'react_theme_remove_from_cart',
            'permission_callback' => '__return_true',
        ));
    }
}
add_action('rest_api_init', 'react_app_custom_endpoints');

// Cart functions for WooCommerce integration
function react_theme_get_cart($request) {
    if (!class_exists('WooCommerce')) {
        return new WP_Error('woocommerce_not_active', 'WooCommerce is not active', array('status' => 400));
    }
    
    $cart = WC()->cart->get_cart();
    $cart_contents = array();
    
    foreach ($cart as $cart_item_key => $cart_item) {
        $cart_contents[] = array(
            'key' => $cart_item_key,
            'product_id' => $cart_item['product_id'],
            'variation_id' => $cart_item['variation_id'],
            'quantity' => $cart_item['quantity'],
            'data' => array(
                'name' => $cart_item['data']->get_name(),
                'price' => $cart_item['data']->get_price(),
                'image' => wp_get_attachment_url($cart_item['data']->get_image_id()),
            ),
            'line_total' => $cart_item['line_total'],
        );
    }
    
    return array(
        'cart_contents' => $cart_contents,
        'cart_total' => WC()->cart->get_cart_total(),
        'cart_subtotal' => WC()->cart->get_cart_subtotal(),
        'cart_contents_count' => WC()->cart->get_cart_contents_count(),
    );
}

function react_theme_add_to_cart($request) {
    if (!class_exists('WooCommerce')) {
        return new WP_Error('woocommerce_not_active', 'WooCommerce is not active', array('status' => 400));
    }
    
    $product_id = $request->get_param('product_id');
    $quantity = $request->get_param('quantity') ?: 1;
    
    if (!$product_id) {
        return new WP_Error('missing_product_id', 'Product ID is required', array('status' => 400));
    }
    
    $cart_item_key = WC()->cart->add_to_cart($product_id, $quantity);
    
    if (!$cart_item_key) {
        return new WP_Error('add_to_cart_failed', 'Failed to add product to cart', array('status' => 500));
    }
    
    return array(
        'success' => true,
        'cart_item_key' => $cart_item_key,
        'message' => 'Product added to cart successfully'
    );
}

function react_theme_remove_from_cart($request) {
    if (!class_exists('WooCommerce')) {
        return new WP_Error('woocommerce_not_active', 'WooCommerce is not active', array('status' => 400));
    }
    
    $cart_item_key = $request->get_param('cart_item_key');
    
    if (!$cart_item_key) {
        return new WP_Error('missing_cart_item_key', 'Cart item key is required', array('status' => 400));
    }
    
    $removed = WC()->cart->remove_cart_item($cart_item_key);
    
    if (!$removed) {
        return new WP_Error('remove_from_cart_failed', 'Failed to remove product from cart', array('status' => 500));
    }
    
    return array(
        'success' => true,
        'message' => 'Product removed from cart successfully'
    );
}