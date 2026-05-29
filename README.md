# Blogsys — Portfolio & Blog Platform

A personal portfolio and blog platform built with **Laravel 12**, **Filament 4**, and **Livewire**. Features a clean public-facing blog with threaded comments, an about/portfolio page, and a full-featured admin panel for content management.

---

## ✨ Features

### Public Frontend
- **Blog listing** — Paginated post index with search, tag filtering, and reading-time estimates
- **Blog post detail** — Full post view with tag display, published date, and reading time
- **Threaded comments** — Guest comment submission with nested reply support and moderation
- **About page** — Dynamic portfolio/about section driven from the admin panel
- **Responsive design** — Built with Tailwind CSS v4

### Admin Panel (Filament 4)
- **Posts management** — Create, edit, and publish blog posts with rich text editor, image upload, slug generation, excerpt, and tag assignment
- **Comments moderation** — Approve, reject, or delete comments with status tracking
- **Tags management** — Manage post tags with many-to-many relationships
- **About / Portfolio** — Manage portfolio profile cards with social links, ordering, and active/inactive toggle
- **General Settings** — Site-wide settings including logo, favicon, and other metadata
- **User profile** — Edit profile with avatar support via `filament-edit-profile`
- **Shadcn UI theme** — Premium Filament UI using `openplain/filament-shadcn-theme`

---

## 🛠 Tech Stack

| Layer | Technology |
|---|---|
| Framework | Laravel 12 |
| Admin Panel | Filament 4 |
| Frontend Components | Livewire |
| Styling | Tailwind CSS v4 |
| Build Tool | Vite 7 |
| Database | SQLite (default) |
| Queue | Database driver |
| Cache | Database driver |
| Session | Database driver |

---

## 📋 Requirements

- PHP **8.2+**
- Composer
- Node.js & npm

---

## 🚀 Getting Started

### 1. Clone the repository

```bash
git clone <repository-url>
cd portfolio_w_blogs
```

### 2. Install dependencies

```bash
composer install
npm install
```

### 3. Configure environment

```bash
cp .env.example .env
php artisan key:generate
```

Update `.env` with your preferred settings:

```env
APP_NAME=Blogsys
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=sqlite
```

### 4. Set up the database

```bash
touch database/database.sqlite
php artisan migrate
```

Optionally seed with sample data:

```bash
php artisan db:seed
```

### 5. Run the development server

```bash
composer run dev
```

This starts the Laravel server, queue listener, and Vite dev server concurrently.

> **Note:** The server binds to `0.0.0.0` so it is accessible from other devices on your local network. Default port is `8001`.

Access the app at **http://127.0.0.1:8001** (or your machine's local IP on port 8001).

The admin panel is available at **http://127.0.0.1:8001/admin**.

---

## 📦 One-Command Setup

```bash
composer run setup
```

This runs the full setup sequence: `composer install` → `.env` copy → key generation → migrations → `npm install` → `npm run build`.

---

## 🔨 Available Scripts

### Composer

| Command | Description |
|---|---|
| `composer run dev` | Start server, queue, and Vite concurrently |
| `composer run setup` | Full first-time project setup |
| `composer run test` | Clear config cache and run test suite |

### NPM

| Command | Description |
|---|---|
| `npm run dev` | Start Vite dev server |
| `npm run build` | Build production assets |

---

## 🗂 Project Structure

```
app/
├── Enums/
│   ├── BlogStatus.php       # Published / Draft / Archived statuses
│   └── CommentStatus.php    # Pending / Approved / Rejected statuses
├── Filament/
│   └── Resources/
│       ├── Abouts/          # About/portfolio admin resource
│       ├── Posts/           # Blog posts admin resource
│       └── Tags/            # Tags admin resource
├── Livewire/
│   ├── Blog/
│   │   ├── Index.php        # Blog listing component
│   │   └── Show.php         # Single post component
│   ├── About.php            # About page component
│   └── CommentActions.php   # Comment submission & replies
├── Models/
│   ├── About.php            # Portfolio profile model
│   ├── Comment.php          # Comment model (threaded)
│   ├── Post.php             # Blog post model
│   ├── Tag.php              # Tag model
│   └── User.php
database/
├── migrations/              # All schema migrations
└── seeders/                 # Database seeders
resources/
├── views/
│   └── livewire/            # Blade views for Livewire components
routes/
└── web.php                  # Public routes (blog, about)
```

---

## 🌐 Routes

| Method | URI | Name | Component |
|---|---|---|---|
| GET | `/` | `blog.index` | Blog listing |
| GET | `/blog/{slug}` | `blog.show` | Single post |
| GET | `/about` | `about` | About / Portfolio |
| — | `/admin/*` | — | Filament admin panel |

---

## 🗄 Data Models

### Post
Fields: `title`, `slug`, `excerpt`, `content`, `image`, `status`, `published_at`, `is_published`
Relations: belongs-to-many `Tag`, has-many `Comment`

### Comment
Fields: `comment`, `status`, `guest_name`, `guest_email`, `ip_address`, `user_agent`
Relations: belongs-to `Post`, belongs-to `parent Comment`, has-many `replies`

### Tag
Relations: belongs-to-many `Post`

### About
Fields: `name`, `profession`, `bio`, `image`, `email`, `phone`, `social_links`, `order`, `is_active`

---

## 🏗 Building for Production

```bash
npm run build
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

---

## 📄 License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
