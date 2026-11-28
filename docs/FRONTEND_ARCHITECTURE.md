# Frontend Components & Mock Data Documentation — Learnix

Dokumen ini mendokumentasikan seluruh komponen Blade UI-first dan struktur data demo (`app/Support/Demo*Data.php`) sebagai acuan integrasi backend.

---

## 1. Design Tokens & Asset Pipeline

- **CSS Tokens:** `resources/css/app.css` (`@theme`)
  - Navy: `--color-navy-950` (`#071B33`), `--color-navy-900` (`#0B2545`), `--color-navy-800` (`#12365B`), `--color-navy-700` (`#1B4976`)
  - Teal/Cyan: `--color-teal-600` (`#0F9D98`), `--color-teal-700` (`#0B7F7B`), `--color-teal-400` (`#45D6C7`), `--color-cyan-300` (`#67E8E0`)
  - Neutral & Semantic: `--color-ink` (`#14243A`), `--color-slate-600` (`#52647A`), `--color-surface` (`#FFFFFF`), `--color-warm` (`#F7F7F4`), `--color-warm-alt` (`#EFEFE9`), `--color-border` (`#E4E8ED`), `--color-success`, `--color-warning`, `--color-error`
  - Font: `Plus Jakarta Sans` via `laravel-vite-plugin/fonts` (`vite.config.js`).
- **JS:** `resources/js/app.js` membundel `alpinejs` secara lokal via Vite.

---

## 2. Blade Layouts (`resources/views/components/layouts/`)

| Component | Props | Kegunaan |
|---|---|---|
| `<x-layouts.public>` | `title`, `description`, `headerDark` (bool) | Layout halaman publik, katalog, detail, kuis, blog, dan error pages. |
| `<x-layouts.auth>` | `title`, `asideTitle`, `asideSubtitle` | Layout terfokus untuk Login, Register, Lupa/Reset Password, dan Verifikasi Email. |
| `<x-layouts.dashboard>` | `title`, `roleLabel`, `heading`, `navItems` (array) | Kerangka dasar sidebar responsif + header untuk seluruh dashboard. |
| `<x-layouts.buyer>` | `title`, `heading` | Wrapper `layouts.dashboard` dengan menu navigasi Pembeli. |
| `<x-layouts.mentor>` | `title`, `heading` | Wrapper `layouts.dashboard` dengan menu navigasi Mentor. |
| `<x-layouts.admin>` | `title`, `heading` | Wrapper `layouts.dashboard` dengan menu navigasi Admin. |

---

## 3. UI Primitives (`resources/views/components/ui/`)

| Component | Props | Keterangan |
|---|---|---|
| `<x-ui.icon>` | `name`, `class` | Ikon SVG konsisten bergaya Lucide (`search`, `menu`, `x`, `chevron-*`, `arrow-right`, `book-open`, `clock`, `layers`, `star`, `check`, `users`, `file-text`, `download`, `help-circle`, `shield-check`, `layout-dashboard`, `user`, `play-circle`, `folder-archive`, `award`, `wallet`, `info`, `eye`, `eye-off`, `mail`, `lock`, `shopping-cart`, `trash`). |
| `<x-ui.button>` | `variant` (`primary`, `secondary`, `outline`, `outline-light`, `ghost`, `ghost-light`), `size` (`sm`, `md`, `lg`), `href`, `type` | Render `<a>` jika `href` diisi, atau `<button>` jika tidak. |
| `<x-ui.badge>` | `tone` (`neutral`, `teal`, `navy`, `navy-soft`, `success`, `warning`, `error`) | Label status/kategori ringkas. |
| `<x-ui.alert>` | `tone` (`info`, `success`, `warning`, `error`), `title` | Kotak notifikasi aksesibel (`role="status"`). |
| `<x-ui.empty-state>` | `icon`, `title`, `description` | Tampilan saat pencarian/filter kosong, mendukung slot tombol aksi. |

---

## 4. Public & Marketplace Components (`resources/views/components/`)

| Component | Props | Keterangan |
|---|---|---|
| `<x-public.header>` | `dark` (bool) | Navbar sticky dengan logo, menu utama, dropdown `Lainnya`, ikon keranjang, Masuk/Daftar, dan drawer mobile. |
| `<x-public.footer>` | — | Footer 5 kolom dengan tautan terstruktur dan keterangan UI-first. |
| `<x-section-heading>` | `title`, `subtitle`, `align` (`left`/`center`), slot `action` | Heading seksi konsisten untuk halaman publik. |
| `<x-search-field>` | `action`, `name`, `value`, `placeholder`, `label`, `buttonLabel`, `dark` | Form pencarian GET dengan label `sr-only`. |
| `<x-pagination>` | `currentPage`, `totalPages`, `baseUrl` | Kontrol navigasi halaman katalog dan tabel. |
| `<x-category-card>` | `category` (array) | Kartu kategori dengan rasio gambar `16:10` dan jumlah kelas demo. |
| `<x-course-card>` | `course` (array) | Kartu kelas (gambar, kategori, rating, judul, mentor, level/materi/durasi, harga & diskon). |
| `<x-product-card>` | `product` (array) | Kartu produk digital (tipe/bundle, format, kreator, harga & diskon). |
| `<x-mentor-card>` | `mentor` (array) | Kartu mentor (inisial, nama, keahlian, biografi, jumlah kelas). |

