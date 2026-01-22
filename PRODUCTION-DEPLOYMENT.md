# Production Deployment Guide - Frontend (BFF)

## Overview
This Laravel frontend application acts as a Backend-for-Frontend (BFF) proxy layer. It communicates with the backend API and serves the user-facing website.

**Architecture:**
```
Browser → Frontend (Laravel + JS) → Backend API (Laravel)
         (port 8001/prod)          (port 8000/prod)
```

---

## Environment Configuration

### Required Environment Variables

Add these to your production `.env` file:

```bash
# Application Settings
APP_NAME="FRAMEWORK Supply Co."
APP_ENV=production
APP_KEY=base64:YOUR_PRODUCTION_KEY_HERE
APP_DEBUG=false
APP_URL=https://yourdomain.com

# Backend API URLs - CRITICAL FOR PRODUCTION
# PHP server-side calls
BACKEND_API_URL=https://api.yourdomain.com/api
BACKEND_ADMIN_API_URL=https://api.yourdomain.com/api/admin

# JavaScript client-side calls (MUST match BACKEND_API_URL)
VITE_BACKEND_API_URL=https://api.yourdomain.com/api

# Session & Security
SESSION_DRIVER=file
SESSION_LIFETIME=120
SESSION_ENCRYPT=false
SESSION_PATH=/
SESSION_DOMAIN=null

# Logging
LOG_CHANNEL=stack
LOG_STACK=single
LOG_LEVEL=error

# Cache & Performance
CACHE_STORE=file
```

### Environment Variables Explained

| Variable | Purpose | Example |
|----------|---------|---------|
| `BACKEND_API_URL` | PHP services use this to proxy requests to backend | `https://api.yourdomain.com/api` |
| `VITE_BACKEND_API_URL` | JavaScript uses this for direct API calls from browser | `https://api.yourdomain.com/api` |
| `BACKEND_ADMIN_API_URL` | Admin panel API endpoint (if needed) | `https://api.yourdomain.com/api/admin` |

**⚠️ IMPORTANT:** Both `BACKEND_API_URL` and `VITE_BACKEND_API_URL` must point to the same backend API URL.

---

## Pre-Deployment Checklist

### 1. Update Environment Variables
```bash
# Copy example and edit
cp .env.example .env
nano .env

# Update these values:
# - BACKEND_API_URL=https://api.yourdomain.com/api
# - VITE_BACKEND_API_URL=https://api.yourdomain.com/api
# - APP_URL=https://yourdomain.com
```

### 2. Install Dependencies
```bash
# PHP dependencies
composer install --no-dev --optimize-autoloader

# JavaScript dependencies
npm ci
```

### 3. Build JavaScript Assets
```bash
# CRITICAL: This must be done AFTER setting VITE_BACKEND_API_URL in .env
npm run build

# Verify build output contains production URLs (not localhost)
grep -o "baseURL" public/build/assets/*.js
```

### 4. Generate Application Key
```bash
php artisan key:generate
```

### 5. Optimize Laravel
```bash
# Cache configuration
php artisan config:cache

# Cache routes
php artisan route:cache

# Cache views
php artisan view:cache
```

### 6. Set Permissions
```bash
# Storage and cache directories need write permissions
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

---

## Files Modified for Production Readiness

### ✅ Fixed Files

#### 1. `app/Http/Middleware/WebTokenAuthOptional.php`
**Change:** Removed hardcoded fallback URL `http://localhost:8000/api`
```php
// BEFORE (BAD):
$baseUrl = config('services.backend.url') ?? env('BACKEND_API_URL', 'http://localhost:8000/api');

// AFTER (GOOD):
$baseUrl = config('services.backend.url') ?? env('BACKEND_API_URL');
if (!$baseUrl) {
    Log::error('WebTokenAuthOptional: BACKEND_API_URL not configured');
    return response()->json(['success' => false, 'message' => 'Backend API URL not configured.'], 500);
}
```

#### 2. `config/services.php`
**Change:** Added backend service configuration
```php
'backend' => [
    'url' => env('BACKEND_API_URL'),
    'admin_url' => env('BACKEND_ADMIN_API_URL'),
],
```

