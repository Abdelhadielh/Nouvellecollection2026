/**
 * WooCommerce Integration for React App
 * This file provides functions to interact with WooCommerce REST API
 * from your React application
 */

class WooCommerceAPI {
    constructor() {
        // Get API details from the localized wpApi object
        this.root = window.wpApi ? window.wpApi.root : '/wp-json/';
        this.nonce = window.wpApi ? window.wpApi.nonce : '';
        this.siteName = window.wpApi ? window.wpApi.siteName : '';
        this.homeUrl = window.wpApi ? window.wpApi.homeUrl : '';
        
        // Bind methods
        this.getProducts = this.getProducts.bind(this);
        this.getProduct = this.getProduct.bind(this);
        this.getCart = this.getCart.bind(this);
        this.addToCart = this.addToCart.bind(this);
        this.removeFromCart = this.removeFromCart.bind(this);
    }

    /**
     * Fetch all products from WooCommerce
     * @param {Object} params - Query parameters for the request
     * @returns {Promise} - Promise that resolves to product data
     */
    async getProducts(params = {}) {
        try {
            const queryParams = new URLSearchParams(params);
            const response = await fetch(`${this.root}wc/v3/products?${queryParams}`, {
                method: 'GET',
                headers: {
                    'Content-Type': 'application/json',
                    'X-WP-Nonce': this.nonce
                }
            });

            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }

            return await response.json();
        } catch (error) {
            console.error('Error fetching products:', error);
            throw error;
        }
    }

    /**
     * Fetch a single product by ID
     * @param {number} id - Product ID
     * @returns {Promise} - Promise that resolves to product data
     */
    async getProduct(id) {
        try {
            const response = await fetch(`${this.root}wc/v3/products/${id}`, {
                method: 'GET',
                headers: {
                    'Content-Type': 'application/json',
                    'X-WP-Nonce': this.nonce
                }
            });

            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }

            return await response.json();
        } catch (error) {
            console.error('Error fetching product:', error);
            throw error;
        }
    }

    /**
     * Fetch cart contents
     * Note: This uses a custom endpoint since WooCommerce doesn't have a default cart API
     * You may need to implement server-side functionality for this
     */
    async getCart() {
        try {
            // This is a placeholder - you'll need to implement server-side cart functionality
            const response = await fetch(`${this.root}react-theme/v1/cart`, {
                method: 'GET',
                headers: {
                    'Content-Type': 'application/json',
                    'X-WP-Nonce': this.nonce
                }
            });

            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }

            return await response.json();
        } catch (error) {
            console.error('Error fetching cart:', error);
            throw error;
        }
    }

    /**
     * Add item to cart
     * @param {number} productId - Product ID to add to cart
     * @param {number} quantity - Quantity to add
     */
    async addToCart(productId, quantity = 1) {
        try {
            const response = await fetch(`${this.root}react-theme/v1/cart/add`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-WP-Nonce': this.nonce
                },
                body: JSON.stringify({
                    product_id: productId,
                    quantity: quantity
                })
            });

            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }

            return await response.json();
        } catch (error) {
            console.error('Error adding to cart:', error);
            throw error;
        }
    }

    /**
     * Remove item from cart
     * @param {string} cartItemId - Cart item ID to remove
     */
    async removeFromCart(cartItemId) {
        try {
            const response = await fetch(`${this.root}react-theme/v1/cart/remove`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-WP-Nonce': this.nonce
                },
                body: JSON.stringify({
                    cart_item_id: cartItemId
                })
            });

            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }

            return await response.json();
        } catch (error) {
            console.error('Error removing from cart:', error);
            throw error;
        }
    }

    /**
     * Get categories
     */
    async getCategories() {
        try {
            const response = await fetch(`${this.root}wc/v3/products/categories`, {
                method: 'GET',
                headers: {
                    'Content-Type': 'application/json',
                    'X-WP-Nonce': this.nonce
                }
            });

            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }

            return await response.json();
        } catch (error) {
            console.error('Error fetching categories:', error);
            throw error;
        }
    }

    /**
     * Get featured products
     */
    async getFeaturedProducts() {
        try {
            const response = await fetch(`${this.root}wc/v3/products?featured=true`, {
                method: 'GET',
                headers: {
                    'Content-Type': 'application/json',
                    'X-WP-Nonce': this.nonce
                }
            });

            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }

            return await response.json();
        } catch (error) {
            console.error('Error fetching featured products:', error);
            throw error;
        }
    }
}

// Initialize the WooCommerce API when the script loads
document.addEventListener('DOMContentLoaded', function() {
    window.WooCommerceAPI = new WooCommerceAPI();
    
    // Make it globally available for your React app
    if (window.wpApi) {
        console.log('WooCommerce API initialized and ready to use');
    } else {
        console.warn('WordPress API data not found. Make sure functions.php is properly enqueuing the localized script.');
    }
});

// Export for module systems (if needed)
if (typeof module !== 'undefined' && module.exports) {
    module.exports = WooCommerceAPI;
}