---

## 5. Mock Data Structures (`app/Support/`)

Saat integrasi backend (Phase 8+ `PROGRESS.md`), setiap method statis pada kelas di bawah ini dapat digantikan oleh Query/Eloquent Resource dengan key struktur berikut:

### 5.1 `App\Support\DemoMarketplaceData`
- `categories()`: `slug`, `name`, `description`, `course_count`, `image`, `image_alt`
- `courses()`: `slug`, `title`, `short_description`, `category`, `category_slug`, `mentor`, `mentor_slug`, `level`, `lessons_count`, `duration`, `rating`, `price`, `discount_price`, `image`, `image_alt`, `featured`, `is_demo`, `outcomes[]`, `requirements[]`, `audience[]`, `curriculum[]` (`title`, `lessons[]` -> `title`, `type`, `duration`, `preview`)
- `digitalProducts()`: `slug`, `title`, `type`, `type_slug`, `is_bundle`, `creator`, `creator_slug`, `price`, `discount_price`, `format`, `file_size`, `image`, `image_alt`, `description`, `contents[]`
- `mentors()`: `slug`, `name`, `initials`, `expertise`, `bio`, `courses_count`, `about`
- `freeQuizzes()`: `slug`, `title`, `category`, `difficulty`, `questions_count`, `duration`, `description`, `questions[]` (`question`, `options[]`, `correct`, `explanation`)
- `blogArticles()`: `slug`, `title`, `category`, `reading_time`, `author`, `published_label`, `excerpt`, `image`, `image_alt`, `body[]`
- `learnerStories()`: `quote`, `name`, `role`, `course`
- `faqs()`: `question`, `answer`

### 5.2 `App\Support\DemoBuyerData`
- `profile()`: `name`, `email`, `initials`, `role_label`
- `enrolledCourses()`: `slug`, `title`, `mentor`, `progress`, `completed_lessons`, `total_lessons`, `last_lesson`, `access_status`, `image`, `sections[]` (`title`, `lessons[]` -> `id`, `title`, `type`, `duration`, `completed`, `summary`)
- `purchasedProducts()`: `slug`, `title`, `type`, `creator`, `format`, `file_size`, `purchased_at`, `status`
- `quizHistory()`: `quiz_title`, `category`, `date`, `score`, `correct`, `total`, `passed`
- `transactions()`: `order_number`, `item`, `type`, `date`, `amount`, `status`, `tone`, `method`

### 5.3 `App\Support\DemoMentorData`
- `profile()`: `name`, `email`, `expertise`, `bio`, `website`
- `balances()`: `gross_sales`, `platform_commission`, `net_earnings`, `pending_balance`, `available_balance`, `paid_balance`, `default_commission_rate`
- `courses()`: `slug`, `title`, `category`, `level`, `price`, `lessons_count`, `learners_count`, `status`, `tone`, `updated_at`
- `products()`: `slug`, `title`, `type`, `format`, `price`, `sales_count`, `status`, `tone`
- `learners()`: `name`, `course`, `enrolled_at`, `progress`
- `ledger()`: `date`, `order_number`, `item`, `gross`, `commission_rate`, `commission_amount`, `net`, `balance_state`, `tone`
- `payouts()`: `reference`, `date`, `destination`, `amount`, `status`, `tone`

### 5.4 `App\Support\DemoAdminData`
- `metrics()`: `total_users`, `total_mentors`, `pending_moderation`, `pending_payouts`, `gross_sales_demo`, `platform_revenue_demo`
- `users()`: `name`, `email`, `role`, `status`, `tone`, `joined_at`
- `moderationQueue()`: `type`, `title`, `mentor`, `price`, `submitted_at`, `status`, `tone`
- `orders()`: `order_number`, `buyer`, `item`, `amount`, `status`, `tone`, `date`
- `commissionOverrides()`: `target`, `scope`, `mentor`, `rate`
- `payoutRequests()`: `reference`, `mentor`, `destination`, `amount`, `requested_at`, `status`, `tone`
- `auditLogs()`: `time`, `actor`, `action`, `entity`, `detail`
