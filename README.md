<p align="center">
  <img src="public/screenshots/home.png" alt="Brilliant — Premium Fashion Brand Website" width="100%" />
</p>

<h1 align="center">BRILLIANT.</h1>
<h3 align="center">Premium Fashion Brand Website</h3>

<p align="center">
  A modern, editorial luxury fashion brand website built as a portfolio project.
  <br />
  Designed with a minimal, high-end aesthetic inspired by <strong>COS</strong>, <strong>Massimo Dutti</strong>, and <strong>ARKET</strong>.
</p>

<p align="center">
  <a href="https://laravel.com"><img src="https://img.shields.io/badge/Laravel-12-FF2D20?style=flat-square&logo=laravel&logoColor=white" alt="Laravel 12"></a>
  <a href="https://tailwindcss.com"><img src="https://img.shields.io/badge/Tailwind_CSS-v4-06B6D4?style=flat-square&logo=tailwind-css&logoColor=white" alt="Tailwind CSS v4"></a>
  <a href="https://alpinejs.dev"><img src="https://img.shields.io/badge/Alpine.js-3.x-77C1D2?style=flat-square&logo=alpine.js&logoColor=white" alt="Alpine.js"></a>
  <a href="https://vitejs.dev"><img src="https://img.shields.io/badge/Vite-7-646CFF?style=flat-square&logo=vite&logoColor=white" alt="Vite"></a>
  <img src="https://img.shields.io/badge/PHP-8.2+-777BB4?style=flat-square&logo=php&logoColor=white" alt="PHP 8.2+">
</p>

---

## Overview

**Brilliant** is a fully static, portfolio-grade luxury fashion brand website built on **Laravel 12** with **Blade components**, **Tailwind CSS v4**, **Alpine.js**, and **Vite**. It was designed and developed as a fictional GoodBrief client project to demonstrate advanced frontend craftsmanship, editorial design systems, and modern Laravel structuring — without any backend CRUD, authentication, or database dependencies.

The aesthetic is intentionally minimal, premium, and editorial — drawing inspiration from international fashion houses like COS, Massimo Dutti, Suitsupply, and ARKET.

---

## Features

- 🏠 **Home Page** — Hero section, featured product grid, brand philosophy, feature cards, and CTA banner
- 🧥 **Collection Page** — 12 premium products with real-time Alpine.js search, category filters, and multi-mode sorting (Newest / Price / Alphabetical)
- 🔍 **Product Detail Page** — Dynamic slug routing, interactive image gallery, size selector, information accordions (Fabric & Care)
- 📸 **Lookbook Page** — Magazine-style editorial layout with alternating chapters and philosophical quote blocks
- 📬 **Contact Page** — Studio address, business hours, static inquiry form, FAQ accordion, and schematic location pin
- 📄 **Terms of Service** — Sticky table of contents with clean, readable legal layout
- 📱 **Fully Responsive** — Mobile-first layouts, sliding drawer navigation, responsive grids
- ✨ **Micro-animations** — Scroll-reveal fades, button hover transitions, image zooms, accordion toggles
- 🔎 **SEO Ready** — Per-page titles, meta descriptions, OpenGraph tags, Twitter cards, canonical URLs

---

## Tech Stack

| Layer | Technology |
|---|---|
| Framework | Laravel 12 |
| Template Engine | Blade Components |
| CSS Framework | Tailwind CSS v4 |
| JavaScript | Alpine.js 3.x |
| Build Tool | Vite 7 |
| Language | PHP 8.2+ |
| Fonts | Plus Jakarta Sans (Google Fonts) |

---

## Folder Structure

```
goodbrief-brilliant/
├── public/
│   ├── images/                    # Product & lookbook photography
│   └── screenshots/               # Portfolio screenshots
├── resources/
│   ├── css/
│   │   └── app.css                # Tailwind v4 theme + brand tokens
│   ├── js/
│   │   └── app.js                 # Alpine.js bootstrap
│   └── views/
│       ├── welcome.blade.php      # Home page
│       ├── collection.blade.php   # Collection listing
│       ├── detail.blade.php       # Product detail
│       ├── lookbook.blade.php     # Lookbook editorial
│       ├── contact.blade.php      # Contact page
│       ├── terms.blade.php        # Terms of service
│       └── components/
│           ├── layouts/
│           │   └── app.blade.php  # Base HTML layout
│           ├── navbar.blade.php
│           ├── hero.blade.php
│           ├── featured-collection.blade.php
│           ├── product-card.blade.php
│           ├── about.blade.php
│           ├── why-choose.blade.php
│           ├── cta.blade.php
│           └── footer.blade.php
└── routes/
    └── web.php                    # All routes + static product data
```

---

## Installation

### Requirements

- PHP **8.2** or higher
- Composer **2.x**
- Node.js **18+** and npm
- Laravel CLI (optional)

### Run Locally

```bash
# 1. Clone the repository
git clone https://github.com/your-username/goodbrief-brilliant.git
cd goodbrief-brilliant

# 2. Install PHP dependencies
composer install

# 3. Set up environment
cp .env.example .env
php artisan key:generate

# 4. Install Node dependencies
npm install

# 5. Build frontend assets
npm run build

# 6. Start the development server
php artisan serve
```

Visit `http://127.0.0.1:8000` in your browser.

> **Note:** This project has no database. No migrations need to be run.

---

## Development Mode

To run Vite's hot module replacement alongside the Laravel server:

```bash
# Terminal 1
php artisan serve

# Terminal 2
npm run dev
```

---

## Screenshots

| Home | Collection |
|---|---|
| ![Home](public/screenshots/home.png) | ![Collection](public/screenshots/collection.png) |

| Product Detail | Lookbook |
|---|---|
| ![Detail](public/screenshots/detail.png) | ![Lookbook](public/screenshots/lookbook.png) |

| Contact | Terms of Service |
|---|---|
| ![Contact](public/screenshots/contact.png) | ![Terms](public/screenshots/terms.png) |

| Mobile |
|---|
| ![Mobile Home](public/screenshots/mobile-home.png) |

---

## Design Decisions

- **Plus Jakarta Sans** — Chosen for its clean geometry and premium business-software aesthetic, ideal for editorial fashion typography.
- **Tailwind CSS v4 `@theme`** — Brand color tokens are defined as CSS custom properties (`--color-brand-primary`, `--color-brand-accent`, etc.) for a single source of truth.
- **Alpine.js** — Chosen over React/Vue for its ultra-lightweight footprint; perfect for micro-interactions without a build overhead.
- **Static Data Model** — Product catalog is defined as a PHP array in `routes/web.php`. No ORM or database needed for a portfolio project.
- **Scroll-based Navbar Transition** — The header transitions from fully transparent to a `backdrop-blur` glass effect on scroll, maintaining visual hierarchy.

---

## Future Improvements

- [ ] Wishlist sidebar using `localStorage` persistence
- [ ] Shopping bag simulation with Alpine store
- [ ] Showroom appointment booking (static calendar UI)
- [ ] Search autocomplete dropdown on `/collection`
- [ ] Newsletter subscription modal with validation
- [ ] Dark mode toggle
- [ ] Additional lookbook chapters

---

## License

This project is licensed under the **MIT License**. It is a fictional portfolio project and is not affiliated with any real fashion brand.

---

## Author

Developed with precision and intention by **[Your Name]**.

> *"True sustainability is found in endurance. We create garments that resist the passage of trends and time."*
> — Brilliant Design Manifesto

---

<p align="center">Made with ☕ and a lot of attention to kerning.</p>
