# React App Integration with WordPress Theme

## Overview
This document explains how to integrate your React/Vite app with the WordPress theme to create a seamless experience that combines the power of React with WordPress functionality.

## How It Works

### 1. Asset Loading
The theme automatically detects and loads your React build assets from the `/dist` folder:
- CSS files (e.g., `style.css`)
- JavaScript files (looks for `main.js`, `bundle.js`, `app.js`, or `index.js`)
- The theme intelligently handles cache busting using file modification times

### 2. WordPress Data in React
The theme provides WordPress data to your React application via the `wpApi` object:

```javascript
// Available WordPress data in your React app:
window.wpApi = {
  root: 'https://yoursite.com/wp-json/',  // REST API root
  nonce: 'some_nonce_value',              // Security token
  siteName: 'Your Site Name',             // WordPress site title
  homeUrl: 'https://yoursite.com/',       // Site home URL
  themeUrl: 'https://yoursite.com/wp-content/themes/react-wordpress-theme/'  // Theme URL
};
```

### 3. WooCommerce Integration
The theme provides a complete JavaScript API for interacting with WooCommerce:

```javascript
// Example usage in your React app:
import { WooCommerceAPI } from './woocommerce-integration.js';

// Initialize the API
const wcApi = new WooCommerceAPI();

// Fetch products
const products = await wcApi.getProducts();

// Add to cart
await wcApi.addToCart(productId, quantity);

// Get cart contents
const cart = await wcApi.getCart();
```

## Integration Steps

### 1. Build Your React App
```bash
npm run build
# or
yarn build
```

### 2. Place Build Files
Ensure your React build places files in the `/dist` folder within the theme directory.

### 3. Update Your React App (Optional)
If you want to interact with WordPress/WooCommerce data in your React app, you can use the provided functions:

```javascript
// In your React components:
useEffect(() => {
  // Wait for the API to be available
  if (window.WooCommerceAPI) {
    // Fetch products from WooCommerce
    window.WooCommerceAPI.getProducts()
      .then(products => {
        // Update your React state with products
        setProducts(products);
      })
      .catch(error => {
        console.error('Error fetching products:', error);
      });
  }
}, []);
```

## API Endpoints Available

### WordPress REST API Endpoints
- `GET /wp-json/react-theme/v1/status` - Check React app status
- `GET /wp-json/react-theme/v1/cart` - Get cart contents (WooCommerce)
- `POST /wp-json/react-theme/v1/cart/add` - Add to cart (WooCommerce)
- `POST /wp-json/react-theme/v1/cart/remove` - Remove from cart (WooCommerce)

### WooCommerce REST API Endpoints
- `GET /wp-json/wc/v3/products` - All products
- `GET /wp-json/wc/v3/products/{id}` - Single product
- `GET /wp-json/wc/v3/products/categories` - Product categories

## Troubleshooting

### React App Not Loading
1. Verify that the `/dist` folder exists in the theme directory
2. Check that your build process generates the expected files
3. Look at browser console for loading errors
4. Ensure file permissions are correct on your server

### WordPress Data Not Available
1. Check that `wp_localize_script` is working in functions.php
2. Verify that the script is enqueued properly
3. Look for the `wpApi` object in browser console

### WooCommerce Functions Not Working
1. Ensure WooCommerce plugin is installed and activated
2. Verify that the custom endpoints are registered (check REST API)
3. Check browser console for API errors

## Security Considerations
- The theme uses WordPress nonces for authentication
- All API endpoints have appropriate permission callbacks
- Sanitize any data passed between React and WordPress

## Performance Tips
- Minimize your React bundle size for faster loading
- Use WordPress caching plugins appropriately
- Consider lazy loading for images and components
- Optimize your WordPress installation for best performance