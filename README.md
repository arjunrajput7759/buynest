# BuyNest

A lightweight PHP e-commerce store with product catalog, shopping cart, checkout, and admin panel.

## Features

- **Product Catalog**: Browse products by category (tops, bottoms, outerwear, dresses, activewear, accessories)
- **Shopping Cart**: Add, remove, and manage items with session-based persistence
- **User Authentication**: Customer login with email/password or OTP-based login
- **Checkout Flow**: Multi-step checkout with address, payment options (UPI, Card, COD), and order confirmation
- **Order History**: Customers can view past orders and order details
- **Admin Panel**: Manage products, view orders, and update order status
- **Demo Mode**: Includes auto-generated demo products and optional demo OTP display

## Requirements

- PHP 7.4+ with PDO SQLite support
- Apache with `mod_rewrite` enabled (or compatible web server)
- SQLite 3

## Installation

1. **Clone or download** the project to your web server directory (e.g., `htdocs/buynest/`)

2. **Copy configuration file**:
   ```bash
   cp config.local.example.php config.local.php
   ```

3. **Configure admin credentials** (optional but recommended for admin access):
   ```bash
   php -r "echo password_hash('your_password', PASSWORD_DEFAULT), PHP_EOL;"
   ```
   Then update `config.local.php`:
   ```php
   return [
       'admin_username' => 'admin',
       'admin_password_hash' => '...paste hash here...',
   ];
   ```

4. **Ensure write permissions** for the `data/` directory (SQLite database will be created here automatically)

5. **Access the store** at `http://localhost/buynest/`

## Project Structure

```
buynest/
├── index.php              # Store homepage with product listing
├── login.php              # Customer login/register
├── logout.php             # Logout handler
├── checkout.php           # Checkout flow
├── config.local.php       # Local configuration (create from example)
├── config.local.example.php
├── includes/
│   ├── config.php         # Default configuration
│   ├── db.php             # Database initialization
│   ├── products.php       # Product management
│   ├── cart.php           # Shopping cart logic
│   ├── orders.php         # Order management
│   ├── store_auth.php     # Customer authentication
│   └── helpers.php        # Utility functions
├── admin/                 # Admin panel
│   ├── index.php
│   ├── login.php
│   ├── products.php       # Product management
│   └── orders.php         # Order management
├── account/               # Customer account pages
├── css/                   # Stylesheets
├── js/                    # JavaScript files
└── data/                  # SQLite database (auto-created)
```

## Configuration Options

Edit `config.local.php` to customize:

| Option | Description | Default |
|--------|-------------|---------|
| `admin_username` | Admin login username | `admin` |
| `admin_password_hash` | Password hash for admin | - |
| `db_path` | Path to SQLite database | `data/buynest.db` |
| `demo_show_otp` | Show OTP in demo mode | `false` |
| `otp_ttl_seconds` | OTP expiration time | `600` (10 min) |
| `mail_from` | From address for emails | `BuyNest <shop@example.com>` |

## Admin Access

Navigate to `/admin/` and log in with your configured credentials. The admin panel allows you to:

- Add, edit, and delete products
- View all customer orders
- Update order statuses (Pending → Processing → Shipped → Delivered/Cancelled)
- View order details

## Demo Data

If no products exist in the database, the application automatically generates 50 demo products across all categories. Set `demo_show_otp` to `true` in config to display OTP codes during login (useful for testing).

## Security Notes

- Change default admin credentials before production use
- Use HTTPS in production
- The database file should be outside web root or protected via `.htaccess`
- CSRF tokens are used on all forms
- Passwords are hashed using `password_hash()`

## License

MIT License - feel free to use for personal or commercial projects.
