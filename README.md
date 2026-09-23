# ⚡ Monster CRUD — Neo-Brutalism Edition

A modern, high-performance CRUD web application built with **Laravel 11** and **Vue.js**, styled in an aesthetic **Blue & White Neo-Brutalism** design.

---

## 🎨 Features

- **Framework**: Laravel 11 (Modern streamlined architecture)
- **Frontend**: Vue.js with custom Neo-Brutalism Design System
- **Theme**: Blue & White Neo-Brutalism
  - High-contrast 3px solid ink borders
  - Hard offset drop shadows (4px, 6px, 10px)
  - Tactile button and card micro-interactions
  - Geometric dot-grid canvas
  - Google Fonts typography (*Space Grotesk* & *Plus Jakarta Sans*)
- **Dashboard Metrics**: Real-time counter cards for Total, Blue, Red, and Green items
- **Interactive Toolbar**:
  - Live character name search
  - Quick filter pills by variant
  - Flexible sorting (Newest, Oldest, A-Z)
- **Interactive Modals**:
  - Custom monster creator with randomized name generator (🎲)
  - Visual color selector preview
- **Notification Toasts**: Real-time pop-up feedback on every CRUD action
- **Optimized Database**: SQLite / MySQL ready with migration & seeding support

---

## 🚀 Installation & Setup

### 1. Install Dependencies

```bash
composer install
npm install
```

### 2. Configure Environment

Copy `.env.example` to `.env` (if not already done):

```bash
cp .env.example .env
```

Generate application key:

```bash
php artisan key:generate
```

### 3. Database Migration & Seeding

```bash
php artisan migrate --seed
```

### 4. Build Frontend Assets

```bash
npm run prod
```

Or for continuous development watching:

```bash
npm run watch
```

### 5. Start Local Server

```bash
php artisan serve
```

Open your browser at `http://127.0.0.1:8000`.

---

## 🛠️ Tech Stack

- **Backend**: Laravel 11.x, PHP 8.2+
- **Frontend**: Vue.js, Axios, Sass, Webpack (Laravel Mix)
- **Design System**: Neo-Brutalism Blue & White
- **Database**: SQLite (default) / MySQL
