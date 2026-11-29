# Green Speed Mobility Smart Homes

A Laravel smart home and building automation website for the Kenyan market. It includes public Blade pages, MySQL-backed content models, quote/contact forms, image uploads, search, seed data and a protected admin dashboard.

## Stack

- Laravel 12 on PHP 8.2+
- MySQL
- Blade templates
- Vite + Tailwind CSS entry with custom premium CSS
- Custom Laravel authentication for admin users

## Setup

1. Create a MySQL database named `greenspeed`.
2. Copy `.env.example` to `.env` and update the database values if needed.
3. Install dependencies:

```bash
composer install
npm install
```

4. Prepare the app:

```bash
php artisan key:generate
php artisan storage:link
php artisan migrate --seed
npm run build
```

5. Start the local server:

```bash
php artisan serve
```

Admin URL: `/admin/login`

Seeded admin login:

- Email: `admin@greenspeedhomes.co.ke`
- Password: `password`

## Main Features

- Public pages: Home, Smart Homes, Building Automation, Products, Solutions, Projects, Blog, About, Contact and Get Quote.
- Admin CRUD: services, products, solutions, projects, blog posts and testimonials.
- Admin inbox: quote requests and contact messages.
- Settings: company name, contact details, WhatsApp, social links, logo, Google Maps embed and homepage text.
- SEO fields and slug URLs for major content types.
- Image uploads for services, products, projects, blog posts, testimonials and settings logo.
- Search for products and blog posts.
# jaybritt-t
