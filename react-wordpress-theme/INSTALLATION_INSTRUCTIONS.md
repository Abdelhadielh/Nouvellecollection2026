# React App WordPress Theme - Installation Instructions

## Overview
This WordPress theme allows you to run your React/Vite application as a WordPress theme. When installed and activated, your React homepage will be displayed instead of the default WordPress theme when visitors access your site (teckstore.art).

## Prerequisites
- A working WordPress installation
- Your React/Vite application source code
- FTP access or file manager access to your WordPress site
- Basic knowledge of building React applications

## Step-by-Step Installation Guide

### Step 1: Prepare Your React Application
1. Navigate to your React/Vite project directory
2. Build your application for production:
   ```bash
   npm run build
   # or
   yarn build
   ```
3. This will create a `dist` folder containing all the production-ready files

### Step 2: Prepare the WordPress Theme
1. Take the entire `dist` folder from your React project
2. Copy it into the `react-wordpress-theme` directory (the theme folder you'll be uploading)

### Step 3: Upload the Theme to WordPress
1. Compress the entire `react-wordpress-theme` directory into a ZIP file
2. Log in to your WordPress admin dashboard
3. Go to **Appearance > Themes**
4. Click **Add New**
5. Click **Upload Theme**
6. Choose the ZIP file you created and click **Install Now**
7. Once installed, click **Activate**

### Alternative Method: Manual Upload via FTP
1. Connect to your WordPress site via FTP or use your hosting control panel's file manager
2. Navigate to `/wp-content/themes/`
3. Upload the entire `react-wordpress-theme` folder to this location
4. Go to your WordPress admin dashboard
5. Go to **Appearance > Themes**
6. You should see "React App Theme" in the list
7. Click **Activate**

## Important Notes

### React App Integration
- The theme will automatically look for common React build output files in the `/dist` folder:
  - `style.css` (for styles)
  - `main.js`, `bundle.js`, `app.js`, or `index.js` (for JavaScript)
- Make sure your React build process generates these files in the `/dist` folder

### WordPress Integration
- The theme includes WordPress API data for potential integration:
  - REST API root URL
  - Nonce for authentication
  - Site name and home URL
  - Theme directory URL

### Troubleshooting
- If your React app doesn't load, check that the `/dist` folder is in the correct location within the theme
- Verify that your React build completed successfully
- Check browser console for any loading errors
- Ensure file permissions are set correctly on your server

## Updating Your React App
To update your React application after the theme is installed:
1. Rebuild your React app: `npm run build`
2. Upload the new `/dist` folder to replace the existing one on your server
3. Clear any caching if you're using a caching plugin

## WooCommerce Integration
If you're using WooCommerce, this theme includes functions that can be extended to integrate with the WooCommerce REST API. You can add custom functions to fetch products and handle e-commerce functionality in your React app.