#### 3. `.env.example`
**Change:** Added production URL examples and comments
```bash
# Backend API URLs
# Development: http://localhost:8000/api
# Production: https://api.yourdomain.com/api
BACKEND_API_URL=http://localhost:8000/api
BACKEND_ADMIN_API_URL=http://localhost:8000/api/admin

# IMPORTANT: This must match BACKEND_API_URL for JavaScript builds
# Development: http://localhost:8000/api
# Production: https://api.yourdomain.com/api
VITE_BACKEND_API_URL=http://localhost:8000/api
```

#### 4. JavaScript Assets
**Files using environment variables (CORRECT):**
- ✅ `resources/js/api-config.js` - Uses `import.meta.env.VITE_BACKEND_API_URL`
- ✅ `resources/js/app.js` - Imports API_CONFIG
- ✅ `resources/js/checkout.js` - Imports API_CONFIG
- ✅ `resources/js/login.js` - Imports API_CONFIG

**Files using relative URLs (CORRECT for BFF pattern):**
- ✅ `resources/views/pages/account.blade.php` - Calls frontend routes (`/api/users/profile`)
- ✅ `resources/views/pages/orders.blade.php` - Calls frontend routes (`/orders/data`)

These relative URLs hit frontend Laravel routes which then proxy to the backend.

#### 5. PHP Services
**All services properly use environment variables:**
- ✅ `app/Services/ApiService.php` - Base class uses `config('services.backend.url')`
- ✅ `app/Services/UserService.php` - Extends ApiService
- ✅ `app/Services/OrderService.php` - Extends ApiService
- ✅ `app/Services/ProductService.php` - Extends ApiService
- ✅ `app/Services/CartService.php` - Extends ApiService
- ✅ `app/Services/CartMergeService.php` - Extends ApiService

---

## Deployment Steps

### Option 1: Manual Deployment

```bash
# 1. Clone repository
git clone https://github.com/yourusername/laravel-webapp-frontend.git
cd laravel-webapp-frontend

# 2. Install dependencies
composer install --no-dev --optimize-autoloader
npm ci

# 3. Configure environment
cp .env.example .env
nano .env  # Update BACKEND_API_URL and VITE_BACKEND_API_URL

# 4. Generate key
php artisan key:generate

# 5. Build JavaScript assets (AFTER setting VITE_BACKEND_API_URL)
npm run build

# 6. Optimize Laravel
php artisan config:cache
php artisan route:cache
php artisan view:cache

# 7. Set permissions
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache

# 8. Start server (or configure web server)
php artisan serve --host=0.0.0.0 --port=8001
```

### Option 2: Using Docker

Create `Dockerfile`:
```dockerfile
FROM php:8.2-fpm

# Install dependencies
RUN apt-get update && apt-get install -y \
    git curl libpng-dev libonig-dev libxml2-dev zip unzip nodejs npm

# Install PHP extensions
RUN docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd

# Install Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Set working directory
WORKDIR /var/www

# Copy application files
COPY . .

# Install dependencies
RUN composer install --no-dev --optimize-autoloader
RUN npm ci && npm run build

# Set permissions
RUN chown -R www-data:www-data storage bootstrap/cache

# Optimize
RUN php artisan config:cache && \
    php artisan route:cache && \
    php artisan view:cache

EXPOSE 8001
CMD ["php", "artisan", "serve", "--host=0.0.0.0", "--port=8001"]
```

Build and run:
```bash
docker build -t frontend-bff .
docker run -d -p 8001:8001 --env-file .env frontend-bff
```

---

## Web Server Configuration

### Nginx Configuration

```nginx
server {
    listen 80;
    server_name yourdomain.com;
    root /var/www/laravel-webapp-frontend/public;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    index index.php;

    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

### Apache Configuration

```apache
<VirtualHost *:80>
    ServerName yourdomain.com
    DocumentRoot /var/www/laravel-webapp-frontend/public

    <Directory /var/www/laravel-webapp-frontend/public>
        AllowOverride All
        Require all granted
    </Directory>

    ErrorLog ${APACHE_LOG_DIR}/frontend_error.log
    CustomLog ${APACHE_LOG_DIR}/frontend_access.log combined
