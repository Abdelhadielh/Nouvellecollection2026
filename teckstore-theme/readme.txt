=== TeckStore React Theme ===
Contributors: yourname
Tags: react, vite, woocommerce, custom
Requires at least: 5.0
Tested up to: 6.4
Requires PHP: 7.0
Stable tag: 1.0
License: GPLv2 or later
License URI: http://www.gnu.org/licenses/gpl-2.0.html

A custom WordPress theme that integrates a React/Vite application.

== Description ==

This is a custom WordPress theme designed to host a React/Vite application. The theme loads your built React app from the /dist folder and provides integration with WooCommerce via REST API.

== Installation ==

1. Build your React/Vite application using `npm run build`
2. Upload the entire theme folder to `/wp-content/themes/` on your WordPress site
3. In your WordPress admin panel, go to Appearance > Themes
4. Find "TeckStore React Theme" and click "Activate"
5. If using WooCommerce, make sure it's installed and activated

== Frequently Asked Questions ==

= How do I update my React app? =

1. Make changes to your React source code
2. Run `npm run build` to generate new files in the /dist folder
3. Copy the updated /dist folder to your theme directory on the server

= How does WooCommerce integration work? =

The theme provides a custom REST API endpoint at `/wp-json/teckstore/v1/products` that allows your React app to fetch product data from WooCommerce.

== Changelog ==

= 1.0 =
* Initial release
* React app integration
* WooCommerce product fetching
* WordPress REST API integration