
# PRD.md
# E-Learning & Digital Products Marketplace

Version: 1.0
Status: Draft
Stack: Laravel 13, Tailwind CSS, Blade, Alpine.js, MySQL
Architecture: Laravel Monolith
Frontend: Blade + Tailwind CSS
Backend: Laravel 13
Database: MySQL
Admin Panel: Custom Blade
Mentor Dashboard: Custom Blade
Buyer Dashboard: Custom Blade
UI Framework: Tailwind CSS
JavaScript: Alpine.js
Authentication: Laravel Auth + Google OAuth
Admin Panel Framework: None (Custom Blade)

---

# 1. PRODUCT OVERVIEW

## 1.1 Product Description

Platform ini merupakan website e-learning dan digital product marketplace yang memungkinkan mentor menjual kelas online secara individual serta menjual produk digital seperti ebook, template, worksheet, bundle file, dan produk digital lainnya.

Pembeli dapat membeli kelas atau produk secara individual, mengakses materi pembelajaran berupa video maupun tulisan, mengikuti kuis di dalam kelas, serta mengikuti kuis gratis yang tersedia di website.

Mentor memiliki kemampuan untuk membuat kelas, menyusun materi, membuat quiz, menentukan harga, mengelola produk digital, serta melihat pendapatan secara transparan.

Admin memiliki kendali terhadap seluruh platform, termasuk user, mentor, kelas, produk digital, transaksi, komisi, payout, quiz, dan konten website.

Platform menggunakan model transaksi per kelas atau per produk. Tidak ada subscription wajib untuk pembeli.

## 1.2 Product Vision

Membangun platform pembelajaran digital yang modern, mudah digunakan, scalable, dan memberikan kesempatan kepada mentor untuk menjual pengetahuan serta produk digital dengan sistem pendapatan yang transparan.

Platform harus memberikan pengalaman yang baik bagi:

- Pembeli yang ingin belajar.
- Mentor yang ingin menjual kelas dan produk.
- Admin yang mengelola marketplace.

## 1.3 Product Objectives

1. Menyediakan platform untuk menjual kelas online secara individual.
2. Menyediakan marketplace produk digital.
3. Menyediakan sistem pengelolaan kelas untuk mentor.
4. Menyediakan materi kelas berbentuk video, teks, dan resource.
5. Menyediakan quiz dalam kelas.
6. Menyediakan kuis gratis yang dapat diakses publik.
7. Menyediakan sistem komisi yang dikontrol admin.
8. Menyediakan dashboard pendapatan mentor yang transparan.
9. Menyediakan sistem pembelian, pembayaran, enrollment, dan akses produk.
10. Menyediakan custom dashboard Admin, Mentor, dan Pembeli.
11. Menyediakan Google OAuth.
12. Menyediakan sistem pengelolaan produk digital dan bundle file.

## 1.4 Product Model

Platform menggunakan model:

- Individual course purchase.
- Individual digital product purchase.
- Digital product bundle.
- Free public quiz.
- Paid course quiz.
- Mentor-based content marketplace.
- Admin-managed commission.
- Manual mentor payout management for initial release.

Tidak ada membership subscription wajib.

---

# 2. TECHNOLOGY STACK

## 2.1 Backend

- Laravel 13.
- PHP version supported by Laravel 13.
- Laravel Controllers.
- Laravel Services / Actions where appropriate.
- Laravel Form Requests.
- Laravel Policies.
- Laravel Middleware.
- Laravel Eloquent ORM.
- Laravel Queue.
- Laravel Storage.
- Laravel Notifications.
- Laravel Mail.

## 2.2 Frontend

- Laravel Blade.
- Tailwind CSS.
- Alpine.js.
- Blade Components.
- Responsive design.
- Server-rendered pages.

## 2.3 Database

- MySQL.

## 2.4 Authentication

- Laravel authentication.
- Google OAuth via Laravel Socialite.
- Email verification.
- Password reset.

## 2.5 Architecture

Use Laravel monolithic architecture.

All pages should be rendered using Blade.

Do not use:

- Filament.
- Vue.
- React.
- Inertia.
- SPA architecture.
- Separate frontend application.

Use reusable Blade components and Laravel conventions.

## 2.6 Development Principles

- Maintainable code.
- Reusable components.
- Separation of concerns.
- Server-side validation.
- Secure authorization.
- Minimal unnecessary dependencies.
- Responsive UI.
- Testable business logic.
- Documented architecture.

---

# 3. USER ROLES

Platform memiliki tiga role utama.

## 3.1 Admin

Admin bertanggung jawab mengelola seluruh platform.

Permissions:

- Manage users.
- Manage mentors.
- Manage buyers.
- Manage courses.
- Manage digital products.
- Manage categories.
- Manage quizzes.
- Manage orders.
- Manage payments.
- Manage refunds.
- Manage commissions.
- Manage payouts.
- Manage homepage.
- Manage CMS.
- Manage platform settings.
- Manage reports.
- Manage audit logs.
- Approve and reject courses.
- Approve and reject digital products.
- Approve and reject free quizzes.
- Manage mentor commission percentages.

## 3.2 Mentor

Mentor dapat:

