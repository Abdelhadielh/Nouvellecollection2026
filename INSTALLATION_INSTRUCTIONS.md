# TeckStore WordPress Theme Installation Guide

This guide provides complete instructions for converting your React/Vite app into a WordPress theme and deploying it to your website.

## Table of Contents
1. [Theme Structure](#theme-structure)
2. [Installation Steps](#installation-steps)
3. [React App Integration](#react-app-integration)
4. [WooCommerce Integration](#woocommerce-integration)
5. [Troubleshooting](#troubleshooting)

## Theme Structure

The TeckStore WordPress theme contains the following files:

```
teckstore-theme/
├── style.css              # WordPress theme CSS
├── index.php              # Main template file
├── functions.php          # Theme functions and API endpoints
├── screenshot.png         # Theme screenshot (required)
├── readme.txt             # WordPress theme documentation
├── woocommerce-integration.js  # WooCommerce integration utilities
└── REACT_INTEGRATION.md   # React app integration guide
```

## Installation Steps

### Step 1: Build Your React App
1. In your React/Vite project directory, run:
   ```bash
   npm run build
   ```
2. This creates a `dist` folder with your built application
3. The output should have this structure:
   ```
   dist/
   ├── assets/
   │   ├── index.css
   │   └── index.js
   ```

### Step 2: Prepare the WordPress Theme
1. Copy the entire `dist` folder into the `teckstore-theme` directory
2. Your theme structure should now look like:
   ```
   teckstore-theme/
   ├── dist/
   │   └── assets/
   │       ├── index.css
   │       └── index.js
   ├── style.css
   ├── index.php
   ├── functions.php
   ├── screenshot.png
   ├── readme.txt
   ├── woocommerce-integration.js
   └── REACT_INTEGRATION.md
   ```

### Step 3: Upload to WordPress
1. Access your WordPress hosting via FTP, cPanel, or similar
2. Upload the entire `teckstore-theme` folder to `/wp-content/themes/`
3. Make sure the folder is named `teckstore-theme` (or rename it as desired)

### Step 4: Activate the Theme
1. Log into your WordPress admin panel
2. Go to Appearance > Themes
3. Find "TeckStore React Theme" and click "Activate"

## React App Integration

Your React app will be automatically loaded when users visit your site. The theme handles:

- Loading your built React app from the `/dist/assets/` folder
- Providing WordPress context to your React app via the `wpApi` object
- Handling fallback if the React app fails to load

### Using WordPress Data in Your React App

To integrate with WordPress/WooCommerce data, modify your React app to use the provided API functions:

```javascript
// Access WordPress data from your React app
console.log(window.wpApi); // Contains site URL, REST API root, and WooCommerce status

// Use the integration functions
const products = await window.WooCommerceIntegration.fetchWooCommerceProducts();
```

### Updating Your React App

When you make changes to your React app:

1. Run `npm run build` in your React project
2. Upload the new `dist` folder to replace the existing one in your theme
3. Your WordPress site will now show the updated React app

## WooCommerce Integration

The theme provides several ways to integrate with WooCommerce:

### Custom Product Endpoint
- URL: `/wp-json/teckstore/v1/products`
- Returns WooCommerce products formatted for your React app
- Access from React: `window.WooCommerceIntegration.fetchWooCommerceProducts()`

### Direct WooCommerce API
- Products: `/wp-json/wc/v3/products`
- Cart: `/wp-json/wc/store/cart`
- Access from React: `window.WooCommerceIntegration.fetchWooCommerceProductsDirect()`

### Product Data Mapping

When using WooCommerce products in your React app, map the data like this:

```javascript
const mappedProducts = wpProducts.map(wpProduct => ({
  id: wpProduct.id.toString(),
  name: wpProduct.name,
  description: wpProduct.short_description,
  price: parseFloat(wpProduct.price),
  image: wpProduct.featured_image?.src || '',
  category: wpProduct.categories?.[0] || 'General',
  in_stock: wpProduct.in_stock,
  rating: wpProduct.average_rating || 0
}));
```

## Troubleshooting

### React App Not Loading
- Check that the `dist` folder exists in your theme directory
- Verify that `dist/assets/index.js` and `dist/assets/index.css` exist
- Check browser console for JavaScript errors

### WooCommerce Not Working
- Make sure WooCommerce plugin is installed and activated in WordPress
- Verify that products exist in your WooCommerce store
- Check that the API endpoints return data when accessed directly

### Styling Issues
- The theme CSS resets many WordPress defaults to allow your React app to control styling
- If you need to override styles, add them to the theme's `style.css`
- Check for CSS conflicts between WordPress and React app styles

### API Access Issues
- Ensure WordPress REST API is enabled (it's enabled by default)
- Check that the endpoints are accessible: `yoursite.com/wp-json/teckstore/v1/products`
- Verify that CORS is not blocking API requests

## Additional Notes

- The theme removes the WordPress admin bar from the front end for a cleaner React app experience
- WordPress default styles that might conflict with your React app are disabled
- The theme is responsive and should work on all device sizes
- You can customize the theme's `style.css` to add any WordPress-specific styling

For support with this theme, refer to the files in the theme directory or consult WordPress and WooCommerce documentation.