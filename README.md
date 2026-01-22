# Laravel Frontend Application

This is the frontend application for the Laravel webapp project. It uses Laravel Blade templating to render views and communicates with the backend API for data.

## Features

- Blade template rendering
- Responsive UI with Tailwind CSS
- Shopping cart functionality
- User authentication UI
- Product browsing and search
- Checkout process
- Order management
- User account management

## Requirements

- PHP 8.2+
- Composer
- Node.js and npm
- Backend API running on port 8000

## Setup

1. Install PHP dependencies:
```bash
composer install
```

2. Install Node dependencies:
```bash
npm install
```

3. Copy and configure the `.env` file (already configured)

4. Generate application key (already done):
```bash
php artisan key:generate
```

5. Build frontend assets:
```bash
npm run build
```

6. For development, run Vite dev server:
```bash
npm run dev
```

7. Start the Laravel server (in a separate terminal):
```bash
php artisan serve --port=8001
```

The frontend will be available at `http://localhost:8001`

## Project Structure

- `resources/views/` - Blade templates
- `resources/css/` - Stylesheets
- `resources/js/` - JavaScript files
- `public/` - Compiled assets
- `app/Http/Controllers/` - Frontend controllers that communicate with backend API
- `app/Services/` - Service classes for cart and data management

## Backend API Configuration

The frontend is configured to communicate with the backend API at:
- Public API: `http://localhost:8000/api`
- Admin API: `http://localhost:8000/api/admin`

These URLs are configured in the `.env` file:
```
BACKEND_API_URL=http://localhost:8000/api
BACKEND_ADMIN_API_URL=http://localhost:8000/api/admin
```

## Running Both Projects

To run the complete application, you need both backend and frontend running:

### Terminal 1 - Backend API:
```bash
cd laravel-webapp-backend
php artisan serve --port=8000
```

### Terminal 2 - Frontend Server:
```bash
cd laravel-webapp-frontend
php artisan serve --port=8001
```

### Terminal 3 - Frontend Assets (Development):
```bash
cd laravel-webapp-frontend
npm run dev
```

Then visit `http://localhost:8001` in your browser.

## Important Notes

- The frontend does NOT have direct database access
- All data operations go through the backend API
- Blade templates render on the server side
- JavaScript makes API calls to the backend for dynamic data