- Mengelola profil.
- Membuat kelas.
- Mengedit kelas.
- Mengelola kurikulum.
- Mengelola lesson.
- Mengupload video.
- Membuat materi teks.
- Mengupload resource.
- Membuat quiz.
- Menentukan harga kelas.
- Mengelola produk digital.
- Mengelola bundle file.
- Melihat peserta.
- Melihat progress peserta.
- Melihat transaksi.
- Melihat komisi.
- Melihat pendapatan.
- Melihat saldo.
- Mengajukan payout.
- Mengelola kuis yang diajukan untuk publik jika fitur tersebut diaktifkan.

Mentor tidak dapat:

- Mengubah komisi platform.
- Mengakses kelas mentor lain.
- Mengakses data transaksi mentor lain.
- Mengubah payout milik mentor lain.
- Mengubah platform settings.
- Mengakses dashboard admin.
- Mempublikasikan kelas tanpa approval jika approval diwajibkan.

## 3.3 Pembeli

Pembeli dapat:

- Mengelola profil.
- Membeli kelas.
- Membeli produk digital.
- Membeli bundle file.
- Mengakses kelas yang dibeli.
- Menonton video.
- Membaca materi.
- Mengunduh resource.
- Mengikuti quiz dalam kelas.
- Mengikuti kuis gratis.
- Melihat progress belajar.
- Melihat hasil quiz.
- Melihat transaksi.
- Mengunduh produk digital yang dibeli.
- Memberikan review jika fitur review tersedia.

Pembeli tidak dapat:

- Mengakses kelas yang belum dibeli kecuali preview.
- Mengakses file private yang belum dibeli.
- Mengakses dashboard mentor.
- Mengakses dashboard admin.
- Mengubah nilai quiz secara langsung.

## 3.4 Role Flexibility

Seorang user dapat menjadi pembeli sekaligus mentor.

Role harus dikelola menggunakan sistem permission yang jelas.

Admin memiliki akses berdasarkan permission administrator.

Authorization harus diterapkan pada server-side, bukan hanya UI.

---

# 4. PUBLIC WEBSITE

## 4.1 Landing Page

Landing page merupakan halaman utama platform.

### Components

- Navbar.
- Hero section.
- Search.
- Featured categories.
- Featured courses.
- Popular courses.
- Latest courses.
- Featured mentors.
- Featured digital products.
- Free quiz section.
- Testimonials.
- FAQ.
- CTA section.
- Footer.

### Hero Section

Menampilkan:

- Headline.
- Supporting description.
- CTA untuk eksplorasi kelas.
- Search input.
- Hero visual.

### Featured Courses

Menampilkan kelas unggulan.

Course card:

- Thumbnail.
- Course title.
- Mentor name.
- Price.
- Discount price.
- Rating if enabled.
- Course category.
- Course level.
- CTA.

### Featured Digital Products

Menampilkan produk digital unggulan.

Product card:

- Thumbnail.
- Product title.
- Product type.
- Price.
- Discount.
- Bundle indicator.
- CTA.

### Featured Mentors

Menampilkan mentor pilihan.

- Profile image.
- Name.
- Expertise.
- Short biography.
- Number of courses if available.
- CTA.

### Free Quiz Section

Menampilkan kuis gratis yang dapat diakses publik.

- Quiz title.
- Description.
- Category.
- Difficulty.
- Number of questions.
- CTA.

### CMS Requirements

Admin dapat mengelola:

- Hero content.
- Hero banner.
- Featured courses.
- Featured products.
- Featured mentors.
- Featured quiz.
- Homepage sections.
- Section visibility.
- FAQ.
- Footer content.

---

# 5. PUBLIC NAVIGATION

Navbar harus menampilkan:

- Logo.
- Home.
- Kelas.
- Produk Digital.
- Kuis Gratis.
- Mentor.
- Search.
- Login.
- Register.

Authenticated buyer:

- Dashboard.
- My Learning.
- My Products.
- Profile.
- Logout.

Responsive navigation harus tersedia untuk mobile.

---

# 6. COURSE MARKETPLACE

## 6.1 Course Catalog

Route:

/kelas

Features:

- Course listing.
- Search.
- Category filter.
- Price filter.
- Level filter.
- Sorting.
- Pagination.
- Featured course.
- Latest course.
- Popular course.

Sorting:

- Latest.
- Popular.
- Price ascending.
- Price descending.
- Highest rating if available.

Course card:

- Thumbnail.
- Course title.
- Mentor.
- Category.
- Level.
- Price.
- Discount price.
- Rating if enabled.
- CTA.

## 6.2 Course Detail

Route:

/kelas/{slug}

Course detail page must contain:

- Course title.
- Thumbnail.
- Course description.
- Mentor profile.
- Course category.
- Course level.
- Course price.
- Discount price.
- Course duration.
- Learning outcomes.
- Requirements.
- Target audience.
- Curriculum.
- Section.
- Lesson.
- Preview lesson.
- Quiz information.
- Reviews if enabled.
- Purchase CTA.
- Related courses.

## 6.3 Course Pricing

Mentor dapat menentukan harga kelas.

Price fields:

