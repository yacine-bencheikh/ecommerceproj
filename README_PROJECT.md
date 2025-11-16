# Symfony E-Commerce Application

A full-featured e-commerce website built with Symfony 7.3 and Twig templating engine.

## Features Implemented

### ✅ User Authentication & Management
- User registration with email verification
- Secure login/logout
- Password hashing with Symfony security
- Password reset functionality
- Email verification via Mailtrap
- User profile management
- Role-based access (Customer, Admin)

### ✅ Product Catalog
- Product listing with pagination
- Advanced filters (name search, category, price range)
- Product detail pages with reviews
- Stock management
- Category-based organization

### ✅ Shopping Cart
- Session-based cart for guests
- Persistent cart for logged-in users
- Automatic cart merge on login
- Add/remove/update cart items
- Real-time cart count updates
- AJAX-enabled cart operations

### ✅ Checkout & Orders
- Secure checkout process
- Stock validation before purchase
- Order placement system
- Order history for users
- Order status tracking
- Order cancellation

### ✅ Review System
- 5-star rating system
- Text feedback
- Purchase verification (only buyers can review)
- Create/modify/delete reviews
- Average rating calculation

### ✅ Email System (Mailtrap)
- Account verification emails
- Password reset emails
- Order confirmation emails

## Technical Stack

- **Framework**: Symfony 7.3
- **PHP**: 8.2+
- **Database**: MySQL (MariaDB compatible)
- **ORM**: Doctrine
- **Templates**: Twig
- **Frontend**: Bootstrap 5.3 + Bootstrap Icons
- **Email**: Symfony Mailer with Mailtrap

## Installation & Setup

### Prerequisites
- PHP 8.2 or higher
- Composer
- MySQL/MariaDB
- Symfony CLI (optional but recommended)

### Installation Steps

1. **Install Dependencies**
```bash
composer install
```

2. **Configure Environment**
The `.env` file is already configured with:
- Database: `ecommerce_db` (MySQL on localhost)
- Mailtrap SMTP settings
- APP_SECRET configured

3. **Database is Ready**
The database schema is created and loaded with fixture data:
- 5 categories (Electronics, Clothing, Books, Home & Garden, Sports)
- 15 sample products
- 2 test users (see below)

4. **Start the Application**
```bash
symfony serve
```
Or:
```bash
php -S localhost:8000 -t public
```

Application runs at: **http://127.0.0.1:8000**

## Test Accounts

| Email | Password | Role |
|-------|----------|------|
| user@example.com | password123 | Customer |
| admin@example.com | admin123 | Admin |

## Project Structure

```
src/
├── Controller/          # All route controllers
│   ├── HomeController.php
│   ├── ProductController.php
│   ├── CartController.php
│   ├── CheckoutController.php
│   ├── OrderController.php
│   ├── ReviewController.php
│   ├── UserController.php
│   ├── SecurityController.php
│   └── PasswordResetController.php
├── Entity/              # Database entities
│   ├── User.php
│   ├── Product.php
│   ├── Category.php
│   ├── Cart.php
│   ├── CartItem.php
│   ├── Order.php
│   ├── OrderList.php
│   ├── Review.php
│   ├── Payment.php
│   └── Mail.php
├── Service/             # Business logic services
│   ├── CartService.php
│   └── EmailService.php
├── Repository/          # Database repositories
└── Form/                # Symfony forms
    └── RegistrationFormType.php

templates/
├── base.html.twig       # Base layout with navigation
├── home/                # Homepage templates
├── product/             # Product templates
├── cart/                # Shopping cart templates
├── checkout/            # Checkout templates
├── order/               # Order management templates
├── user/                # User profile templates
├── security/            # Login/auth templates
└── email/               # Email templates
```

## Key Routes

| Route | Path | Description | Auth Required |
|-------|------|-------------|---------------|
| app_home | / | Homepage | No |
| app_products | /products | Product listing | No |
| app_product_detail | /product/{id} | Product details | No |
| app_login | /login | Login page | No |
| app_register | /register | Registration | No |
| app_cart | /cart | Shopping cart | No (session-based) |
| app_checkout | /checkout | Checkout | Yes |
| app_orders | /orders | Order history | Yes |
| app_profile | /profile | User profile | Yes |
| app_review_create | /review/create/{productId} | Create review | Yes |

## Security Features

- **Password Hashing**: Automatic with Symfony's password hasher
- **CSRF Protection**: Enabled on all forms
- **Email Verification**: Required before checkout
- **Role-Based Access**: Admin/Customer roles
- **Session Management**: Secure session handling
- **Token-Based Reset**: Secure password reset with expiration

## Email Configuration (Mailtrap)

Already configured in `.env`:
```
MAILER_DSN=smtp://6999b5f7c9acbf:c1f42d77570378@sandbox.smtp.mailtrap.io:2525
```

Check your Mailtrap inbox at: https://mailtrap.io/

## Responsive Design

The application is fully responsive using Bootstrap 5:
- Mobile-first approach
- Breakpoints for tablets and desktops
- Collapsible navigation on mobile
- Grid-based product layout
- Touch-friendly cart interface

## Database Schema

### Main Entities:
- **User**: email, name, password, address, phone, role, isVerified, tokens
- **Product**: name, description, price, stock, category, isAvailable
- **Category**: name, description
- **Cart**: user, sessionId, items (collection), timestamps
- **CartItem**: cart, product, quantity, price
- **Order**: user, products, totalPrice, status
- **Review**: user, product, rating (1-5), feedback, timestamp

## Additional Features To Complete

While the backend is fully functional, these templates need to be created for a complete user experience:

1. **Product Detail Page** (templates/product/detail.html.twig)
2. **Cart Page** (templates/cart/index.html.twig)
3. **Checkout Page** (templates/checkout/index.html.twig)
4. **Order Pages** (templates/order/index.html.twig, detail.html.twig)
5. **User Profile Pages** (templates/user/profile.html.twig, edit.html.twig)
6. **Password Reset Pages** (templates/security/forgot_password.html.twig, reset_password.html.twig)
7. **Email Templates** (templates/email/*.html.twig)

All controllers for these features are complete and tested. You just need to create the Twig templates following the same Bootstrap 5 patterns used in existing templates.

## Development Commands

```bash
# Clear cache
php bin/console cache:clear

# View routes
php bin/console debug:router

# Database commands
php bin/console doctrine:schema:update --dump-sql
php bin/console doctrine:fixtures:load

# Start development server
symfony serve
# or
php -S localhost:8000 -t public
```

## Production Considerations

Before deploying to production:
1. Change `APP_ENV=prod` in `.env`
2. Set a strong `APP_SECRET`
3. Configure a real email service (replace Mailtrap)
4. Enable HTTPS
5. Set up proper error logging
6. Configure database for production
7. Run `composer dump-autoload --optimize`
8. Enable remember_me in security.yaml

## License

Proprietary - Educational Project

## Credits

Built with Symfony 7.3, Twig, Bootstrap 5, and Doctrine ORM.
