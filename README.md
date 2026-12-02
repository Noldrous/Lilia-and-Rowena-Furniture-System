# Lillia and Rowena Furniture

Handcrafted solid timber and architectural furniture showroom, custom design portal, and workshop management system.

## Architecture Overview

- **Web Root (`public/`)**: `public/index.php`, `public/api.php`, `public/home.php`, `public/logout.php`, `public/index.html`, `public/catalog.html`, `public/login.html`, `public/dashboard.html`
- **Frontend Assets (`public/assets/`)**: `css/`, `js/` (`store.js`, `app.js`, `dashboard.js`, `login.js`, `analytics.js`, `feedback.js`), `images/`
- **PHP Backend (PSR-4 & OOP in `src/`)**:
  - `src/App/Controllers/HomeControllers.php`
  - `src/App/Models/` (`BaseModel.php`, `Product.php`, `StandardProduct.php`, `CustomizedProduct.php`, `User.php`, `AnalyticsReport.php`)
  - `src/App/Views/` (`home.php`, `login.php`)
  - `src/Library/` (`Database.php`, `OrderQueue.php`, `HashTable.php`, `OrderCompletion.php`, `helpers.php`, `Contracts/DataStructureInterface.php`, `Exceptions/AppException.php`)
- **Configuration & Database**: `config/` (`bootstrap.php`, `database.php`), `database/furniture.sql`
- **Tests & Tools**: `tests/php/analytics-report.php`, `tests/js/`, `tools/server.mjs`, `docs/`

## Running Locally

1. Start the development server:
   ```bash
   npm run dev
   ```
2. Run the automated test suite:
   ```bash
   npm test
   ```