- Regular price.
- Sale price (optional).
- Sale period (optional).
- Currency.

Admin dapat mengatur batas harga jika diperlukan.

Course pricing harus divalidasi server-side.

## 6.4 Course Status

Course status:

- Draft.
- Pending review.
- Approved.
- Published.
- Rejected.
- Archived.

Recommended workflow:

Draft -> Pending Review -> Approved -> Published

Jika ditolak:

Pending Review -> Rejected -> Draft / Resubmission

Admin dapat memberikan alasan rejection.

Course yang belum approved tidak dapat dipublikasikan jika platform menggunakan approval workflow.

---

# 7. COURSE BUILDER

Mentor dapat membuat kelas melalui dashboard.

## 7.1 Course Information

Fields:

- Course title.
- Slug.
- Short description.
- Full description.
- Thumbnail.
- Category.
- Tags.
- Level.
- Language.
- Estimated duration.
- Learning outcomes.
- Requirements.
- Target audience.
- Price.
- Sale price.
- Visibility.
- Preview settings.

## 7.2 Curriculum

Course memiliki struktur:

Course
  -> Sections
      -> Lessons

Mentor dapat:

- Membuat section.
- Mengedit section.
- Menghapus section.
- Mengurutkan section.

Mentor dapat:

- Membuat lesson.
- Mengedit lesson.
- Menghapus lesson.
- Mengurutkan lesson.
- Menandai lesson sebagai preview.

## 7.3 Lesson Types

### Video Lesson

- Video upload atau provider video yang disetujui.
- Video title.
- Video description.
- Video duration.
- Lesson ordering.
- Video access control.

### Text Lesson

- Lesson title.
- Rich text content.
- Images.
- Links.
- Resource attachment.
- Lesson ordering.

### Resource Lesson

- PDF.
- Documents.
- Files.
- Downloadable resources.

Lesson dapat menggabungkan video, text, dan resource.

## 7.4 Course Preview

Mentor dapat memilih lesson yang tersedia sebagai preview.

Preview lesson dapat diakses publik sesuai aturan platform.

Preview tidak boleh membuka lesson private lainnya.

---

# 8. LEARNING SYSTEM

## 8.1 Enrollment

Enrollment dibuat setelah pembelian kelas terkonfirmasi.

Enrollment berisi:

- Buyer.
- Course.
- Order reference.
- Enrollment date.
- Access status.
- Expiry date if enabled.
- Progress.

## 8.2 Learning Player

Learning player menampilkan:

- Course title.
- Course curriculum.
- Sections.
- Lessons.
- Video player.
- Text lesson.
- Resource.
- Quiz.
- Progress bar.
- Previous lesson.
- Next lesson.
- Completion status.

## 8.3 Course Progress

Progress dapat ditentukan berdasarkan:

- Lesson completion.
- Video completion threshold if configured.
- Quiz completion if required.

Progress harus tersimpan di database.

Buyer dapat melanjutkan dari lesson terakhir.

## 8.4 Course Access

Default policy:

Lifetime access setelah pembelian terkonfirmasi, kecuali course memiliki access expiry yang ditentukan.

Course access harus diverifikasi melalui enrollment.

---

# 9. QUIZ SYSTEM

Platform memiliki dua jenis quiz:

1. Quiz dalam kelas.
2. Kuis gratis.

## 9.1 Quiz dalam kelas

Quiz dapat ditambahkan pada:

- Course.
- Section.
- Lesson.

Quiz dapat menjadi bagian dari learning completion.

### Quiz Configuration

- Quiz title.
- Description.
- Instructions.
- Questions.
- Duration.
- Attempts.
- Passing score.
- Randomization.
- Result visibility.
- Explanation visibility.
- Completion requirement.

## 9.2 Question Types (MVP)

### Single Choice

Satu jawaban benar.

### True / False

Dua pilihan.

Advanced question types dapat ditambahkan di fase berikutnya.

## 9.3 Quiz Questions

Question fields:

- Question.
- Question type.
- Options.
- Correct answer.
- Explanation.
- Points.
- Order.

## 9.4 Quiz Attempts

Setiap attempt memiliki:

- User.
- Quiz.
- Attempt number.
- Start time.
- Submit time.
- Score.
- Result status.
- Answers.

## 9.5 Quiz Scoring

Score dihitung server-side.

Client tidak boleh menentukan score akhir.

Quiz result dapat menampilkan:

- Score.
- Total points.
- Correct answers.
- Incorrect answers.
- Explanation.
- Pass/fail.
- Attempt information.

Jawaban benar tidak boleh dikirim ke client sebelum quiz disubmit.

## 9.6 Free Quiz

Route:

/kuis

Free quiz dapat diakses oleh guest maupun logged-in user.

### Free Quiz Listing

- Quiz title.
- Description.
- Category.
- Difficulty.
- Question count.
- Duration if enabled.
- CTA.

### Quiz Detail

- Title.
- Description.
- Instructions.
- Number of questions.
- Difficulty.
- Duration.
- Start quiz CTA.

### Quiz Execution

- Questions.
- Answer options.
- Timer if enabled.
- Submit.
- Results.

### Guest Quiz

Guest dapat mengerjakan kuis tanpa login.

