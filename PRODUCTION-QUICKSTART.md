# Quick Production Deployment - Frontend

## 🚀 Quick Start (5 minutes)

### 1. Update .env
```bash
# Set these BEFORE building
BACKEND_API_URL=https://api.yourdomain.com/api
VITE_BACKEND_API_URL=https://api.yourdomain.com/api
APP_URL=https://yourdomain.com
APP_ENV=production
APP_DEBUG=false
```

### 2. Install & Build
```bash
composer install --no-dev --optimize-autoloader
npm ci
npm run build  # MUST run AFTER setting VITE_BACKEND_API_URL
```

### 3. Optimize & Deploy
```bash
php artisan key:generate
php artisan config:cache
php artisan route:cache
php artisan view:cache
chmod -R 775 storage bootstrap/cache
```

## ✅ Verification Checklist

```bash
# ✓ Check backend URL is set
php artisan tinker
>>> config('services.backend.url')

# ✓ Check JavaScript has production URL (not localhost)
grep "baseURL" public/build/assets/*.js

# ✓ Test backend connectivity
curl $BACKEND_API_URL/products

# ✓ Check logs for errors
tail -f storage/logs/laravel.log
```

## ⚠️ CRITICAL: Two Environment Variables Required

1. **BACKEND_API_URL** - For PHP server-side API calls
2. **VITE_BACKEND_API_URL** - For JavaScript client-side API calls

Both MUST point to the same backend API URL.

## 🔧 Common Issues

**"Backend API URL not configured"**
→ Add `BACKEND_API_URL` to `.env` and run `php artisan config:cache`

**JavaScript still has "localhost"**
→ Set `VITE_BACKEND_API_URL` in `.env` then rebuild: `npm run build`

**CORS errors**
→ Update backend `.env` with `FRONTEND_URL=https://yourdomain.com`

## 📝 Files Changed for Production

✅ No hardcoded URLs in code  
✅ All services use environment configuration  
✅ JavaScript built from environment variables  
✅ Middleware validates configuration  

See `PRODUCTION-DEPLOYMENT.md` for complete guide.
