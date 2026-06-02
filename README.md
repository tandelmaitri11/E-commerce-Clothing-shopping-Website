# PHP Shopping Website

A simple PHP-based online shopping website with user authentication, product browsing, cart management, and admin management features.

## Features

- User registration and login
- Product listing and detail pages
- Add to cart and cart detail page
- Checkout flow and order history
- Admin dashboard for products, categories, orders, and users
- Contact, about, privacy, terms pages

## Requirements

- PHP 7.4+ / PHP 8.x
- MySQL / MariaDB
- Web server (Apache, Nginx, or built-in PHP server)

## Setup

1. Copy the project files into your web server's document root.
   - Example: `htdocs/shopping_website_php` for XAMPP

2. Create the database and import the SQL schema:
   - Open phpMyAdmin or MySQL CLI
   - Create a database named `website`
   - Import `database/website.sql`

3. Update database credentials if needed in `database.php`:
   ```php
   $hostname = "localhost";
   $username = "root";
   $password = "";
   $dbname = "website";
   ```

4. Open the site in your browser:
   - `http://localhost/shopping_website_php/index.php`

## File Structure

- `index.php` - Homepage with carousel and featured products
- `product.php` - Product listing page
- `detail.php` - Product detail page
- `add_to_cart.php` - Add product to cart action
- `cart_detail.php` - Shopping cart view
- `checkout.php` - Order checkout page
- `login.php` / `register.php` - Authentication pages
- `admin_*.php` - Admin management pages
- `database.php` - MySQL connection file
- `css/` - Stylesheets
- `img/` - Product and banner images
- `database/website.sql` - Database schema and sample data

## Notes

- The site uses PHP sessions for user login state.
- Ensure the `img/` folder contains the images used by the product and advertisement pages.
- Admin pages are separate and likely require manual admin account setup via the database.

## Troubleshooting

- If the site cannot connect to the database, verify credentials in `database.php`.
- If pages appear broken, clear the browser cache or restart the web server.

## License

This project is provided as-is for learning and demonstration purposes.