Guest result dapat ditampilkan setelah submission.

Guest history tidak harus tersimpan secara permanen.

Jika guest login, platform dapat menyimpan hasil sesuai kebijakan.

### Free Quiz Management

Admin dapat:

- Create quiz.
- Edit quiz.
- Delete quiz.
- Publish quiz.
- Unpublish quiz.
- Manage categories.
- Manage questions.
- Manage attempts policy.

Mentor dapat mengajukan quiz untuk publikasi jika fitur mentor public quiz diaktifkan.

Public quiz submission harus menggunakan server-side scoring.

---

# 10. DIGITAL PRODUCTS MARKETPLACE

## 10.1 Digital Products

Platform mendukung produk digital seperti:

- Ebook.
- PDF.
- Template.
- Worksheet.
- Spreadsheet.
- Digital asset.
- Bundle files.
- Resource packs.
- Other downloadable content.

## 10.2 Product Catalog

Route:

/produk

Features:

- Product listing.
- Search.
- Category filter.
- Price filter.
- Sorting.
- Pagination.
- Featured products.
- Latest products.

## 10.3 Product Detail

Route:

/produk/{slug}

Product detail must contain:

- Product title.
- Description.
- Cover image.
- Preview.
- Price.
- Discount.
- Product type.
- File information.
- Bundle contents.
- Purchase CTA.
- Related products.

## 10.4 Product Management

Mentor/Admin dapat membuat produk.

Fields:

- Product title.
- Slug.
- Description.
- Thumbnail.
- Category.
- Price.
- Discount price.
- Files.
- Preview files.
- Tags.
- Product type.
- Bundle contents.
- Status.

## 10.5 Bundle

Bundle dapat berisi:

- Multiple files.
- Multiple resources.
- Related product assets.

MVP bundle menggunakan satu listing dengan beberapa file.

Bundle berisi file yang disimpan dalam private storage.

## 10.6 Product Download

Download access diberikan setelah payment confirmed.

Download harus melalui authorization.

Private files tidak boleh disimpan pada path public yang dapat diakses langsung.

Admin dapat mengatur:

- Maximum file size.
- Allowed file extensions.
- Download limits if needed.
- Access expiry if needed.

---

# 11. MENTOR SYSTEM

## 11.1 Mentor Profile

Mentor profile:

- Name.
- Profile photo.
- Biography.
- Expertise.
- Social links.
- Courses.
- Products.
- Profile status.

## 11.2 Mentor Dashboard

Dashboard menampilkan:

- Total courses.
- Total students.
- Total sales.
- Total earnings.
- Pending earnings.
- Available balance.
- Paid earnings.
- Recent transactions.
- Course performance.

## 11.3 Course Management

Mentor dapat:

- Create course.
- Edit course.
- Delete draft.
- Submit for review.
- View approval status.
- View rejection reason.
- Manage curriculum.
- Manage lesson.
- Manage quiz.
- Preview course.

## 11.4 Student Management

Mentor dapat melihat:

- Student list.
- Course enrollment.
- Enrollment date.
- Progress.
- Quiz completion.

Sensitive buyer information harus dibatasi.

## 11.5 Mentor Products

Mentor dapat:

- Create product.
- Edit product.
- Upload files.
- Manage bundles.
- Submit product for review.
- View product sales.

Admin dapat mengaktifkan atau menonaktifkan kemampuan mentor menjual produk digital.

---

# 12. COMMISSION SYSTEM

## 12.1 Commission Overview

Admin menentukan persentase pendapatan mentor.

Komisi dapat menggunakan:

- Default platform commission rule.
- Per-course override.

Recommended default:

Platform memiliki default commission rule.

Course dapat memiliki commission override.

Jika course tidak memiliki override, gunakan default platform commission.

## 12.2 Commission Example

Contoh:

Course price: Rp100.000

Discount: Rp10.000

Commission basis: Rp90.000

Mentor share: 70%

Platform share: 30%

Mentor earnings:

Rp90.000 x 70% = Rp63.000

Platform share:

Rp90.000 x 30% = Rp27.000

Contoh ini tidak termasuk payment gateway fee, pajak, atau refund.

Basis perhitungan final harus dapat dikonfigurasi.

## 12.3 Commission Configuration

Admin dapat:

- Mengatur default mentor percentage.
- Mengatur default platform percentage.
- Mengatur per-course override.
- Melihat commission preview.
- Melihat commission transaction detail.
- Mengubah commission policy untuk transaksi masa depan.

Commission policy harus memiliki audit log.

## 12.4 Commission Snapshot

Setiap transaksi menyimpan snapshot:

- Original price.
- Discount.
- Sale price.
- Commission basis.
- Mentor percentage.
- Platform percentage.
- Mentor earnings.
- Platform earnings.
- Fee policy.
- Tax basis if applicable.

Perubahan commission policy tidak boleh mengubah transaksi lama.

## 12.5 Mentor Earnings Transparency

Mentor harus dapat melihat:

- Course title.
- Order date.
- Order reference.
- Sales amount.
- Discount.
- Commission basis.
- Mentor percentage.
- Mentor earning.
- Platform share.
- Refund.
- Adjustment.
- Status.

