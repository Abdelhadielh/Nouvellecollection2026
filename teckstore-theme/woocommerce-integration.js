/**
 * WooCommerce Integration for React App
 * This file demonstrates how to connect your React app with WooCommerce
 */

// Function to fetch products from WooCommerce
async function fetchWooCommerceProducts() {
    try {
        // Use the custom endpoint created in functions.php
        const response = await fetch(`${window.wpApi.siteUrl}/wp-json/teckstore/v1/products`);
        
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        
        const products = await response.json();
        return products;
    } catch (error) {
        console.error('Error fetching products:', error);
        return [];
    }
}

// Function to fetch products from WooCommerce REST API directly
async function fetchWooCommerceProductsDirect() {
    if (!window.wpApi.woocommerce.enabled) {
        console.warn('WooCommerce is not enabled on this site');
        return [];
    }

    try {
        // Using the WooCommerce REST API
        const response = await fetch(`${window.wpApi.root}wc/v3/products`, {
            headers: {
                'Content-Type': 'application/json',
                'X-WP-Nonce': window.wpApi.nonce
            }
        });
        
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        
        const products = await response.json();
        return products;
    } catch (error) {
        console.error('Error fetching products from WooCommerce API:', error);
        return [];
    }
}

// Function to add item to WooCommerce cart (if using external cart)
async function addToWooCommerceCart(productId, quantity = 1) {
    if (!window.wpApi.woocommerce.enabled) {
        console.warn('WooCommerce is not enabled on this site');
        return false;
    }

    try {
        const response = await fetch(`${window.wpApi.root}wc/store/cart/add-item`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-WP-Nonce': window.wpApi.nonce
            },
            body: JSON.stringify({
                id: productId,
                quantity: quantity
            })
        });
        
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        
        const result = await response.json();
        return result;
    } catch (error) {
        console.error('Error adding item to cart:', error);
        return false;
    }
}

// Function to get cart data from WooCommerce
async function getWooCommerceCart() {
    if (!window.wpApi.woocommerce.enabled) {
        console.warn('WooCommerce is not enabled on this site');
        return null;
    }

    try {
        const response = await fetch(`${window.wpApi.root}wc/store/cart`, {
            headers: {
                'Content-Type': 'application/json',
                'X-WP-Nonce': window.wpApi.nonce
            }
        });
        
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        
        const cart = await response.json();
        return cart;
    } catch (error) {
        console.error('Error fetching cart:', error);
        return null;
    }
}

// Export functions for use in React app
if (typeof module !== 'undefined' && module.exports) {
    module.exports = {
        fetchWooCommerceProducts,
        fetchWooCommerceProductsDirect,
        addToWooCommerceCart,
        getWooCommerceCart
    };
}

// Or make them available globally if not using module system
else {
    window.WooCommerceIntegration = {
        fetchWooCommerceProducts,
        fetchWooCommerceProductsDirect,
        addToWooCommerceCart,
        getWooCommerceCart
    };
}