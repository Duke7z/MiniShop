# MiniShop

E-commerce application with admin panel built with Nette Framework. Demonstrates REST API integration, AJAX cart, and order management.

## Stack

- **Backend:** PHP 8.2, Nette 3.2, MySQL 8.0
- **Frontend:** Bootstrap 5, Vanilla JavaScript
- **DevOps:** Docker Compose
- **Quality:** PHPStan level 7, PSR-12, Codeception

## Features

- **Product catalog** - Search, filters, pagination
- **AJAX shopping cart** - Real-time updates without page reload
- **Order processing** - Automatic stock management and order workflow
- **Admin panel** - Full CRUD for products and orders
- **REST API** - JSON endpoints for integration
- **Authentication** - Secure admin access with bcrypt

## Installation

```bash
git clone https://github.com/duke7z/minishop.git
cd minishop

# Start containers
docker-compose up -d

# Install dependencies
docker-compose exec web composer install

# Access application
http://localhost:8082
```

Database initializes automatically with sample data (4 categories, 7 products, admin user).

## Configuration

Admin credentials (default):
```
Username: admin
Password: admin123
```

Database connection configured in `config/common.neon`.

## Development

```bash
# Run tests
docker-compose exec web composer test

# Static analysis
docker-compose exec web composer phpstan

# Code style check
docker-compose exec web composer phpcs
```

## API

### `GET /api/products`
Returns all products as JSON.

### `GET /api/product/{id}`
Returns single product by ID.

### `GET /api/search?q={query}`
Search products by title or description.

### `GET /api/categories`
Returns all categories.

**Response format:**
```json
{
  "status": "success",
  "data": [...],
  "count": 7
}
```

## Architecture

```
minishop/
├── app/
│   ├── Model/              # Repositories (data access)
│   ├── Presenters/         # Controllers
│   │   ├── AdminPresenter  # Admin CRUD
│   │   ├── ApiPresenter    # REST API
│   │   ├── CartPresenter   # Shopping cart
│   │   └── templates/      # Latte templates
│   └── Router/             # Routing
├── config/
│   └── common.neon         # DI container config
├── database/
│   └── init.sql            # Schema + seed data
├── tests/                  # Codeception tests
├── www/                    # Web root
│   ├── index.php          # Entry point
│   ├── css/
│   └── js/                # AJAX cart
└── docker-compose.yml
```

### Key Components

**Authentication**
- Nette Security with bcrypt
- Session-based auth
- Protected admin routes

**Shopping Cart**
- Session storage
- AJAX with JSON responses
- Real-time updates

**Order Management**
- Transaction-safe order creation
- Automatic stock reduction/restoration
- Order status workflow (new → processing → shipped → completed)

## Project Structure

**Presenters (MVC Controllers):**
- `HomepagePresenter` - Product listing with search/filters
- `ProductPresenter` - Product detail page
- `CartPresenter` - Shopping cart operations
- `CheckoutPresenter` - Order creation
- `AdminPresenter` - Product/order management
- `ApiPresenter` - REST API endpoints

**Repositories:**
- `ProductRepository` - Product CRUD + search
- `CategoryRepository` - Category management
- `OrderRepository` - Order CRUD + stock control

## License

MIT

## Author

Volodymyr Akimov · [GitHub](https://github.com/duke7z) · akimovvova7@gmail.com