Mentor tidak hanya melihat angka total, tetapi juga breakdown setiap transaksi.

---

# 13. FINANCIAL LEDGER

## 13.1 Ledger

Platform harus menggunakan ledger untuk mencatat financial movements.

Ledger entries dapat mencakup:

- Sale.
- Mentor earning.
- Platform commission.
- Refund.
- Adjustment.
- Payout.
- Reversal.

Ledger harus memiliki reference terhadap order, order item, refund, atau payout jika applicable.

## 13.2 Balance

Mentor balance:

- Pending balance.
- Available balance.
- Paid balance.

Pending balance:

Penghasilan yang masih dalam hold period atau belum memenuhi persyaratan untuk payout.

Available balance:

Penghasilan yang sudah memenuhi payout eligibility.

Paid balance:

Penghasilan yang telah dibayarkan.

## 13.3 Hold Period

Admin dapat mengatur hold period sebelum earning menjadi available.

Contoh:

7 hari setelah transaksi.

Nilai tersebut harus configurable.

## 13.4 Financial Corrections

Financial correction tidak boleh dilakukan dengan menghapus transaksi.

Gunakan:

- Adjustment entry.
- Refund entry.
- Reversal entry.

Ledger harus audit-friendly.

## 13.5 Money Representation

Money harus disimpan menggunakan integer currency units atau representation yang presisi.

Hindari floating-point calculations untuk transaksi finansial.

---

# 14. PAYOUT SYSTEM

## 14.1 Payout Request

Mentor dapat mengajukan payout jika memiliki available balance.

Payout request fields:

- Mentor.
- Amount.
- Bank name.
- Account holder.
- Account number.
- Request date.
- Status.

Bank information harus dilindungi.

## 14.2 Payout Status

- Pending.
- Approved.
- Rejected.
- Processing.
- Paid.
- Cancelled.

## 14.3 Admin Payout Management

Admin dapat:

- View payout requests.
- Approve payout.
- Reject payout.
- Record transfer.
- Record payment reference.
- Record payout date.
- Record note.
- View payout history.

## 14.4 MVP Payout

MVP menggunakan manual transfer.

Platform mencatat:

- Approval.
- Transfer reference.
- Amount.
- Date.
- Status.
- Admin.
- Note.

Automatic payout integration dapat ditambahkan pada fase berikutnya.

## 14.5 Payout Security

- Payout tidak boleh melebihi available balance.
- Payout harus memiliki audit trail.
- Duplicate payout harus dicegah.
- Payout harus terhubung dengan ledger.
- Payout approval harus memiliki permission yang sesuai.

---

# 15. CART & CHECKOUT

## 15.1 Cart

Cart dapat berisi:

- Courses.
- Digital products.

Cart harus mendukung multiple items.

Cart item menyimpan referensi produk dan validasi harga terbaru saat checkout.

## 15.2 Checkout

Checkout flow:

1. Buyer membuka cart.
2. Buyer memeriksa item.
3. Buyer login/register jika belum login.
4. Buyer memeriksa order summary.
5. Buyer memilih payment method.
6. Buyer menyetujui terms.
7. Buyer membuat order.
8. Buyer melakukan pembayaran.
9. Payment diverifikasi.
10. Buyer mendapatkan akses.

## 15.3 Order

Order fields:

- Order number.
- Buyer.
- Items.
- Subtotal.
- Discount.
- Total.
- Payment status.
- Order status.
- Payment reference.
- Created date.
- Paid date.

## 15.4 Order Items

Order items harus menyimpan snapshot:

- Product/course ID.
- Product/course title.
- Mentor ID if applicable.
- Price.
- Discount.
- Sale price.
- Commission percentage.
- Mentor earnings.
- Platform share.

## 15.5 Order Status

- Pending.
- Awaiting payment.
- Paid.
- Failed.
- Expired.
- Cancelled.
- Partially refunded.
- Refunded.

## 15.6 Payment Status

- Pending.
- Paid.
- Failed.
- Expired.
- Partially refunded.
- Refunded.

## 15.7 Payment Gateway

Payment gateway belum ditentukan.

Architecture harus memungkinkan integrasi payment gateway melalui service/adapter.

Payment integration harus:

- Menggunakan webhook.
- Memverifikasi signature.
- Menggunakan idempotency.
- Memverifikasi payment server-side.
- Mencegah duplicate order processing.

Jangan memberikan access hanya berdasarkan browser redirect.

## 15.8 Payment Confirmation

Setelah payment confirmed:

- Order status diperbarui.
- Payment status diperbarui.
- Enrollment dibuat untuk course.
- Download entitlement dibuat untuk digital products.
- Commission ledger dibuat.
- Mentor earning dicatat.
- Platform share dicatat.
- Buyer notification dikirim.

Semua proses kritis harus aman terhadap duplicate events.

---

# 16. REFUND SYSTEM

Admin dapat melakukan refund sesuai refund policy.

Refund dapat:

- Full refund.
- Partial refund.

Refund harus:

- Terhubung dengan order.
- Terhubung dengan payment.
- Terhubung dengan order item jika partial.
- Tercatat dalam ledger.
- Memiliki reason.
- Memiliki audit log.

