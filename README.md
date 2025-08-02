# Mini ECommerce Cart in Laravel

This is a basic Laravel web application that simulates an ecommerce cart system, where all cart logic and data are managed using Laravel sessions.  
You can browse products, add them to your cart, change quantities using plus/minus buttons, remove items, clear the cart, and checkout. Simple Tailwind CSS styling and flash messages are included.

---

## Features

- Lists 3 hardcoded products (ID, Name, Price)
- Add products to the cart
- View cart with product name, quantity, price, subtotal, and grand total
- Increase or decrease product quantity using plus and minus buttons
- Remove individual products or clear the entire cart
- All cart modifications use POST routes for safety
- Simple styling with Tailwind CSS (via CDN)
- Checkout button clears the cart and shows thank you message
- Flash session messages for user feedback

---

## Getting Started

### Prerequisites

- PHP >= 8.1  
- Composer  
- Node.js (optional, for asset compilation)  
- Git (optional)  

### Installation

1. **Clone this repository:**

git clone https://github.com/chaitanyakhair/laravel-cart.git
cd laravel-cart

2. **Install PHP dependencies:**

composer install

3. **Run the Laravel development server:**

php artisan serve

4. **Open your browser and visit:**

http://127.0.0.1:8000


---

## Project Structure Summary

- **app/Http/Controllers/CartController.php:** Handles products, cart operations, and session-based cart logic  
- **resources/views/products.blade.php:** Displays the product list and "Add to Cart" buttons  
- **resources/views/cart.blade.php:** Displays cart contents, quantity update (+/− buttons), remove, clear, and checkout actions  
- **routes/web.php:** Defines all web routes for product listing and cart actions  

---

## How It Works

- The cart is stored fully in the user session; no database is used.  
- Products are hardcoded in the CartController for simplicity.  
- Cart modification actions use POST routes to follow best security practices.  
- Tailwind CSS via CDN styles the UI cleanly and responsively.  
- Flash messages confirm user actions like adding/removing items or checkout success.  
