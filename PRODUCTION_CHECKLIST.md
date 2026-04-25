    # Nikalua Cafe — Production Readiness Checklist

> Complete checklist for deploying Nikalua Cafe to production.

---

## 1. Environment & Configuration

- [ ] Copy `.env.example` to `.env` and configure:
    - `APP_NAME="Nikalua Cafe"`
    - `APP_ENV=production`
    - `APP_DEBUG=false`
    - `APP_URL=https://nikalua.com`
- [ ] Generate application key: `php artisan key:generate`
- [ ] Set strong database credentials
- [ ] Configure mail driver (SMTP / Mailgun / etc.)
- [ ] Configure queue driver (`database` or `redis` for production)
- [ ] Set `SESSION_DRIVER=database` or `redis` for scalability
- [ ] Configure `CACHE_STORE=redis` or `database`
- [ ] Set `LOG_CHANNEL=daily` or `stack`
- [ ] Configure `FILESYSTEM_DISK=public` with proper S3/MinIO if needed

---

## 2. Database

- [ ] Run all migrations: `php artisan migrate --force`
- [ ] Seed essential data (categories, products, admin user):
    ```bash
    php artisan db:seed --class=CategorySeeder
    php artisan db:seed --class=ProductSeeder
    php artisan db:seed --class=UserSeeder
    ```
- [ ] Create a super-admin user with role `admin`
- [ ] Verify all tables created correctly
- [ ] Set up automated database backups

---

## 3. Security

- [ ] Security headers middleware is active (`app/Http/Middleware/SecurityHeaders.php`)
- [ ] CSRF tokens present on all forms (verified via layout `@csrf`)
- [ ] `X-Frame-Options`, `X-Content-Type-Options`, `Referrer-Policy`, `CSP` headers set
- [ ] HSTS enabled for production
- [ ] Admin routes protected by `admin` middleware
- [ ] Fortify authentication configured
- [ ] Rate limiting enabled on login/register routes
- [ ] HTTPS enforced (web server level)
- [ ] `robots.txt` configured (blocks admin/user-only areas)
- [ ] Hide `.env`, `storage/`, `.git/` from public access via web server config

---

## 4. SEO

- [ ] `<x-seo-meta>` component included in `layouts/app.blade.php`
- [ ] Per-page meta descriptions on:
    - [ ] Home (`home.blade.php`)
    - [ ] Products Index (`products/index.blade.php`)
    - [ ] Product Detail (`products/show.blade.php`)
    - [ ] Cart (`pages/cart/index.blade.php`)
- [ ] Open Graph tags active (title, description, image, type)
- [ ] Twitter Card tags active
- [ ] Canonical URLs set on all pages
- [ ] Structured Data (JSON-LD) for Organization + WebSite
- [ ] Dynamic `sitemap.xml` route functional at `/sitemap.xml`
- [ ] `robots.txt` deployed to `/public/robots.txt`
- [ ] Register sitemap with Google Search Console & Bing Webmaster Tools

---

## 5. Performance

- [ ] `loading="lazy"` on all below-the-fold images
- [ ] `loading="eager"` + `fetchpriority="high"` on hero/product detail images
- [ ] CSS minified and concatenated (consider Vite build for production)
- [ ] JavaScript deferred where possible
- [ ] Images optimized (WebP format recommended, use `php artisan storage:link`)
- [ ] Database indexes verified on frequently queried columns
- [ ] Route caching: `php artisan route:cache`
- [ ] Config caching: `php artisan config:cache`
- [ ] View caching: `php artisan view:cache`
- [ ] Event caching: `php artisan event:cache`
- [ ] Consider CDN for static assets

---

## 6. Error Handling

- [ ] Custom error pages created:
    - [ ] `resources/views/errors/404.blade.php`
    - [ ] `resources/views/errors/403.blade.php`
    - [ ] `resources/views/errors/500.blade.php`
    - [ ] `resources/views/errors/419.blade.php`
    - [ ] `resources/views/errors/429.blade.php`
- [ ] Error pages styled with Nikalua branding
- [ ] Error pages have `noindex` meta robots tag
- [ ] Logging configured for production (Sentry/Bugsnag optional)

---

## 7. Features Verification

### Review & Rating System

- [ ] `reviews` table migrated
- [ ] `Review` model with relations to `Product` and `User`
- [ ] Product detail page shows approved reviews with pagination
- [ ] Authenticated users can submit reviews (1 per product)
- [ ] Average rating and review count displayed
- [ ] Reviews auto-approved (or implement admin moderation panel)

### Promo / Voucher System

- [ ] `coupons` table migrated
- [ ] `coupon_usage` table migrated
- [ ] `Coupon` model with validation logic
- [ ] Cart page shows coupon input + applied coupon
- [ ] Coupon validation checks: active, not expired, usage limits, min order
- [ ] Discount calculated correctly (fixed or percentage)
- [ ] Coupon applied at checkout and stored on order

---

## 8. UI/UX Polish

- [ ] Scroll-triggered reveal animations on home page sections
- [ ] IntersectionObserver script in `layouts/app.blade.php`
- [ ] All interactive elements have hover/focus states
- [ ] Mobile responsiveness verified on key pages
- [ ] Loading states on async actions
- [ ] Toast/flash notifications working for all user actions

---

## 9. Pre-Deployment Commands

Run these commands before going live:

```bash
# Install production dependencies
composer install --no-dev --optimize-autoloader
npm install && npm run build

# Laravel optimizations
php artisan migrate --force
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache

# Storage link
php artisan storage:link

# Cache clear (if re-deploying)
php artisan cache:clear
php artisan config:clear

# Optional: Queue worker (for emails, notifications)
php artisan queue:work --daemon
```

---

## 10. Post-Deployment Verification

- [ ] Home page loads correctly with all sections
- [ ] Product listing page loads with filters
- [ ] Product detail page shows reviews and rating
- [ ] Cart add/update/remove works
- [ ] Coupon apply/remove works
- [ ] Checkout flow completes successfully
- [ ] Payment gateway (Midtrans) processes transactions
- [ ] Order confirmation emails sent
- [ ] Admin dashboard accessible with admin credentials
- [ ] 404 page shows for non-existent routes
- [ ] Sitemap.xml returns valid XML
- [ ] robots.txt accessible
- [ ] All security headers present in response
- [ ] HTTPS redirect working
- [ ] Performance score > 80 on PageSpeed Insights

---

## 11. Monitoring & Maintenance

- [ ] Set up application monitoring (Laravel Telescope for dev, Sentry for prod)
- [ ] Configure log rotation
- [ ] Set up SSL certificate auto-renewal (Let's Encrypt)
- [ ] Schedule automated backups (database + storage)
- [ ] Monitor disk space and server resources
- [ ] Set up uptime monitoring (UptimeRobot / Pingdom)

---

**Last Updated:** 2026-04-26  
**Version:** 1.0.0