Refund access policy harus configurable.

Jika refund menyebabkan akses dicabut:

- Enrollment dapat dinonaktifkan.
- Download entitlement dapat dicabut.

Refund tidak boleh menghapus transaction history.

---

# 17. BUYER DASHBOARD

## 17.1 Dashboard Overview

Menampilkan:

- Welcome section.
- My courses.
- Learning progress.
- Recently accessed course.
- My digital products.
- Recent quiz results.
- Recent transactions.

## 17.2 My Courses

Menampilkan:

- Purchased courses.
- Course thumbnail.
- Course title.
- Mentor.
- Progress.
- Last accessed.
- Continue learning CTA.

## 17.3 My Learning

Buyer dapat:

- Access lessons.
- Watch videos.
- Read lessons.
- Download authorized resources.
- Complete lessons.
- Take quizzes.
- Continue learning.

## 17.4 My Products

Menampilkan:

- Purchased products.
- Product details.
- Download files.
- Download status if applicable.

## 17.5 Quiz History

Menampilkan:

- Quiz title.
- Attempt date.
- Score.
- Result.
- Attempt detail.

## 17.6 Transaction History

Menampilkan:

- Order number.
- Items.
- Amount.
- Payment status.
- Date.
- Detail.

## 17.7 Profile

Buyer dapat mengelola:

- Name.
- Profile image.
- Email.
- Password.
- Account settings.

---

# 18. ADMIN DASHBOARD

Admin dashboard harus menggunakan custom Blade.

Tidak menggunakan Filament.

## 18.1 Overview

Dashboard overview:

- Total users.
- Total buyers.
- Total mentors.
- Total courses.
- Total products.
- Total orders.
- Total sales.
- Platform revenue.
- Mentor earnings.
- Pending payouts.
- Recent transactions.
- Sales charts.

## 18.2 User Management

Admin dapat:

- View users.
- Search.
- Filter.
- Pagination.
- View user detail.
- Manage role.
- Suspend account.
- Activate account.
- Manage mentor status.

## 18.3 Mentor Management

Admin dapat:

- View mentors.
- View mentor profiles.
- Approve mentor applications if enabled.
- Suspend mentors.
- View mentor courses.
- View mentor products.
- View mentor earnings.

## 18.4 Course Management

Admin dapat:

- View all courses.
- Review courses.
- Approve courses.
- Reject courses.
- Provide rejection reason.
- Edit courses.
- Unpublish.
- Archive.

## 18.5 Product Management

Admin dapat:

- View all products.
- Review products.
- Approve products.
- Reject products.
- Provide rejection reason.
- Edit products.
- Unpublish.
- Archive.

## 18.6 Category Management

Admin dapat:

- Create category.
- Edit category.
- Delete category.
- Manage category status.
- Manage category ordering.

Categories dapat digunakan untuk:

- Courses.
- Products.
- Quiz.

## 18.7 Quiz Management

Admin dapat:

- Manage quizzes.
- Manage questions.
- Manage categories.
- Manage public quizzes.
- Review mentor-submitted quizzes.
- Publish.
- Unpublish.

## 18.8 Commission Management

Admin dapat:

- Manage default commission.
- Manage course commission override.
- Preview commission.
- View commission history.
- View transaction breakdown.

## 18.9 Order Management

Admin dapat:

- View orders.
- Search orders.
- Filter orders.
- View order details.
- View payment details.
- Manage refunds.
- Manage adjustments.

## 18.10 Payout Management

Admin dapat:

- View payout requests.
- Approve.
- Reject.
- Record transfer.
- Mark paid.
- View payout history.

## 18.11 CMS

Admin dapat mengelola:

- Homepage.
- Hero.
- Banner.
- Featured classes.
- Featured products.
- Featured mentors.
- Featured quiz.
- FAQ.
- Static pages.
- Footer.
- Site settings.

## 18.12 Reports

Admin reports:

- Sales.
- Orders.
- Courses.
- Products.
- Mentors.
- Commission.
- Platform revenue.
- Payouts.
- Refunds.
- Users.
- Quiz.

Reports harus memiliki date filters.

CSV export dapat disediakan.

## 18.13 Audit Logs

Admin actions harus tercatat.

Audit log dapat mencakup:

- Role changes.
- User suspension.
- Course approval.
- Product approval.
- Commission changes.
- Refund.
- Payout.
- Financial adjustments.
- Settings changes.

Audit log harus memiliki:

- User.
- Action.
- Entity.
- Entity reference.
- Timestamp.
- Details.

---

# 19. AUTHENTICATION

## 19.1 Registration

Registration fields:

- Name.
- Email.
- Password.
- Confirm password.

## 19.2 Login

Login menggunakan:

- Email.
- Password.

## 19.3 Google OAuth

User dapat login menggunakan Google.

Google OAuth menggunakan Laravel Socialite.

OAuth flow harus:

- Memvalidasi OAuth state.
- Menggunakan secure callback.
- Memastikan email verification policy.
- Menghindari account linking yang tidak aman.
- Tidak menyimpan secrets di repository.

## 19.4 Email Verification

Email verification dapat diwajibkan.

