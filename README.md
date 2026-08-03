# MiniShop

Professional e-commerce application built with **Nette Framework** demonstrating modern PHP development practices.

[![CI](https://github.com/duke7z/minishop/workflows/CI/badge.svg)](https://github.com/duke7z/minishop/actions)
[![PHP Version](https://img.shields.io/badge/PHP-8.2-blue.svg)](https://www.php.net/)
[![Nette](https://img.shields.io/badge/Nette-3.2-green.svg)](https://nette.org/)

## 🎯 Project Goals

Portfolio project showcasing:
- Clean, PSR-12 compliant code
- Modern PHP 8.2+ features
- Test-driven development
- RESTful API design
- Docker containerization
- CI/CD automation

## 🚀 Features

### Customer Features
- **Product Catalog** - Browse products with search, filters, and pagination
- **AJAX Shopping Cart** - Add/update/remove items without page reload
- **Smart Checkout** - Stock validation and automatic inventory management
- **Responsive Design** - Bootstrap 5 UI works on all devices

### Admin Panel
- **Authentication** - Secure login system (admin/admin123)
- **Product Management** - Full CRUD operations for products
- **Order Management** - View, filter, and update order status
- **Stock Control** - Automatic stock reduction on orders, restoration on cancellation

### Developer Features
- **REST API** - JSON endpoints for products, categories, and search
- **Code Quality** - PHPStan (level 7), PHP CodeSniffer (PSR-12)
- **Testing** - Codeception unit tests
- **CI/CD** - GitHub Actions pipeline
- **Debugging** - Tracy debugger with database panel

## 🛠 Tech Stack

**Backend:**
- PHP 8.2+ with Nette Framework 3.2
- MySQL 8.0
- Latte template engine

**Frontend:**
- Bootstrap 5
- Vanilla JavaScript (AJAX)
- Responsive design

**Development:**
- Docker Compose
- Codeception testing
- PHPStan static analysis
- PHP CodeSniffer (PSR-12)
- GitHub Actions CI/CD

## 📦 Installation

### Prerequisites
- Docker & Docker Compose
- Git

### Quick Start

```bash
# Clone repository
git clone https://github.com/duke7z/minishop.git
cd minishop

# Start containers
docker-compose up -d

# Install dependencies
docker-compose exec web composer install

# Set permissions (if needed)
docker-compose exec web chmod -R 777 temp log

# Access application
open http://localhost:8082
```

### Database

MySQL initializes automatically with sample data:
- 4 categories
- 7 products
- 1 admin user (admin/admin123)

## 🧪 Testing & Quality

```bash
# Run all tests
docker-compose exec web composer test

# Run specific test suites
docker-compose exec web composer test:unit
docker-compose exec web composer test:functional

# Code quality checks
docker-compose exec web composer phpstan   # Static analysis
docker-compose exec web composer phpcs     # Code style check
docker-compose exec web composer phpcbf    # Auto-fix style issues

# Run all checks
docker-compose exec web composer check
```

## 🔌 REST API

All endpoints return JSON responses.

### Products

```bash
# List all products
GET /api/products

# Get single product
GET /api/product/{id}

# Search products
GET /api/search?q={query}
```

### Categories

```bash
# List all categories
GET /api/categories
```

### Response Format

```json
{
  "status": "success",
  "data": [...],
  "count": 7
}
```

## 📂 Project Structure

```
minishop/
├── app/
│   ├── Model/              # Repositories (business logic)
│   ├── Presenters/         # Controllers (MVC)
│   │   ├── AdminPresenter  # Admin panel CRUD
│   │   ├── ApiPresenter    # REST API
│   │   ├── CartPresenter   # Shopping cart
│   │   └── templates/      # Latte templates
│   └── Router/             # Routing configuration
├── config/
│   └── common.neon         # DI container & app config
├── database/
│   └── init.sql            # Schema + sample data
├── tests/
│   ├── Unit/               # Unit tests
│   └── Functional/         # Functional tests
├── www/
│   ├── index.php           # Entry point
│   ├── css/                # Custom styles
│   └── js/                 # AJAX cart functionality
├── .github/workflows/      # CI/CD pipeline
└── docker-compose.yml      # Container orchestration
```

## 🎨 Key Implementation Details

### Authentication
- Nette Security with bcrypt password hashing
- Session-based authentication
- Protected admin routes

### Shopping Cart
- Session-based storage
- AJAX operations with JSON responses
- Real-time UI updates

### Order Management
- Transaction-safe order creation
- Automatic stock reduction on checkout
- Stock restoration on order cancellation
- Order status workflow (new → processing → shipped → completed)

### Code Quality
- PSR-12 coding standard
- Type hints everywhere
- PHPStan level 7 compliance
- Comprehensive docblocks

## 🚀 Deployment

### Production Checklist
1. Set `$configurator->setDebugMode(false)` in Bootstrap.php
2. Update database credentials in config/common.neon
3. Set strong passwords for admin users
4. Configure HTTPS
5. Set proper file permissions (no 777 in production)
6. Enable OPcache for better performance

### Environment Variables
See `.env.example` for required configuration.

## 📊 Screenshots

### Customer Interface
- Homepage with search & filters
- Product catalog with pagination
- AJAX shopping cart
- Checkout process

### Admin Panel
- Product management (CRUD)
- Order management & status updates
- Stock tracking

*(Add actual screenshots when deploying)*

## 🤝 Contributing

This is a portfolio project. Feel free to fork and adapt for your needs.

## 📄 License

MIT License - see [LICENSE](LICENSE) file for details.

## 👨‍💻 Author

**Volodymyr Akimov**
- GitHub: [@duke7z](https://github.com/duke7z)
- Email: akimovvova7@gmail.com
- Portfolio: [Your Portfolio URL]

## 🙏 Acknowledgments

- Built with [Nette Framework](https://nette.org/)
- UI powered by [Bootstrap 5](https://getbootstrap.com/)
- Testing with [Codeception](https://codeception.com/)
- Debugging with [Tracy](https://tracy.nette.org/)

---

**Project Status:** ✅ Production Ready

Last Updated: August 2026
