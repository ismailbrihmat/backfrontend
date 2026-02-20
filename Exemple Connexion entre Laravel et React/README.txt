# React + Laravel Product Manager
## Full-Stack Application with MySQL Database

This project demonstrates how a React.js frontend connects to a Laravel backend API with a MySQL database for complete product management. Perfect for learning full-stack development with real database integration.

## PROJECT STRUCTURE

```
Exemple Connexion entre Laravel et React/
├── backend/          # Laravel API backend with MySQL database
├── frontend/         # React frontend with product form and table
└── README.txt        # This file
```

## BACKEND SETUP - DETAILED STEPS

### 1. Create Laravel Project
**Command:** `composer create-project laravel/laravel backend`
**Files Created:**
- `backend/composer.json` - Project dependencies
- `backend/artisan` - Laravel command line tool
- `backend/bootstrap/app.php` - Application bootstrap file
- `backend/.env.example` - Environment configuration template

### 2. Configure Database Connection
**File Modified:** `backend/.env`
**Changes Made:**
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=product_manager
DB_USERNAME=root
DB_PASSWORD=
```
**Purpose:** Connect Laravel to MySQL database via XAMPP

### 3. Create Product Model and Migration
**Command:** `php artisan make:model Product -m`
**Files Created:**
- `backend/app/Models/Product.php` - Eloquent model for products table
- `backend/database/migrations/2026_02_20_024227_create_products_table.php` - Database schema

### 4. Configure Product Model
**File Modified:** `backend/app/Models/Product.php`
**Content Added:**
```php
protected $fillable = ['name', 'description', 'price', 'category', 'stock'];
```
**Purpose:** Define which fields can be mass-assigned

### 5. Design Database Schema
**File Modified:** `backend/database/migrations/2026_02_20_024227_create_products_table.php`
**Schema Created:**
```php
Schema::create('products', function (Blueprint $table) {
    $table->id();
    $table->string('name');
    $table->text('description')->nullable();
    $table->decimal('price', 8, 2);
    $table->string('category')->nullable();
    $table->integer('stock')->default(0);
    $table->timestamps();
});
```
**Purpose:** Define products table structure with all necessary columns

### 6. Create Product Seeder
**Command:** `php artisan make:seeder ProductSeeder`
**File Created:** `backend/database/seeders/ProductSeeder.php`
**Content Added:**
```php
Product::create([
    'name' => 'Laptop',
    'description' => 'High-performance laptop for professionals',
    'price' => 999.99,
    'category' => 'Electronics',
    'stock' => 15
]);
// Plus 2 more sample products
```
**Purpose:** Populate database with initial sample data

### 7. Create API Routes
**File Created:** `backend/routes/api.php`
**Routes Defined:**
```php
// GET all products
Route::get('/products', function () {
    return Product::orderBy('created_at', 'desc')->get();
});