Recommended:

Email verification untuk akun email/password.

## 19.5 Password Reset

User dapat reset password melalui email.

## 19.6 Session Security

- Secure session.
- Session regeneration.
- CSRF protection.
- Logout.
- Rate limiting.

---

# 20. NOTIFICATIONS

Notification types:

- Registration.
- Email verification.
- Password reset.
- Payment confirmation.
- Purchase receipt.
- Enrollment.
- Course approval.
- Course rejection.
- Product approval.
- Product rejection.
- Payout request.
- Payout approval.
- Payout rejection.
- Payout completion.
- Refund.

Notifications dapat menggunakan:

- Email.
- Database notification.

Queue dapat digunakan untuk email notifications.

---

# 21. DATABASE DESIGN

Initial entities.

## 21.1 Identity

- users.
- roles.
- permissions.
- user_profiles.
- mentor_profiles.
- social_accounts (optional).

## 21.2 Catalog

- categories.
- tags.
- courses.
- course_sections.
- lessons.
- lesson_resources.
- course_tags.
- products.
- product_files.
- product_bundle_items (optional).

## 21.3 Learning

- enrollments.
- lesson_progress.
- quizzes.
- quiz_questions.
- quiz_options.
- quiz_attempts.
- quiz_attempt_answers.

## 21.4 Commerce

- carts.
- cart_items.
- orders.
- order_items.
- payments.
- payment_webhook_events.
- refunds.

## 21.5 Financial

- commission_rules.
- ledger_entries.
- payout_requests.
- payouts (if separated from requests).

## 21.6 Platform

- reviews (optional).
- notifications.
- cms_pages.
- banners.
- homepage_sections.
- settings.
- audit_logs.

Database schema final harus dirancang sebelum migrations diimplementasikan.

---

# 22. UI/UX REQUIREMENTS

## 22.1 Design Principles

- Modern.
- Clean.
- Professional.
- Trustworthy.
- Responsive.
- Education-oriented.
- Easy to navigate.
- Consistent.
- Accessible.

## 22.2 Public Website

Public website harus:

- Responsive.
- SEO-friendly.
- Easy to browse.
- Easy to search.
- Easy to purchase.

## 22.3 Dashboard

Dashboard harus:

- Role-specific.
- Responsive.
- Consistent.
- Easy to navigate.
- Support empty states.
- Support loading states.
- Support error states.

## 22.4 UI Components

Reusable components:

- Buttons.
- Inputs.
- Selects.
- Cards.
- Tables.
- Modals.
- Dropdowns.
- Badges.
- Tabs.
- Pagination.
- Breadcrumbs.
- Alerts.
- Toasts.
- Sidebar.
- Navbar.
- Empty states.
- Loading states.

## 22.5 Responsive Design

Target:

- Desktop.
- Tablet.
- Mobile.

Mobile dashboard harus tetap mudah digunakan.

## 22.6 Accessibility

- Keyboard navigation.
- Focus states.
- Accessible labels.
- Semantic HTML.
- Appropriate contrast.
- Accessible error messages.

---

# 23. SECURITY REQUIREMENTS

- CSRF protection.
- XSS protection.
- SQL injection protection.
- Secure authentication.
- Authorization.
- Rate limiting.
- Secure file uploads.
- Private storage.
- Download authorization.
- OAuth security.
- Payment webhook security.
- Session security.
- Financial consistency.
- Audit logs.
- Data privacy.

## File Security

Private course files and digital products must not be directly accessible from public storage paths.

File access must be verified through authorization.

## Financial Security

- Server-side calculations.
- No client-controlled commission calculations.
- No client-controlled payment status.
- Idempotent payment processing.
- Ledger-based financial records.
- Duplicate payout protection.
- Audit trail.

---

# 24. SEO REQUIREMENTS

Public pages should support:

- SEO title.
- Meta description.
- Slug.
- Open Graph metadata.
- Canonical URL.
- Sitemap.
- Robots configuration.

SEO pages:

- Homepage.
- Course detail.
- Product detail.
- Mentor profile.
- Category pages.
- Public quiz pages.

---

# 25. MVP SCOPE

## Included in MVP

### Public

- Landing page.
- Course catalog.
- Course detail.
- Mentor profile.
- Product catalog.
- Product detail.
- Free quiz.
- Login.
- Register.
- Google OAuth.

### Buyer

- Buyer dashboard.
- My courses.
- Learning player.
- Video lesson.
- Text lesson.
- Lesson progress.
- Quiz.
- My products.
- Product download.
- Transaction history.
- Profile.

### Mentor

- Mentor dashboard.
- Course management.
- Course builder.
- Section management.
- Lesson management.
- Video lesson.
- Text lesson.
- Quiz builder.
- Product management.
- Bundle management.
- Student management.
- Earnings dashboard.
- Commission breakdown.
- Payout request.

### Admin

- Admin dashboard.
- User management.
- Mentor management.
- Course management.
- Course moderation.
- Product management.
- Product moderation.
- Category management.
- Quiz management.
- Free quiz management.
- Commission management.
- Order management.
- Refund management.
- Payout management.
- Reports.
- CMS.
- Audit logs.

