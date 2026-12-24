<p align="center">
  <a href="https://techbyte.dawidolko.pl/"><img src="docs/readme/banner.webp" alt="TechByte: a computer, a laptop and components from the catalogue of the store" width="100%"></a>
</p>

# TechByte-Project-Laravel

> 🚀 **Modern E-Commerce Platform for Computer Store** - A Laravel application with a JavaScript frontend, a PHP backend, and a PL/SQL Oracle database

![Laravel](https://img.shields.io/badge/Laravel-11%20%2F%2012-FF2D20?logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.2-777BB4?logo=php&logoColor=white)
![Oracle](https://img.shields.io/badge/Oracle-19c-F80000?logo=oracle&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8-4479A1?logo=mysql&logoColor=white)
![Blade](https://img.shields.io/badge/Blade-templates-F05340?logo=laravel&logoColor=white)
![License](https://img.shields.io/badge/License-MIT-green)

**Live site:** [techbyte.dawidolko.pl](https://techbyte.dawidolko.pl) · **Documentation:** [Markdown](docs/README.md) · [PDF](docs/documentation.pdf) (in Polish)

## 📋 Description

Welcome to the **TechByte** computer store repository! This project showcases a comprehensive e-commerce platform offering a wide selection of computer products, including laptops, desktop computers, components, and accessories. Built with modern web technologies and enterprise-grade database management, this platform demonstrates professional full-stack development practices.

The application features a dynamic JavaScript frontend, robust Laravel backend, and Oracle PL/SQL database with advanced stored procedures, triggers, and data management capabilities. The shop exists in two variants: `backend/` runs on Oracle 19c, which was the subject of the course, and `backend-clear-laravel/` is the same application on MySQL, which is what the live site runs. This repository exemplifies best practices in database design, backend development, and responsive user interface implementation.

## 📁 Repository Structure

```
TechByte-Project-Laravel/
├── 📁 .tools/                         # Development tools and utilities
│   └── 🐳 docker/                     # Docker configuration for the Laravel backend (MySQL variant)
│       ├── 📄 docker-compose.yml      # Docker Compose setup
│       ├── 📄 docker-compose.prod.yml # Production setup
│       ├── 🐋 Dockerfile              # Laravel app container
│       ├── ⚙️ nginx.conf              # Nginx configuration
│       ├── 🚀 entrypoint.sh           # Auto-initialization script
│       └── 📖 README.md               # Docker documentation
├── 📁 frontend/                       # Static JavaScript frontend, the prototype of the views
│   ├── 📄 index.html                  # Main store homepage
│   ├── 🛒 cart.html, checkout.html    # Shopping cart and checkout pages
│   ├── 💻 computers.html              # Desktop computers catalog
│   ├── 💼 laptops.html                # Laptops catalog
│   ├── 🔩 components.html             # Components catalog
│   ├── ❤️ favorite.html, sales.html   # Favorites and hot offers
│   ├── 👤 account.html, login.html    # User account management
│   ├── 📧 contact.html, faq.html      # Contact page and FAQ
│   └── 🎨 assets/                     # Images, styles, and scripts
├── 📁 backend/                        # Laravel 11 application on Oracle 19c
│   ├── 📁 app/                        # Controllers and models
│   ├── 📁 database/                   # Migrations and seeders
│   ├── 📁 routes/                     # Customer and employee routes
│   ├── 📁 config/                     # Framework configuration, default connection: oracle
│   └── 📁 scripts/                    # Workers for the complaints and newsletter queues
├── 📁 backend-clear-laravel/          # The same application on Laravel 12 and MySQL (production)
│   ├── 📁 app/                        # Application core logic
│   ├── 📁 database/                   # Migrations and seeders
│   ├── 📁 routes/                     # Web routes
│   └── 📁 config/                     # Framework configuration
├── 📁 plsql-oracle19c/                # PL/SQL database scripts
│   ├── 📜 procedures.sql              # Stored procedures, functions and packages
│   ├── 🔄 export.sql                  # Schema: tables, constraints, sequences, triggers
│   ├── 📦 export_of_data.sql          # Data export
│   ├── 🗑️ delete.sql                  # Data deletion scripts
│   ├── 🧹 clear.sql                   # Database cleanup scripts
│   └── 🐍 python-codes/               # Helper scripts used to prepare the data
├── 📁 entity-relationship-diagram/    # Database design documentation
│   ├── 🖼️ ERD diagram.png             # Latest ER diagram
│   ├── 🖼️ erd-oraclsqldeveloper.png   # ER diagram from SQL Developer
│   ├── 📁 betaVersion/                # Earlier versions, as PDF and PNG
│   └── 📖 README.md                   # ER diagram documentation
├── 📁 docs/                           # Project documentation
│   ├── 📚 documentation.pdf, .docx    # Full documentation
│   ├── 📐 img/                        # Class, use case, activity, sequence and state diagrams
│   ├── 📝 prototypes/                 # Project descriptions v1 to v3
│   └── 📖 README.md                   # Documentation in English
├── 📁 .github/workflows/              # CI/CD automation
├── ⚙️ .env.example                    # Environment configuration template
├── 🔒 .gitignore                      # Git ignore rules
├── 🤝 CONTRIBUTING.md                 # Contribution guidelines
├── 📄 LICENSE                         # MIT License
└── 📖 README.md                       # Project documentation
```

## 🚀 Getting Started

### 🐳 Quick Start with Docker (Recommended)

The easiest way to run the Laravel application, with a MySQL database configured for you:

```bash
# Go to the Docker folder
cd .tools/docker

# Create the environment file of the application, if there is none yet
cp ../../backend-clear-laravel/.env.example ../../backend-clear-laravel/.env

# Start the whole environment
docker compose up -d

# The first start takes 5 to 10 minutes (images, dependencies, migrations, seeders)
# The application will be available at: http://localhost:8080
```

**📖 Detailed Docker documentation:** see [.tools/docker/README.md](.tools/docker/README.md) (in Polish)

**✨ What is configured automatically:**

- ✅ MySQL 8.0 database (port 3307 on the host)
- ✅ PHP 8.2 with the required extensions and Composer
- ✅ Nginx web server
- ✅ Automatic database migrations
- ✅ Automatic seeding of the test data
- ✅ Storage configuration for the product photos

---

### 🔧 Traditional Installation (Manual, with Oracle)

#### 1. Clone the Repository

```bash
git clone https://github.com/dawidolko/TechByte-Project-Laravel.git
cd TechByte-Project-Laravel
```

#### 2. Database Setup (Oracle 19c)

Run the scripts in this order, with SQL\*Plus or SQL Developer:

```sql
@plsql-oracle19c/export.sql          -- tables, constraints, sequences, triggers
@plsql-oracle19c/export_of_data.sql  -- catalogue and reference data
@plsql-oracle19c/procedures.sql      -- procedures, functions, packages
```

Instead of the first two scripts you can let Laravel create and fill the tables with `php artisan migrate:fresh --seed`.

#### 3. Backend Configuration

```bash
cd backend

# Install PHP dependencies (the OCI8 extension must be enabled)
composer install

# Copy environment configuration
cp .env.example .env
php artisan key:generate
php artisan storage:link

# Edit .env file with your database credentials and settings
# Start PHP backend server
php artisan serve
```

- The application runs at [http://localhost:8000](http://localhost:8000)

For the MySQL variant do the same in `backend-clear-laravel/`; it needs no Oracle and no OCI8.

#### 4. Frontend Setup (static prototype)

```bash
# Open frontend in browser or use a local server
cd frontend
# Using Python simple server
python -m http.server 3000
# Or using Node.js http-server
npx http-server -p 3000
```

- Access the prototype at [http://localhost:3000](http://localhost:3000)

## ⚙️ System Requirements

### **🐳 Docker Setup (Recommended):**

- **Docker Desktop** (the latest version)
- **Docker Compose** v2
- **2GB of free RAM** minimum
- **5GB of free disk space**

> ⚡ With Docker everything is configured automatically - you do not have to install a database, PHP, or Composer!

---

### **Essential Tools (Manual Setup):**

- **Oracle Database 19c** or higher (or MySQL 8 for `backend-clear-laravel/`)
- **PHP** (version 8.2 or higher) with the OCI8 extension
- **Composer** for PHP dependencies
- **Web Server** (Apache, Nginx, or PHP built-in server)
- **Modern Web Browser** (Chrome, Firefox, Safari, Edge)
- **Git** for version control

### **Development Environment:**

- **Code Editor** (VS Code, PhpStorm, WebStorm)
- **SQL Developer** or **SQLcl** for database management
- **Postman** or **Insomnia** for testing requests
- **Node.js** (optional, for development tools)

### **Database Requirements:**

- **Oracle Database 19c** with PL/SQL support
- **SQL\*Plus** for script execution
- Proper database user privileges for DDL/DML operations

### **Recommended Extensions:**

- **PHP** syntax highlighting and IntelliSense
- **SQL** formatting and validation
- **Prettier** for code formatting
- **ESLint** for JavaScript code quality
- **Live Server** for frontend development

## ✨ Key Features

### **🛒 E-Commerce Functionality**

- Complete product catalog with laptops, desktops, and components, each with its own listing and product page
- Search across the whole catalogue
- Hot offers with promotional prices
- Advanced shopping cart with real-time price calculations
- Checkout with order management (a demonstration, no card is charged)
- Product opinions with ratings, and complaints filed from an order
- Newsletter subscription

### **👤 User Management**

- User registration and authentication system
- Personal account dashboard with order history
- Favorite products and wishlist functionality
- Two separate areas: customers sign in through the `customer` guard and employees through the `employee` guard

### **🗄️ Database Architecture**

- Comprehensive Entity-Relationship Diagram (ERD)
- Advanced PL/SQL stored procedures and triggers
- Optimized data export and import capabilities
- Transaction management and data integrity constraints
- Queues for complaints and newsletter messages in the Oracle variant

### **📱 Responsive Design**

- Fully optimized for mobile, tablet, and desktop devices
- Modern CSS Grid and Flexbox layouts
- Intuitive navigation and user experience

### **🔐 Security Features**

- Session management and authentication with hashed passwords
- Queries through Eloquent and prepared statements
- Environment-based configuration management

### **📊 Administrative Tools**

- Employee panel: dashboard with orders by year, order statuses, products, customers and complaints
- Database management scripts for maintenance
- Data export functionality for backup and analysis
- Comprehensive documentation

## 🛠️ Technologies Used

- **Frontend:** HTML5, CSS3, JavaScript (ES6+)
- **Backend:** PHP 8.2, Laravel 11 (Oracle) and Laravel 12 (MySQL), Blade
- **Database:** Oracle Database 19c, PL/SQL, `yajra/laravel-oci8`; MySQL 8 on the live site
- **DevOps:** Docker, Docker Compose, Nginx
- **Version Control:** Git, GitHub
- **CI/CD:** GitHub Actions for automated workflows
- **Documentation:** Markdown, UML diagrams, Entity-Relationship Diagrams

## 🗄️ Database

![Entity relationship diagram of the store with products, orders, customers and the related tables](entity-relationship-diagram/ERD%20diagram.png)

| File | What it does |
| ---- | ------------ |
| `export.sql` | Schema: tables, constraints, sequences, triggers. |
| `export_of_data.sql` | The catalogue and reference data. |
| `procedures.sql` | Procedures and functions for products, customers, ratings and promotions, and the packages `pkg_products` and `pkg_complaints`. |
| `delete.sql`, `clear.sql` | Tear-down and truncation, for a clean re-run. |
| `python-codes/` | Helper scripts used to generate and load data. |

Tables behind the shop: `products`, `categories`, `products_categories`, `specifications`, `photos_products`, `customers`, `employees`, `orders`, `order_product`, `shipments`, `opinions`, `complaints`, `sale`, `newsletter`.

## 🌍 Live Demo

The project is deployed and available at: **[https://techbyte.dawidolko.pl](https://techbyte.dawidolko.pl)**

## 🖼️ Preview

[<img src="frontend/assets/images/Main.png" width="80%" alt="Home page of the TechByte store with the banner, the menu and the categories"/>](frontend/assets/images/Main.png)

| Laptops | Product page |
| ------- | ------------ |
| ![Laptops listing on the live site](docs/readme/laptops.webp) | ![Page of a desktop computer with its photo gallery](docs/readme/product.webp) |

## 🤝 Contributing

Contributions are highly welcomed! Here's how you can help:

- 🐛 **Report bugs** - Found an issue? Let us know!
- 💡 **Suggest improvements** - Have ideas for better features?
- 🔧 **Submit pull requests** - Share your enhancements and solutions
- 📖 **Improve documentation** - Help make the project clearer

Please see our detailed contribution guidelines in the [CONTRIBUTING.md](CONTRIBUTING.md) file before submitting your contributions.

## 👨‍💻 Authors

Created by:

- **[Dawid Olko](https://github.com/dawidolko)** - Project Lead & Full-Stack Development
- **[Piotr Smoła](https://github.com/piotrsmola)** - Database Design & Backend Development

## ♿ Accessibility

An accessibility panel in the corner of every page changes text size, contrast, font and motion, and remembers the choice on the device. It sits on top of the markup and does not replace accessible markup.

## ❤️ Support

Like the project? You can support it with [GitHub Sponsors](https://github.com/sponsors/dawidolko) or [Buy Coffee](https://buycoffee.to/dawidolko).

## 📄 License

This project is open source and available under the [MIT License](LICENSE).
