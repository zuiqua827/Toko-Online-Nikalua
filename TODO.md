# TODO — Landing Page & Admin Product UI

## Step 1

- [x] Gather codebase context (controllers, routes, models, layouts, existing views)

## Step 2

- [ ] Add Vite / Tailwind CSS include to `resources/views/layouts/app.blade.php` so Tailwind utility classes work on the landing page.

## Step 3

- [ ] Refactor product section in `resources/views/home.blade.php` to use Tailwind CSS + dynamic `@foreach($products as $product)`.
    - Preserve all other sections (Hero, Marquee, About, Why Us, Testimonials, CTA).
    - Display: name, price, image with fallback.
    - Keep category filter, add-to-cart, stock badges, responsive grid.

## Step 4

- [ ] Replace `resources/views/admin/products/index.blade.php` with clean admin management UI.
    - Extend `layouts.admin`.
    - Show stats cards from controller.
    - Show filter bar (search, category, tags).
    - Product table/list with Add, Edit, Delete, Restore actions.
    - Use existing routes, `@csrf`, `@method`.

## Step 5

- [ ] Verify both pages render dynamic data correctly and admin actions route properly.