// POST a new product
Route::post('/products', function (Request $request) {
    $request->validate([
        'name' => 'required|string|max:255',
        'description' => 'nullable|string',
        'price' => 'required|numeric|min:0',
        'category' => 'nullable|string|max:100',
        'stock' => 'required|integer|min:0'
    ]);
    
    $product = Product::create([
        'name' => $request->name,
        'description' => $request->description,
        'price' => $request->price,
        'category' => $request->category,
        'stock' => $request->stock
    ]);
    
    return response()->json($product, 201);
});
```
**Purpose:** Define RESTful API endpoints for product operations

### 8. Configure CORS
**File Modified:** `backend/bootstrap/app.php`
**Changes Made:**
```php
->withRouting(
    web: __DIR__.'/../routes/web.php',
    api: __DIR__.'/../routes/api.php',  // Added API routes
    commands: __DIR__.'/../routes/console.php',
    health: '/up',
)
->withMiddleware(function (Middleware $middleware): void {
    $middleware->api(prepend: [
        \Illuminate\Http\Middleware\HandleCors::class,  // Added CORS
    ]);
})
```
**Purpose:** Enable cross-origin requests from React frontend

### 9. Run Database Migrations
**Command:** `php artisan migrate`
**Purpose:** Create the products table in MySQL database
**Tables Created:**
- `users` (default Laravel)
- `cache` (default Laravel)
- `jobs` (default Laravel)
- `products` (our custom table)

### 10. Seed Initial Data
**Command:** `php artisan db:seed --class=ProductSeeder`
**Purpose:** Insert sample products into database
**Products Added:**
- Laptop ($999.99, Electronics, 15 units)
- Coffee Mug ($12.50, Kitchen, 50 units)
- Wireless Mouse ($29.99, Electronics, 25 units)

### 11. Start Laravel Server
**Command:** `php artisan serve`
**Server Details:**
- URL: http://127.0.0.1:8000
- Purpose: Serve Laravel API endpoints

## FRONTEND SETUP - DETAILED STEPS

### 12. Create React Project
**Command:** `npx create-react-app frontend`
**Files Created:**
- `frontend/package.json` - Project dependencies
- `frontend/src/App.js` - Main React component
- `frontend/public/index.html` - HTML template

### 13. Install Axios
**Command:** `npm install axios`
**Purpose:** HTTP client for API requests

### 14. Create Products Component
**File Created:** `frontend/src/Products.js`
**Features:**
- State management for products list
- Form for adding new products
- Table for displaying products
- API integration with Laravel backend

### 15. Update Main App Component
**File Modified:** `frontend/src/App.js`
**Changes Made:**
- Removed default React styling
- Imported and rendered Products component
- Simplified layout

## API ENDPOINTS

### GET /api/products
- **Method:** GET
- **Purpose:** Retrieve all products from database
- **Response:** JSON array of product objects
- **Example Response:**
```json
[
    {
        "id": 1,
        "name": "Laptop",
        "description": "High-performance laptop for professionals",
        "price": "999.99",
        "category": "Electronics",
        "stock": 15,
        "created_at": "2026-02-20T02:42:27.000000Z",
        "updated_at": "2026-02-20T02:42:27.000000Z"
    }
]
```

### POST /api/products
- **Method:** POST
- **Purpose:** Create new product
- **Request Body:** JSON with product data
- **Response:** Created product object with ID
- **Validation:** Required fields (name, price, stock)

## DATABASE SCHEMA

### Products Table
```sql
CREATE TABLE products (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description TEXT NULL,
    price DECIMAL(8,2) NOT NULL,
    category VARCHAR(100) NULL,
    stock INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
```

## RUNNING THE APPLICATION

### Prerequisites
1. **XAMPP** installed and running (Apache + MySQL)
2. **Database Created:** `product_manager` in phpMyAdmin
3. **Composer** installed globally
4. **Node.js** and **npm** installed

### Step-by-Step Execution

#### Backend Setup:
1. **Navigate:** `cd backend`
2. **Run Migrations:** `php artisan migrate`
3. **Seed Data:** `php artisan db:seed --class=ProductSeeder`
4. **Start Server:** `php artisan serve`
5. **Result:** Laravel API running on http://127.0.0.1:8000

#### Frontend Setup:
1. **Navigate:** `cd frontend`
2. **Install Dependencies:** `npm install`
3. **Start Server:** `npm start`
4. **Result:** React app running on http://localhost:3000

#### Testing:
1. **API Test:** Visit http://127.0.0.1:8000/api/products
2. **Frontend Test:** Visit http://localhost:3000
3. **Full Flow:** Add product via React form → See it appear in table

## FILE STRUCTURE SUMMARY

### Backend Key Files:
- `backend/.env` - Database configuration
- `backend/app/Models/Product.php` - Product model
- `backend/database/migrations/2026_02_20_024227_create_products_table.php` - Database schema
- `backend/database/seeders/ProductSeeder.php` - Sample data
- `backend/routes/api.php` - API endpoints
- `backend/bootstrap/app.php` - Application configuration

### Frontend Key Files:
- `frontend/src/App.js` - Main application component
- `frontend/src/Products.js` - Product management component
- `frontend/package.json` - Project dependencies

## TROUBLESHOOTING

### Common Issues:
1. **Database Connection:** Ensure XAMPP MySQL is running
2. **Migration Errors:** Database must exist before running migrations
3. **CORS Issues:** Laravel server must be running
4. **Port Conflicts:** React may use different port if 3000 is occupied

### Debug Commands:
- **Check Migration Status:** `php artisan migrate:status`
- **Test Database:** `php artisan tinker`
- **Clear Cache:** `php artisan optimize:clear`
- **Check Routes:** `php artisan route:list`

This detailed breakdown shows every file and command used to create the complete React + Laravel product management system with MySQL database integration.
