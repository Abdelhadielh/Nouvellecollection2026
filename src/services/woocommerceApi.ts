import { Product } from "../app/components/ProductCard";

interface WoocommerceProduct {
  id: number;
  name: string;
  price: string;
  regular_price: string;
  sale_price: string;
  short_description: string;
  description: string;
  images: Array<{ src: string; alt: string }>;
  categories: Array<{ id: number; name: string; slug: string }>;
}

export interface ApiProduct extends Product {
  id: string;
  name: string;
  price: number;
  image: string;
  category: string;
  description: string;
}

const API_BASE_URL = import.meta.env.VITE_WC_URL || 'https://teckstore.art/wp-json/wc/store/v1';

/**
 * Fetch products from WooCommerce API
 * @param category Optional category slug to filter products
 * @returns Array of products
 */
export const getProducts = async (category?: string): Promise<ApiProduct[]> => {
  try {
    let url = `${API_BASE_URL}/products`;
    
    // Add category filter if provided
    if (category) {
      url += `?category=${encodeURIComponent(category)}`;
    } else {
      // Get all products
      url += '?per_page=100'; // Fetch up to 100 products
    }

    const response = await fetch(url);
    
    if (!response.ok) {
      throw new Error(`Failed to fetch products: ${response.status} ${response.statusText}`);
    }
    
    const data: WoocommerceProduct[] = await response.json();
    
    // Transform WooCommerce product data to our Product type
    return data.map(transformWooCommerceProduct);
  } catch (error) {
    console.error('Error fetching products:', error);
    throw error;
  }
};

/**
 * Fetch a single product by ID from WooCommerce API
 * @param id Product ID
 * @returns Single product
 */
export const getProductById = async (id: number): Promise<ApiProduct> => {
  try {
    const response = await fetch(`${API_BASE_URL}/products/${id}`);
    
    if (!response.ok) {
      throw new Error(`Failed to fetch product: ${response.status} ${response.statusText}`);
    }
    
    const data: WoocommerceProduct = await response.json();
    
    // Transform WooCommerce product data to our Product type
    return transformWooCommerceProduct(data);
  } catch (error) {
    console.error(`Error fetching product with ID ${id}:`, error);
    throw error;
  }
};

/**
 * Add items to cart in WooCommerce
 * @param cartKey Unique identifier for the cart
 * @param items Items to add to the cart
 * @returns Updated cart data
 */
export const addToCart = async (cartKey: string, items: Array<{ id: number; quantity: number }>) => {
  try {
    const response = await fetch(`${API_BASE_URL}/cart/add-items`, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
      },
      body: JSON.stringify({
        key: cartKey,
        items
      })
    });
    
    if (!response.ok) {
      throw new Error(`Failed to add items to cart: ${response.status} ${response.statusText}`);
    }
    
    const data = await response.json();
    return data;
  } catch (error) {
    console.error('Error adding items to cart:', error);
    throw error;
  }
};

/**
 * Transform WooCommerce product data to our Product type
 */
const transformWooCommerceProduct = (wcProduct: WoocommerceProduct): ApiProduct => {
  return {
    id: wcProduct.id.toString(),
    name: wcProduct.name,
    price: parseFloat(wcProduct.price) * 100, // Convert to cents (assuming prices are in MAD)
    image: wcProduct.images[0]?.src || '',
    category: wcProduct.categories[0]?.name || 'Uncategorized',
    description: wcProduct.short_description || wcProduct.description || ''
  };
};