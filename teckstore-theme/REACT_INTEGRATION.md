# Integrating Your React/Vite App with WordPress

This guide explains how to modify your React/Vite app to work with the WordPress theme.

## 1. Update Your React App to Use WordPress Data

You'll need to modify your React app to fetch data from WordPress/WooCommerce instead of using static data. Here's how to adapt your existing app:

### Update Product Data Fetching

Replace your current product data import in `App.tsx`:

```tsx
// Instead of importing static data:
// import { productsData, personaProducts } from "./data/products";

// Fetch data from WordPress:
const [products, setProducts] = useState<Product[]>([]);
const [loading, setLoading] = useState(true);

useEffect(() => {
  const fetchProducts = async () => {
    try {
      setLoading(true);
      // Use the custom endpoint
      const wpProducts = await window.WooCommerceIntegration.fetchWooCommerceProducts();
      
      // Or use the direct WooCommerce API
      // const wpProducts = await window.WooCommerceIntegration.fetchWooCommerceProductsDirect();
      
      // Map WooCommerce products to your React app format
      const mappedProducts = wpProducts.map(wpProduct => ({
        id: wpProduct.id.toString(),
        name: wpProduct.name,
        description: wpProduct.short_description,
        price: parseFloat(wpProduct.price),
        image: wpProduct.featured_image?.src || '',
        category: wpProduct.categories?.[0] || 'General',
        rating: 4.5, // WooCommerce rating could be used here
        discount: wpProduct.on_sale ? parseFloat(wpProduct.regular_price) - parseFloat(wpProduct.sale_price) : 0
      }));
      
      setProducts(mappedProducts);
    } catch (error) {
      console.error('Error fetching products:', error);
      // Fallback to static data if API fails
      setProducts(productsData); // your original static data
    } finally {
      setLoading(false);
    }
  };

  fetchProducts();
}, []);
```

### Update Cart Functionality

Modify your cart functions to sync with WooCommerce:

```tsx
// In your handleAddToCart function:
const handleAddToCart = async (product: Product) => {
  // Add to local cart first
  setCart((prev) => {
    const existingItem = prev.find((item) => item.product.id === product.id);
    if (existingItem) {
      return prev.map((item) =>
        item.product.id === product.id
          ? { ...item, quantity: item.quantity + 1 }
          : item
      );
    } else {
      return [...prev, { product, quantity: 1 }];
    }
  });

  // Optionally sync with WooCommerce
  if (window.wpApi.woocommerce.enabled) {
    await window.WooCommerceIntegration.addToWooCommerceCart(product.id, 1);
  }
};
```

## 2. Building Your React App for WordPress

When you're ready to build your React app for use with WordPress:

1. Update your `vite.config.ts` to output files in the correct structure:

```ts
import { defineConfig } from 'vite'
import react from '@vitejs/plugin-react'

export default defineConfig({
  plugins: [react()],
  build: {
    outDir: 'dist',
    rollupOptions: {
      output: {
        entryFileNames: 'assets/index.js',
        chunkFileNames: 'assets/[name].js',
        assetFileNames: (assetInfo) => {
          if (assetInfo.name.endsWith('.css')) {
            return 'assets/index.css';
          }
          return 'assets/[name].[ext]';
        }
      }
    }
  }
})
```

2. Run the build command:
```bash
npm run build
```

3. The output in the `dist` folder will have the structure:
```
dist/
  assets/
    index.css
    index.js
    index-[hash].js (other chunks)
```

## 3. WooCommerce API Integration

The theme provides several ways to interact with WooCommerce:

### Custom Endpoint (Recommended)
- URL: `/wp-json/teckstore/v1/products`
- Returns products in a format compatible with your React app

### Direct WooCommerce API
- Products: `/wp-json/wc/v3/products`
- Cart: `/wp-json/wc/store/cart`
- Requires proper authentication

## 4. Testing Your Integration

1. Make sure your WordPress site has the TeckStore theme activated
2. If using WooCommerce, make sure it's installed and has products
3. Build your React app and place the `dist` folder in the theme directory
4. Visit your WordPress site to see the React app

## 5. Troubleshooting

- If you see "React App Not Found", make sure the `dist` folder exists with the correct file structure
- Check browser console for JavaScript errors
- Verify that the WordPress REST API is accessible
- Make sure WooCommerce is properly configured if you're using it