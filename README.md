# 🌊 Wisata Bahari Indonesia

Platform web modern untuk mengelola dan menjelajahi destinasi wisata bahari di Indonesia dengan fitur Rich Text Editor, dark mode, dan animasi yang smooth.

![Tech Stack](https://img.shields.io/badge/Nuxt-3-00DC82?logo=nuxt.js&logoColor=white)
![Laravel](https://img.shields.io/badge/Laravel-12-FF2D20?logo=laravel&logoColor=white)
![TypeScript](https://img.shields.io/badge/TypeScript-5-3178C6?logo=typescript&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind-3-38B2AC?logo=tailwind-css&logoColor=white)

---

## 📑 Table of Contents

- [Features](#-features)
- [Tech Stack](#-tech-stack)
- [Project Structure](#-project-structure)
- [Database Schema](#-database-schema)
- [Installation](#-installation)
- [Usage](#-usage)
- [Feature Flow](#-feature-flow)
- [API Documentation](#-api-documentation)
- [Contributing](#-contributing)

---

## ✨ Features

### Core Features

- 🏝️ **Destinasi Wisata Management** - CRUD lengkap untuk destinasi wisata bahari
- 📝 **Rich Text Editor** - TipTap editor dengan support gambar, link, formatting
- 🔍 **Search & Filter** - Pencarian real-time dan filter berdasarkan kategori
- 📱 **Fully Responsive** - Mobile-first design dengan hamburger menu
- 🌗 **Dark Mode** - Theme switching dengan SSR support
- 📸 **Image Upload** - Upload gambar dengan preview dan validasi
- ⭐ **Rating System** - Rating 1-5 untuk setiap destinasi
- 🎨 **Magazine-Style Layout** - Detail page dengan typography berkualitas tinggi

### Technical Features

- ✅ **Toast Notifications** - User feedback yang smooth dengan vue-toastification
- 🎭 **GSAP Animations** - Scroll-triggered animations dan page transitions
- 🔄 **Multi-Step Forms** - 4-step form untuk add/edit destinasi
- 🎯 **TypeScript** - Type safety di seluruh frontend
- 🚀 **API RESTful** - Backend API dengan Laravel 12
- 💾 **File Storage** - Laravel Storage dengan symlink support
- 🔐 **CSRF Protection** - API routes dengan proper security

---

## 🛠️ Tech Stack

### Frontend

- **Framework:** Nuxt 3 (Vue 3)
- **Language:** TypeScript
- **Styling:** Tailwind CSS 3
- **Animations:** GSAP + ScrollTrigger + SplitText
- **Rich Text Editor:** TipTap (Vue 3)
- **Icons:** Nuxt Icon (mdi icons)
- **Notifications:** vue-toastification
- **Font:** Poppins (headings), IBM Plex Sans (body)

### Backend

- **Framework:** Laravel 12
- **Language:** PHP 8.2+
- **Database:** MySQL
- **Storage:** Laravel Storage (local/public disk)
- **Validation:** Laravel Form Requests
- **API:** RESTful JSON API

### Development Tools

- **Package Manager:** npm (frontend), Composer (backend)
- **Version Control:** Git
- **Code Quality:** ESLint (frontend), PHP CS Fixer (backend)

---

## 📁 Project Structure

```
wisata-bahari/
├── frontend/                 # Nuxt 3 Application
│   ├── assets/              # Static assets (CSS, images)
│   ├── components/          # Vue components
│   │   ├── home/           # Homepage components
│   │   └── RichTextEditor.vue
│   ├── composables/        # Composable functions
│   │   ├── useWisata.ts   # Wisata API calls
│   │   ├── useTheme.ts    # Dark mode logic
│   │   └── useToast.ts    # Toast notifications
│   ├── layouts/            # Layout components
│   │   └── default.vue    # Default layout with navbar & footer
│   ├── pages/              # Route pages
│   │   ├── index.vue      # Homepage
│   │   ├── destinasi.vue  # All destinations
│   │   ├── add.vue        # Add destination (4 steps)
│   │   ├── edit/[id].vue  # Edit destination (4 steps)
│   │   └── wisata/[id].vue # Destination detail
│   ├── plugins/            # Nuxt plugins
│   │   ├── gsap.client.ts # GSAP initialization
│   │   └── toast.client.ts # Toast initialization
│   ├── types/              # TypeScript types
│   │   └── wisata.ts      # Wisata interfaces
│   ├── app.vue             # Root component
│   ├── nuxt.config.ts      # Nuxt configuration
│   ├── tailwind.config.ts  # Tailwind configuration
│   └── package.json        # Dependencies
│
├── backend/                 # Laravel 12 Application
│   ├── app/
│   │   ├── Http/
│   │   │   └── Controllers/
│   │   │       └── Api/
│   │   │           └── WisataController.php # Main API controller
│   │   └── Models/
│   │       └── Wisata.php  # Wisata model
│   ├── bootstrap/
│   │   └── app.php         # CSRF config
│   ├── config/             # Configuration files
│   ├── database/
│   │   ├── migrations/
│   │   │   ├── 2025_11_08_000001_create_wisatas_table.php
│   │   │   └── 2025_11_08_200000_add_content_column_to_wisatas_table.php
│   │   └── seeders/
│   │       └── WisataSeeder.php # Sample data with rich content
│   ├── routes/
│   │   └── api.php         # API routes
│   ├── storage/
│   │   └── app/
│   │       └── public/     # Uploaded images
│   ├── .env.example        # Environment template
│   ├── composer.json       # PHP dependencies
│   └── setup.sh            # Setup script
│
└── README.md               # This file
```

---

## 🗄️ Database Schema

### Table: `wisatas`

| Column        | Type            | Attributes                  | Description                                 |
| ------------- | --------------- | --------------------------- | ------------------------------------------- |
| `id_wisata`   | BIGINT UNSIGNED | PRIMARY KEY, AUTO_INCREMENT | Unique identifier                           |
| `nama_wisata` | VARCHAR(100)    | NOT NULL                    | Nama destinasi                              |
| `lokasi`      | VARCHAR(100)    | NOT NULL                    | Lokasi geografis                            |
| `kategori`    | VARCHAR(50)     | NOT NULL                    | Kategori (Diving, Pantai, dll)              |
| `deskripsi`   | TEXT            | NOT NULL                    | Deskripsi singkat untuk card (max 200 char) |
| `content`     | LONGTEXT        | NULLABLE                    | Rich HTML content untuk artikel             |
| `rating`      | DECIMAL(2,1)    | NOT NULL                    | Rating 0.0 - 5.0                            |
| `gambar_url`  | VARCHAR(255)    | NOT NULL                    | URL gambar (full URL dengan APP_URL)        |
| `created_at`  | TIMESTAMP       | NULLABLE                    | Waktu dibuat                                |
| `updated_at`  | TIMESTAMP       | NULLABLE                    | Waktu terakhir diupdate                     |

### Kategori yang Tersedia

- Diving
- Pantai
- Pulau
- Snorkeling
- Taman Laut
- Restoran Seafood
- Cafe
- Wisata Alam
- Wisata Sejarah Maritim
- Surfing
- Island Hopping

---

## 🚀 Installation

### Prerequisites

- **Node.js** 18+ dan npm
- **PHP** 8.2+
- **Composer** 2+
- **MySQL** 8+
- **Git**

### Step 1: Clone Repository

```bash
git clone https://github.com/yourusername/wisata-bahari.git
cd wisata-bahari
```

### Step 2: Backend Setup

```bash
# Navigate to backend directory
cd backend

# Install PHP dependencies
composer install

# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate

# Configure database in .env
# Edit .env and set:
# DB_DATABASE=wisata_bahari
# DB_USERNAME=your_username
# DB_PASSWORD=your_password
# APP_URL=http://localhost:8000

# Create database
mysql -u root -p
CREATE DATABASE wisata_bahari;
exit;

# Run migrations
php artisan migrate

# Seed database with sample data
php artisan db:seed --class=WisataSeeder

# Create storage symlink
php artisan storage:link

# Start Laravel server
php artisan serve
# Server akan running di http://localhost:8000
```

**Atau gunakan setup script:**

```bash
cd backend
chmod +x setup.sh
./setup.sh
```

### Step 3: Frontend Setup

```bash
# Navigate to frontend directory (dari root project)
cd frontend

# Install dependencies
npm install

# Copy environment file (jika ada)
cp .env.example .env

# Set API base URL di .env (optional, default sudah http://localhost:8000)
# NUXT_PUBLIC_API_BASE=http://localhost:8000

# Start development server
npm run dev
# Server akan running di http://localhost:3000
```

### Step 4: Access Application

Buka browser dan akses:

- **Frontend:** http://localhost:3000
- **Backend API:** http://localhost:8000/api
- **Backend Storage:** http://localhost:8000/storage

---

## 💻 Usage

### Development

**Backend (Terminal 1):**

```bash
cd backend
php artisan serve
```

**Frontend (Terminal 2):**

```bash
cd frontend
npm run dev
```

### Production Build

**Frontend:**

```bash
cd frontend
npm run build
npm run preview  # Test production build locally
```

**Backend:**

```bash
cd backend
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### Common Commands

**Database:**

```bash
# Fresh migration with seeding
php artisan migrate:fresh --seed

# Rollback migration
php artisan migrate:rollback

# Create new migration
php artisan make:migration create_table_name
```

**Clear Cache:**

```bash
# Backend
php artisan cache:clear
php artisan config:clear
php artisan route:clear

# Frontend
rm -rf .nuxt
npm run dev
```

---

## 🔄 Feature Flow

### 1. Homepage Flow

```
User lands on homepage
  ↓
View hero section with search bar
  ↓
Browse categories (Diving, Pantai, Pulau, dll)
  ↓
View top 6 featured destinations (Bento Grid)
  ↓
Click category → Filter destinations
  ↓
Type in search → Real-time search results
  ↓
Click destination card → Navigate to detail page
```

### 2. Add Destination Flow (4 Steps)

```
User clicks "Tambah Destinasi"
  ↓
STEP 1: Nama & Lokasi
  ↓ (Validation: required)
STEP 2: Kategori & Deskripsi Singkat
  ↓ (Validation: required, max 200 chars)
STEP 3: Rich Text Editor (Content)
  ↓ (Optional: Add headings, lists, images, links)
STEP 4: Upload Gambar & Rating
  ↓ (Validation: image max 2MB, rating 0-5)
Submit
  ↓
Toast: "Destinasi berhasil ditambahkan!"
  ↓
Redirect to homepage
```

### 3. Edit Destination Flow (4 Steps)

```
User clicks "Edit Destinasi" on detail page
  ↓
Load existing data into form
  ↓
STEP 1: Edit Nama & Lokasi
  ↓
STEP 2: Edit Kategori & Deskripsi
  ↓
STEP 3: Edit Rich Content (TipTap loads existing HTML)
  ↓
STEP 4: Replace Image (Optional) & Edit Rating
  ↓
Submit
  ↓
Toast: "Destinasi berhasil diperbarui!"
  ↓
Redirect to detail page
```

### 4. View Detail Flow

```
User clicks destination card
  ↓
Load detail page with:
  - Full-screen hero image with title overlay
  - Short description (deskripsi)
  - Magazine-style article content (content field)
    → Custom bullets
    → Drop cap first letter
    → Styled headings & links
  - Rating, Category, Location grid
  - Edit & Delete buttons
  ↓
GSAP scroll animations trigger on scroll
  ↓
User can edit or delete destination
```

### 5. Delete Destination Flow

```
User clicks "Hapus Destinasi"
  ↓
Confirm dialog: "Apakah Anda yakin?"
  ↓
If confirmed:
  - DELETE API call
  - Toast: "Destinasi berhasil dihapus"
  - Redirect to homepage
```

### 6. Search Flow

```
User types in search bar
  ↓
Real-time API call: GET /api/wisata/search?q=query
  ↓
Search across:
  - nama_wisata
  - lokasi
  - deskripsi
  - kategori
  ↓
Display filtered results instantly
```

### 7. Dark Mode Flow

```
User clicks theme toggle button
  ↓
Toggle between light/dark mode
  ↓
Save preference to localStorage
  ↓
Apply 'dark' class to <html>
  ↓
All components react to dark mode classes
```

---

## 📡 API Documentation

### Base URL

```
http://localhost:8000/api
```

### Endpoints

#### 1. Get All Destinations

```http
GET /api/wisata
```

**Response:**

```json
{
  "success": true,
  "message": "Data wisata berhasil diambil",
  "data": [
    {
      "id_wisata": 1,
      "nama_wisata": "Raja Ampat Marine Paradise",
      "lokasi": "Papua Barat Daya",
      "kategori": "Diving",
      "deskripsi": "Surga bawah laut dengan 75% spesies karang dunia...",
      "content": "<h2>Keajaiban Bawah Laut Raja Ampat</h2><p>...</p>",
      "rating": 4.9,
      "gambar_url": "http://localhost:8000/storage/wisata-images/xyz.jpg",
      "created_at": "2025-11-08T10:00:00.000000Z",
      "updated_at": "2025-11-08T10:00:00.000000Z"
    }
  ]
}
```

#### 2. Get Single Destination

```http
GET /api/wisata/{id}
```

**Response:**

```json
{
  "success": true,
  "message": "Detail wisata berhasil diambil",
  "data": { ... }
}
```

#### 3. Search Destinations

```http
GET /api/wisata/search?q={query}
```

**Query Parameters:**

- `q` (required): Search query string

**Response:**

```json
{
  "success": true,
  "message": "Pencarian berhasil",
  "data": [ ... ],
  "total": 5
}
```

#### 4. Create Destination

```http
POST /api/wisata
Content-Type: multipart/form-data
```

**Body (FormData):**

```
nama_wisata: "Raja Ampat"
lokasi: "Papua Barat Daya"
kategori: "Diving"
deskripsi: "Surga bawah laut..."
content: "<h2>Artikel...</h2>"
rating: 4.9
gambar: [File]
```

**Response:**

```json
{
  "success": true,
  "message": "Wisata berhasil ditambahkan",
  "data": { ... }
}
```

#### 5. Update Destination

```http
POST /api/wisata/{id}
Content-Type: multipart/form-data
```

**Body:** Same as Create (all fields optional except method)

```
_method: "PUT"
nama_wisata: "Raja Ampat Updated"
...
```

**Response:**

```json
{
  "success": true,
  "message": "Wisata berhasil diperbarui",
  "data": { ... }
}
```

#### 6. Delete Destination

```http
DELETE /api/wisata/{id}
```

**Response:**

```json
{
  "success": true,
  "message": "Wisata berhasil dihapus"
}
```

### Error Responses

**Validation Error (422):**

```json
{
  "success": false,
  "message": "Validasi gagal",
  "errors": {
    "nama_wisata": ["Nama wisata tidak boleh kosong"]
  }
}
```

**Not Found (404):**

```json
{
  "success": false,
  "message": "Wisata tidak ditemukan"
}
```

---

## 🎨 Design System

### Colors

- **Primary:** Yellow (#FFD60A)
- **Secondary:** Yellow (#FFC107)
- **Background:** White / Gray-900 (dark mode)
- **Text:** Gray-900 / White (dark mode)

### Typography

- **Headings:** Poppins (Bold, Semibold)
- **Body:** IBM Plex Sans (Regular, Medium)

### Breakpoints (Tailwind)

- `sm`: 640px
- `md`: 768px
- `lg`: 1024px
- `xl`: 1280px
- `2xl`: 1536px

### Animations

- **Page Transitions:** 300ms fade
- **Scroll Animations:** GSAP with ScrollTrigger
- **Word Reveal:** SplitText with stagger
- **Hover Effects:** 200-300ms transitions

---

## 🧪 Testing

### Manual Testing Checklist

**Homepage:**

- [ ] Search bar berfungsi
- [ ] Category filter berfungsi
- [ ] Cards clickable dan navigasi ke detail

**Add Destination:**

- [ ] 4 steps navigation works
- [ ] Form validation works
- [ ] Image upload works (max 2MB)
- [ ] Rich text editor functional
- [ ] Submit creates new destination
- [ ] Toast notification appears

**Edit Destination:**

- [ ] Form loads existing data
- [ ] All 4 steps editable
- [ ] Image replacement optional
- [ ] Submit updates destination

**Detail Page:**

- [ ] Hero image displays
- [ ] Rich content renders with styles
- [ ] Edit/Delete buttons work
- [ ] Scroll animations trigger

**Responsive:**

- [ ] Mobile hamburger menu works
- [ ] All pages responsive on mobile
- [ ] Forms usable on mobile

**Dark Mode:**

- [ ] Toggle works
- [ ] Preference persists
- [ ] All pages styled correctly

---

## 🤝 Contributing

Contributions are welcome! Please follow these steps:

1. Fork the repository
2. Create your feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

### Coding Standards

- **Frontend:** Follow Vue 3 Composition API best practices
- **Backend:** Follow PSR-12 coding standards
- **Commits:** Use conventional commits (feat, fix, docs, etc.)

---

## 📝 License

This project is open source and available under the [MIT License](LICENSE).

---

## 👨‍💻 Authors

- **Your Name** - Initial work - [YourGitHub](https://github.com/yourusername)

---

## 📞 Support

For support, email support@wisatabahari.id or create an issue in this repository.

---

**Built with ❤️ for Indonesian marine tourism**