</VirtualHost>
```

---

## Verifying Deployment

### 1. Check Environment Configuration
```bash
# Verify BACKEND_API_URL is set
php artisan tinker
>>> config('services.backend.url')
=> "https://api.yourdomain.com/api"
```

### 2. Check JavaScript Build
```bash
# Should show production URL, not localhost
grep -o "baseURL.*api" public/build/assets/*.js
```

### 3. Test API Connectivity
```bash
# From frontend server, test backend connection
curl https://api.yourdomain.com/api/products
```

### 4. Check Logs
```bash
# Monitor for configuration errors
tail -f storage/logs/laravel.log
```

### 5. Test Frontend Routes
```bash
# Test homepage
curl https://yourdomain.com/

# Test API proxy (requires authentication)
curl -H "Authorization: Bearer YOUR_TOKEN" https://yourdomain.com/api/users/profile
```

---

## Troubleshooting

### Issue: "Backend API URL not configured" error
**Cause:** `BACKEND_API_URL` not set in `.env`

**Fix:**
```bash
# Add to .env
echo "BACKEND_API_URL=https://api.yourdomain.com/api" >> .env
php artisan config:clear
php artisan config:cache
```

### Issue: JavaScript shows "localhost" in API calls
**Cause:** JavaScript was built without `VITE_BACKEND_API_URL` set

**Fix:**
```bash
# 1. Set environment variable
echo "VITE_BACKEND_API_URL=https://api.yourdomain.com/api" >> .env

# 2. Rebuild JavaScript assets
npm run build

# 3. Verify
grep "baseURL" public/build/assets/*.js
```

### Issue: CORS errors in browser console
**Cause:** Backend API not allowing requests from frontend domain

**Fix:** Update backend `.env`:
```bash
# In backend (laravel-webapp-backend/.env)
FRONTEND_URL=https://yourdomain.com
CORS_ALLOWED_ORIGINS=https://yourdomain.com
```

### Issue: 500 errors on API proxy routes
**Cause:** Backend API unreachable from frontend server

**Fix:**
```bash
# Test connectivity from frontend server
curl https://api.yourdomain.com/api/products

# Check firewall rules
# Check DNS resolution
# Verify backend is running
```

---

## Monitoring & Maintenance

### Log Files
```bash
# Application logs
tail -f storage/logs/laravel.log

# Web server logs (Nginx)
tail -f /var/log/nginx/error.log

# Web server logs (Apache)
tail -f /var/log/apache2/error.log
```

### Performance Optimization
```bash
# Clear and rebuild caches periodically
php artisan cache:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### Security Updates
```bash
# Update dependencies regularly
composer update
npm update

# Rebuild assets after JavaScript updates
npm run build
```

---

## Rollback Procedure

If deployment fails:

```bash
# 1. Restore previous code version
git checkout previous-tag-or-commit

# 2. Restore previous .env
cp .env.backup .env

# 3. Rebuild
composer install --no-dev --optimize-autoloader
npm ci && npm run build

# 4. Clear caches
php artisan config:clear
php artisan cache:clear
php artisan view:clear

# 5. Recache
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

---

## Environment Variables Reference

### Development (.env for local)
```bash
APP_URL=http://localhost:8001
BACKEND_API_URL=http://localhost:8000/api
VITE_BACKEND_API_URL=http://localhost:8000/api
APP_DEBUG=true
LOG_LEVEL=debug
```

### Staging (.env for staging)
```bash
APP_URL=https://staging.yourdomain.com
BACKEND_API_URL=https://staging-api.yourdomain.com/api
VITE_BACKEND_API_URL=https://staging-api.yourdomain.com/api
APP_DEBUG=true
LOG_LEVEL=info
```

### Production (.env for production)
```bash
APP_URL=https://yourdomain.com
BACKEND_API_URL=https://api.yourdomain.com/api
VITE_BACKEND_API_URL=https://api.yourdomain.com/api
APP_DEBUG=false
LOG_LEVEL=error
```

---

## Contact & Support

For deployment issues:
1. Check logs: `storage/logs/laravel.log`
2. Verify environment: `php artisan about`
3. Test backend connectivity: `curl $BACKEND_API_URL/products`

---

**Last Updated:** January 2026  
**Frontend Version:** 1.0  
**Laravel Version:** 11.x  
**PHP Version:** 8.2+  
**Node Version:** 18+