### Commerce

- Cart.
- Checkout.
- Order.
- Payment integration.
- Payment webhook.
- Enrollment.
- Download entitlement.
- Commission snapshot.
- Ledger.

---

# 26. PHASE 2 FEATURES

Deferred features:

- Live classes.
- Webinar integration.
- Discussion forum.
- Community.
- Certificates.
- Advanced quiz types.
- Essay questions.
- Matching questions.
- Fill-in-the-blank.
- Affiliate program.
- Subscription.
- Automatic payout.
- Mobile app.
- DRM.
- Gamification.
- Advanced analytics.
- Advanced CMS.
- Course bundles involving multiple course enrollments.
- Advanced coupons.
- Advanced recommendations.
- Advanced review system.

---

# 27. ACCEPTANCE CRITERIA

## Authentication

- User can register.
- User can login.
- User can logout.
- User can reset password.
- User can verify email.
- User can login with Google.
- Role authorization is enforced.

## Courses

- Mentor can create course.
- Mentor can manage curriculum.
- Mentor can create video lessons.
- Mentor can create text lessons.
- Mentor can add resources.
- Admin can approve/reject.
- Only approved published courses appear publicly.

## Learning

- Buyer can access purchased course.
- Buyer can access lessons.
- Buyer progress is saved.
- Buyer can resume learning.
- Unauthorized users cannot access paid content.

## Quiz

- Free quiz is publicly accessible.
- Course quiz is protected.
- Quiz scoring is server-side.
- Quiz results are stored.
- Quiz attempts follow configured rules.

## Products

- Mentor/Admin can create digital products.
- Products can be moderated.
- Products can contain multiple files.
- Buyer can download purchased products.
- Private files are protected.

## Commerce

- Buyer can checkout.
- Orders are created.
- Payment status is verified.
- Payment webhook is secure.
- Duplicate webhook processing is prevented.
- Enrollment is created after payment.
- Download entitlement is created after payment.

## Commission

- Admin can configure commission.
- Commission snapshot is stored.
- Mentor can see transaction-level earning.
- Platform commission is visible to admin.
- Financial calculations are consistent.

## Payout

- Mentor can request payout.
- Admin can approve/reject.
- Payout is recorded.
- Payout cannot exceed available balance.
- Duplicate payout is prevented.

## Admin

- Admin can manage users.
- Admin can manage mentors.
- Admin can manage courses.
- Admin can manage products.
- Admin can manage quizzes.
- Admin can manage orders.
- Admin can manage commissions.
- Admin can manage payouts.
- Admin can manage CMS.
- Admin can view reports.
- Admin actions are audited.

---

# 28. DEVELOPMENT ROADMAP

Development must follow PROGRESS.md.

Recommended roadmap:

1. Project foundation.
2. Public frontend.
3. Authentication frontend.
4. Buyer dashboard frontend.
5. Mentor dashboard frontend.
6. Admin dashboard frontend.
7. Cart and checkout frontend.
8. Frontend review and UI freeze.
9. Backend foundation.
10. Public catalog backend.
11. Course management backend.
12. Learning backend.
13. Quiz backend.
14. Digital product backend.
15. Commerce backend.
16. Commission and ledger.
17. Payout.
18. Admin backend.
19. Reports and notifications.
20. Frontend-backend integration.
21. Testing and security.
22. Deployment.

---

# 29. IMPLEMENTATION RULES

## Before Coding

AI coding agents must:

1. Read PRD.md.
2. Read PROGRESS.md.
3. Read DESIGN.md if available.
4. Read AGENTS.md.
5. Inspect the existing codebase.
6. Identify current development phase.
7. Prepare implementation plan.

## Frontend Phase

- Use Blade.
- Use Tailwind CSS.
- Use Alpine.js if needed.
- Use mock data.
- Do not create backend logic.
- Do not create database migrations.
- Do not implement payment integration.
- Do not implement business logic.

## Backend Phase

- Use Laravel 13.
- Use MySQL.
- Use Laravel conventions.
- Use Blade architecture.
- Do not use Filament.
- Do not redesign existing frontend.
- Integrate existing UI with backend.
- Implement authorization.
- Implement validation.
- Implement tests.

## Integration Phase

- Replace mock data with backend data.
- Preserve UI.
- Preserve design system.
- Preserve reusable Blade components.
- Do not redesign unless approved.
- Implement loading states.
- Implement error states.
- Implement empty states.
- Implement validation feedback.

## Documentation

Update:

- PROGRESS.md.
- Database documentation if schema changes.
- Architecture documentation if architecture changes.
- Assumptions documentation if decisions change.

---

# 30. PROJECT DOCUMENTATION

Project root should contain:

- PRD.md
- PROGRESS.md
- DESIGN.md
- AGENTS.md

Optional docs:

- docs/ARCHITECTURE.md
- docs/ASSUMPTIONS.md
- docs/DATABASE.md
- docs/DEPLOYMENT.md

PRD.md is the primary product requirements reference.

PROGRESS.md is the development tracker.

DESIGN.md is the UI/UX design reference.

AGENTS.md contains coding and workflow instructions for AI coding agents.

---

# END OF PRD
