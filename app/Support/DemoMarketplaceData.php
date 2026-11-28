<?php

namespace App\Support;

/**
 * Centralized demo dataset for the UI-first frontend phase.
 * Clearly separated from Blade views so backend models/queries
 * can replace these structures cleanly in later integration phases.
 */
final class DemoMarketplaceData
{
    public static function categories(): array
    {
        return [
            [
                'slug' => 'pengembangan-web',
                'name' => 'Pengembangan Web & Backend',
                'description' => 'Bangun aplikasi web modern dengan Laravel, arsitektur API, dan praktik database yang rapi.',
                'course_count' => 14,
                'image' => 'images/course-dev.jpg',
                'image_alt' => 'Laptop dengan editor kode untuk kelas pengembangan web',
            ],
            [
                'slug' => 'desain-produk-uiux',
                'name' => 'Desain Produk & UI/UX',
                'description' => 'Pelajari riset pengguna, sistem desain, tipografi antarmuka, hingga prototipe siap produksi.',
                'course_count' => 9,
                'image' => 'images/course-design.svg',
                'image_alt' => 'Desainer membuat sketsa wireframe dan sistem desain di meja kerja',
            ],
            [
                'slug' => 'data-bisnis-digital',
                'name' => 'Data, Analitik & Produk Digital',
                'description' => 'Olah data bisnis, susun laporan keuangan, dan rancang produk digital yang siap dipasarkan.',
                'course_count' => 11,
                'image' => 'images/course-data.svg',
                'image_alt' => 'Ruang kerja dengan grafik analitik bisnis di layar laptop',
            ],
        ];
    }

    public static function courses(): array
    {
        return [
            [
                'slug' => 'laravel-13-monolith-untuk-marketplace',
                'title' => 'Laravel 13 Monolith: Dari Fondasi hingga Arsitektur Marketplace',
                'short_description' => 'Pelajari cara merancang aplikasi marketplace multi-role dengan Blade, Eloquent, Policy, dan pemisahan service yang bersih.',
                'category' => 'Pengembangan Web & Backend',
                'category_slug' => 'pengembangan-web',
                'mentor' => 'Raka Pratama',
                'mentor_slug' => 'raka-pratama',
                'level' => 'Menengah',
                'lessons_count' => 38,
                'duration' => '9j 20m',
                'rating' => 4.9,
                'price' => 349000,
                'discount_price' => 249000,
                'image' => 'images/course-dev.jpg',
                'image_alt' => 'Ilustrasi kelas Laravel 13 Monolith di ruang kerja developer',
                'featured' => true,
                'is_demo' => true,
                'outcomes' => [
                    'Menyusun struktur routing, controller, dan Form Request sesuai konvensi Laravel 13.',
                    'Menerapkan Policy dan middleware untuk pemisahan akses Pembeli, Mentor, dan Admin.',
                    'Merancang komponen Blade reusable yang mudah dirawat tanpa kompleksitas SPA.',
                    'Menulis feature test untuk memverifikasi alur utama aplikasi.',
                ],
                'requirements' => [
                    'Memahami dasar PHP 8+ dan konsep OOP.',
                    'Sudah terbiasa menjalankan perintah dasar Composer dan Artisan.',
                ],
                'audience' => [
                    'Backend atau full-stack developer yang ingin membangun aplikasi web monolith yang rapi.',
                    'Developer yang ingin berpindah dari proyek kecil ke arsitektur multi-role.',
                ],
                'curriculum' => [
                    [
                        'title' => 'Bagian 1: Fondasi Proyek & Struktur Aplikasi',
                        'lessons' => [
                            ['title' => 'Mengatur struktur folder dan konfigurasi environment', 'type' => 'Video', 'duration' => '14m', 'preview' => true],
                            ['title' => 'Pola Routing dan Controller yang ramping', 'type' => 'Video', 'duration' => '18m', 'preview' => true],
                            ['title' => 'Checklist standar kode proyek Laravel', 'type' => 'Teks', 'duration' => '8m', 'preview' => false],
                        ],
                    ],
                    [
                        'title' => 'Bagian 2: Otorisasi, Role & Keamanan Data',
                        'lessons' => [
                            ['title' => 'Membuat Policy dan Gate untuk multi-role', 'type' => 'Video', 'duration' => '22m', 'preview' => false],
                            ['title' => 'Validasi input dengan Form Request', 'type' => 'Video', 'duration' => '16m', 'preview' => false],
                            ['title' => 'Kuis Evaluasi: Keamanan & Otorisasi', 'type' => 'Kuis', 'duration' => '10 soal', 'preview' => false],
                        ],
                    ],
                    [
                        'title' => 'Bagian 3: Komponen Blade & Pengujian',
                        'lessons' => [
                            ['title' => 'Membangun komponen kartu dan layout konsisten', 'type' => 'Video', 'duration' => '24m', 'preview' => false],
                            ['title' => 'Menulis Feature Test untuk halaman dan akses', 'type' => 'Video', 'duration' => '20m', 'preview' => false],
                        ],
                    ],
                ],
            ],
            [
                'slug' => 'design-system-dan-tipografi-aplikasi',
                'title' => 'Design System & Tipografi Antarmuka untuk Produk Digital',
                'short_description' => 'Bangun sistem warna, skala tipografi, dan komponen antarmuka yang konsisten, mudah diakses, dan siap diterjemahkan ke kode.',
                'category' => 'Desain Produk & UI/UX',
                'category_slug' => 'desain-produk-uiux',
                'mentor' => 'Nadia Kusuma',
                'mentor_slug' => 'nadia-kusuma',
                'level' => 'Pemula',
                'lessons_count' => 26,
                'duration' => '6j 15m',
                'rating' => 4.8,
                'price' => 279000,
                'discount_price' => null,
                'image' => 'images/course-design.svg',
                'image_alt' => 'Ilustrasi kelas Design System dengan tablet dan sketsa antarmuka',
                'featured' => true,
                'is_demo' => true,
                'outcomes' => [
                    'Menetapkan token warna dan memeriksa rasio kontras WCAG.',
                    'Menyusun hierarki tipografi yang nyaman dibaca di desktop maupun ponsel.',
                    'Mendokumentasikan komponen tombol, form, dan kartu agar seragam.',
                ],
                'requirements' => [
                    'Tidak memerlukan pengalaman design system sebelumnya.',
                    'Disarankan memiliki akun Figma gratis untuk latihan.',
                ],
                'audience' => [
                    'UI/UX Designer pemula hingga menengah.',
                    'Frontend developer yang ingin meningkatkan kepekaan visual.',
                ],
                'curriculum' => [
                    [
                        'title' => 'Bagian 1: Warna, Kontras & Tipografi',
                        'lessons' => [
                            ['title' => 'Memilih palet warna fungsional vs dekoratif', 'type' => 'Video', 'duration' => '15m', 'preview' => true],
                            ['title' => 'Skala ukuran huruf dan panjang baris ideal', 'type' => 'Video', 'duration' => '19m', 'preview' => false],
                        ],
                    ],
                    [
                        'title' => 'Bagian 2: Komponen & Dokumentasi',
                        'lessons' => [
                            ['title' => 'Merancang state tombol, input, dan validasi', 'type' => 'Video', 'duration' => '21m', 'preview' => false],
                            ['title' => 'Menyerahkan spesifikasi desain ke tim developer', 'type' => 'Teks', 'duration' => '10m', 'preview' => false],
                        ],
                    ],
                ],
            ],
            [
                'slug' => 'sql-dan-pemodelan-data-bisnis',
                'title' => 'SQL Praktis & Pemodelan Data untuk Analis Bisnis',
                'short_description' => 'Kuasai kueri SELECT, JOIN, agregasi, dan pemodelan relasi tabel untuk menjawab pertanyaan operasional bisnis secara akurat.',
                'category' => 'Data, Analitik & Produk Digital',
                'category_slug' => 'data-bisnis-digital',
                'mentor' => 'Dimas Wijaya',
                'mentor_slug' => 'dimas-wijaya',
                'level' => 'Pemula',
                'lessons_count' => 32,
                'duration' => '7j 45m',
                'rating' => 4.9,
                'price' => 299000,
                'discount_price' => 199000,
                'image' => 'images/course-data.svg',
                'image_alt' => 'Ilustrasi kelas SQL dan pemodelan data bisnis',
                'featured' => true,
                'is_demo' => true,
                'outcomes' => [
                    'Menulis kueri SQL untuk menyaring, menggabungkan, dan meringkas data transaksi.',
                    'Memahami relasi one-to-many dan many-to-many pada database relasional.',
                    'Menyusun laporan penjualan dan retensi sederhana dari data mentah.',
                ],
                'requirements' => [
                    'Terbiasa menggunakan spreadsheet dasar (Excel/Google Sheets).',
                ],
                'audience' => [
                    'Staf operasional, analis pemula, dan pemilik bisnis digital.',
                ],
                'curriculum' => [
                    [
                        'title' => 'Bagian 1: Dasar Kueri & Penyaringan',
                        'lessons' => [
                            ['title' => 'Mengenal struktur tabel, kolom, dan tipe data', 'type' => 'Video', 'duration' => '12m', 'preview' => true],
                            ['title' => 'Menyaring data dengan WHERE, IN, dan BETWEEN', 'type' => 'Video', 'duration' => '17m', 'preview' => false],
                        ],
                    ],
                    [
                        'title' => 'Bagian 2: JOIN & Agregasi Laporan',
                        'lessons' => [
                            ['title' => 'Menggabungkan tabel order dan produk dengan JOIN', 'type' => 'Video', 'duration' => '23m', 'preview' => false],
                            ['title' => 'GROUP BY dan HAVING untuk ringkasan bulanan', 'type' => 'Video', 'duration' => '18m', 'preview' => false],
                        ],
                    ],
                ],
            ],
            [
                'slug' => 'tailwind-css-blade-component-patterns',
                'title' => 'Pola Komponen Blade & Tailwind CSS yang Terukur',
                'short_description' => 'Terapkan arsitektur Blade component modern dengan Tailwind CSS v4 dan Alpine.js untuk UI yang ringan dan responsif.',
                'category' => 'Pengembangan Web & Backend',
                'category_slug' => 'pengembangan-web',
                'mentor' => 'Raka Pratama',
                'mentor_slug' => 'raka-pratama',
                'level' => 'Menengah',
                'lessons_count' => 22,
                'duration' => '5j 30m',
                'rating' => 4.7,
                'price' => 229000,
                'discount_price' => null,
                'image' => 'images/course-dev.jpg',
                'image_alt' => 'Ilustrasi kelas komponen Blade dan Tailwind CSS',
                'featured' => true,
                'is_demo' => true,
                'outcomes' => [
                    'Mengelola props, attributes, dan named slots di Blade component.',
                    'Memanfaatkan @theme Tailwind v4 untuk token desain terpusat.',
                    'Menggunakan Alpine.js secara selektif untuk interaksi menu, tab, dan modal.',
                ],
                'requirements' => [
                    'Memahami dasar HTML, CSS, dan Blade templating.',
                ],
                'audience' => [
                    'Laravel developer yang ingin membangun UI rapi tanpa framework JS berat.',
                ],
                'curriculum' => [
                    [
                        'title' => 'Bagian 1: Token Desain & Blade Component',
                        'lessons' => [
                            ['title' => 'Menyiapkan @theme di Tailwind CSS v4', 'type' => 'Video', 'duration' => '14m', 'preview' => true],
                            ['title' => 'Membuat komponen Button, Badge, dan Alert', 'type' => 'Video', 'duration' => '20m', 'preview' => false],
                        ],
                    ],
                ],
            ],
            [
                'slug' => 'ux-research-untuk-fitur-pembelajaran',
                'title' => 'UX Research Terapan untuk Produk Edukasi & SaaS',
                'short_description' => 'Rancang wawancara pengguna, usability testing, dan sintesis temuan untuk memperbaiki alur belajar dan konversi produk.',
                'category' => 'Desain Produk & UI/UX',
                'category_slug' => 'desain-produk-uiux',
                'mentor' => 'Nadia Kusuma',
                'mentor_slug' => 'nadia-kusuma',
                'level' => 'Lanjutan',
                'lessons_count' => 24,
                'duration' => '6j 50m',
                'rating' => 4.8,
                'price' => 329000,
                'discount_price' => 259000,
                'image' => 'images/course-design.svg',
                'image_alt' => 'Ilustrasi kelas UX Research untuk produk edukasi',
                'featured' => true,
                'is_demo' => true,
                'outcomes' => [
                    'Menyusun panduan wawancara pengguna yang tidak bias.',
                    'Menjalankan sesi usability testing berbiaya rendah.',
                    'Mengubah temuan riset menjadi prioritas perbaikan antarmuka.',
                ],
                'requirements' => [
                    'Memiliki pengalaman dasar dalam perancangan UI/UX atau produk digital.',
                ],
                'audience' => [
                    'Product designer, UX researcher, dan product manager.',
                ],
                'curriculum' => [
                    [
                        'title' => 'Bagian 1: Merancang Rencana Riset',
                        'lessons' => [
                            ['title' => 'Merumuskan pertanyaan riset dari masalah produk', 'type' => 'Video', 'duration' => '16m', 'preview' => true],
                            ['title' => 'Template skrip wawancara pengguna', 'type' => 'Teks', 'duration' => '9m', 'preview' => false],
                        ],
                    ],
                ],
            ],
            [
                'slug' => 'merancang-produk-digital-siap-jual',
                'title' => 'Merancang Ebook, Template & Bundle Produk Digital',
                'short_description' => 'Panduan langkah demi langkah menyusun produk digital yang memecahkan masalah spesifik, mengemas file, dan menetapkan harga.',
                'category' => 'Data, Analitik & Produk Digital',
                'category_slug' => 'data-bisnis-digital',
                'mentor' => 'Sinta Maharani',
                'mentor_slug' => 'sinta-maharani',
                'level' => 'Pemula',
                'lessons_count' => 18,
                'duration' => '4j 10m',
                'rating' => 4.8,
                'price' => 189000,
                'discount_price' => 149000,
                'image' => 'images/course-data.svg',
                'image_alt' => 'Ilustrasi kelas merancang produk digital siap jual',
                'featured' => true,
                'is_demo' => true,
                'outcomes' => [
                    'Menentukan format produk digital (ebook, spreadsheet, atau bundle) yang tepat.',
                    'Menyiapkan struktur file dan panduan penggunaan untuk pembeli.',
                    'Menyusun deskripsi produk yang jelas dan jujur.',
                ],
                'requirements' => [
                    'Memiliki keahlian atau pengalaman kerja yang ingin dikemas menjadi materi.',
                ],
                'audience' => [
                    'Calon mentor, kreator materi, dan praktisi independen.',
                ],
                'curriculum' => [
                    [
                        'title' => 'Bagian 1: Validasi Topik & Pengemasan',
                        'lessons' => [
                            ['title' => 'Memilih masalah spesifik untuk produk pertama', 'type' => 'Video', 'duration' => '15m', 'preview' => true],
                            ['title' => 'Struktur folder bundle file yang rapi', 'type' => 'Teks', 'duration' => '7m', 'preview' => false],
                        ],
                    ],
                ],
            ],
        ];
    }

    public static function digitalProducts(): array
    {
        return [
            [
                'slug' => 'template-keuangan-freelancer-2026',
                'title' => 'Workbook Keuangan & Arus Kas Kreator Digital',
                'type' => 'Spreadsheet',
                'type_slug' => 'spreadsheet',
                'is_bundle' => false,
                'creator' => 'Dimas Wijaya',
                'creator_slug' => 'dimas-wijaya',
                'price' => 89000,
                'discount_price' => 69000,
                'format' => 'XLSX + Panduan PDF',
                'file_size' => '4.2 MB',
                'image' => 'images/course-data.svg',
                'image_alt' => 'Pratinjau workbook keuangan dan arus kas kreator digital',
                'description' => 'Template spreadsheet siap pakai untuk mencatat pemasukan per kelas atau produk digital, biaya operasional, serta estimasi dana cadangan pajak secara bulanan.',
                'contents' => [
                    'File utama Workbook Arus Kas (format .xlsx, kompatibel Excel & Google Sheets).',
                    'Tab ringkasan pemasukan per kategori produk.',
                    'Panduan penggunaan singkat dalam format PDF (14 halaman).',
                ],
            ],
            [
                'slug' => 'ui-kit-edukasi-figma-tailwind',
                'title' => 'Bundle Komponen Desain & Checklist Aksesibilitas Web',
                'type' => 'Bundle',
                'type_slug' => 'bundle',
                'is_bundle' => true,
                'creator' => 'Nadia Kusuma',
                'creator_slug' => 'nadia-kusuma',
                'price' => 179000,
                'discount_price' => 129000,
                'format' => 'ZIP (12 File)',
                'file_size' => '18.6 MB',
                'image' => 'images/course-design.svg',
                'image_alt' => 'Pratinjau bundle komponen desain dan checklist aksesibilitas',
                'description' => 'Paket referensi komponen antarmuka web dan lembar kerja audit aksesibilitas untuk membantu tim desain dan developer menjaga konsistensi UI.',
                'contents' => [
                    'Referensi pola kartu, tabel, form, dan navigasi responsif.',
                    'Checklist audit kontras warna, fokus keyboard, dan label ARIA.',
                    'Panduan struktur token warna & tipografi.',
                ],
            ],
            [
                'slug' => 'panduan-arsitektur-laravel-monolith',
                'title' => 'Ebook Praktis: Checklist Keamanan & Performa Laravel',
                'type' => 'Ebook',
                'type_slug' => 'ebook',
                'is_bundle' => false,
                'creator' => 'Raka Pratama',
                'creator_slug' => 'raka-pratama',
                'price' => 95000,
                'discount_price' => null,
                'format' => 'PDF (112 Halaman)',
                'file_size' => '6.8 MB',
                'image' => 'images/course-dev.jpg',
                'image_alt' => 'Pratinjau ebook checklist keamanan dan performa Laravel',
                'description' => 'Buku panduan ringkas berisi praktik pengamanan validasi input, otorisasi file unduhan, pencegahan N+1 query, dan konfigurasi queue untuk aplikasi Laravel.',
                'contents' => [
                    'Ebook PDF 112 halaman dengan contoh kode terstruktur.',
                    'Daftar periksa pra-rilis (pre-launch checklist) dalam format PDF terpisah.',
                ],
            ],
            [
                'slug' => 'worksheet-perencanaan-silabus-kelas',
                'title' => 'Worksheet Perencanaan Silabus & Skrip Video Mentor',
                'type' => 'Template',
                'type_slug' => 'template',
                'is_bundle' => false,
                'creator' => 'Sinta Maharani',
                'creator_slug' => 'sinta-maharani',
                'price' => 65000,
                'discount_price' => 49000,
                'format' => 'DOCX + PDF',
                'file_size' => '2.4 MB',
                'image' => 'images/course-design.svg',
                'image_alt' => 'Pratinjau worksheet perencanaan silabus dan skrip video mentor',
                'description' => 'Lembar kerja terstruktur untuk membantu mentor memetakan tujuan belajar, membagi modul menjadi pelajaran singkat, dan menyiapkan skrip rekaman video.',
                'contents' => [
                    'Template pemetaan kurikulum (DOCX & PDF).',
                    'Template skrip pelajaran berdurasi 10–15 menit.',
                ],
            ],
        ];
    }

    public static function mentors(): array
    {
        return [
            [
                'slug' => 'raka-pratama',
                'name' => 'Raka Pratama',
                'initials' => 'RP',
                'expertise' => 'Principal Backend Engineer',
                'bio' => 'Membantu developer membangun aplikasi Laravel yang terstruktur, aman, dan mudah dirawat jangka panjang.',
                'courses_count' => 2,
                'about' => 'Berpengalaman lebih dari 8 tahun merancang sistem backend dan arsitektur aplikasi web skala menengah hingga besar menggunakan PHP dan Laravel.',
            ],
            [
                'slug' => 'nadia-kusuma',
                'name' => 'Nadia Kusuma',
                'initials' => 'NK',
                'expertise' => 'Lead Product Designer',
                'bio' => 'Berfokus pada sistem desain, tipografi antarmuka, dan alur belajar digital yang ramah bagi pengguna baru.',
                'courses_count' => 2,
                'about' => 'Memimpin tim desain produk untuk platform edukasi dan perangkat lunak kolaborasi, dengan perhatian khusus pada aksesibilitas dan keterbacaan.',
            ],
            [
                'slug' => 'dimas-wijaya',
                'name' => 'Dimas Wijaya',
                'initials' => 'DW',
                'expertise' => 'Business Data Strategist',
                'bio' => 'Menyederhanakan SQL, pemodelan metrik, dan laporan keuangan agar mudah dipraktikkan oleh tim kecil.',
                'courses_count' => 1,
                'about' => 'Mendampingi tim operasional dan bisnis rintisan dalam menyusun pelaporan data transaksi dan perencanaan arus kas.',
            ],
            [
                'slug' => 'sinta-maharani',
                'name' => 'Sinta Maharani',
                'initials' => 'SM',
                'expertise' => 'Digital Product Creator',
                'bio' => 'Membimbing praktisi menyusun ebook, template kerja, dan paket materi siap jual tanpa proses yang rumit.',
                'courses_count' => 1,
                'about' => 'Aktif menyusun produk edukasi mandiri berupa buku panduan, lembar kerja, dan sistem dokumentasi untuk kreator independen.',
            ],
        ];
    }

    public static function freeQuizzes(): array
    {
        return [
            [
                'slug' => 'dasar-arsitektur-web-modern',
                'title' => 'Dasar Arsitektur Web & HTTP',
                'category' => 'Pengembangan Web',
                'difficulty' => 'Pemula',
                'questions_count' => 4,
                'duration' => '5 menit',
                'description' => 'Uji pemahaman dasar tentang siklus request-response, routing, dan validasi server-side.',
                'questions' => [
                    [
                        'question' => 'Di aplikasi Laravel monolith, di mana validasi harga dan hak akses pembelian harus diverifikasi?',
                        'options' => [
                            'Hanya di JavaScript browser sebelum form dikirim',
                            'Di sisi server (controller/form request/service) sebelum menyimpan transaksi',
                            'Di CSS dan komponen tampilan saja',
                            'Di localStorage browser pengguna',
                        ],
                        'correct' => 1,
                        'explanation' => 'Validasi dan perhitungan harga maupun otorisasi harus selalu dilakukan di server agar tidak dapat dimanipulasi dari browser.',
                    ],
                    [
                        'question' => 'Metode HTTP manakah yang umumnya digunakan untuk mengambil dan menampilkan halaman katalog tanpa mengubah data?',
                        'options' => [
                            'GET',
                            'DELETE',
                            'PATCH',
                            'PUT',
                        ],
                        'correct' => 0,
                        'explanation' => 'Permintaan GET bersifat aman (safe) dan digunakan untuk membaca atau menampilkan sumber daya.',
                    ],
                    [
                        'question' => 'Apa fungsi utama Laravel Policy pada fitur kelas atau produk digital?',
                        'options' => [
                            'Mengatur warna tombol pada tampilan Blade',
                            'Menentukan apakah pengguna berhak mengakses atau mengubah suatu resource',
                            'Mengompres gambar secara otomatis saat build',
                            'Menggantikan seluruh fungsi database MySQL',
                        ],
                        'correct' => 1,
                        'explanation' => 'Policy mengenkapsulasi logika otorisasi berbasis model/resource di sisi server.',
                    ],
                    [
                        'question' => 'Mengapa pagination disarankan saat menampilkan daftar kelas atau order yang banyak?',
                        'options' => [
                            'Agar tidak memuat seluruh koleksi sekaligus ke memori dan menjaga waktu muat tetap cepat',
                            'Agar semua gambar disembunyikan',
                            'Supaya URL tidak bisa dibagikan',
                            'Agar database tidak perlu indeks',
                        ],
                        'correct' => 0,
                        'explanation' => 'Pagination membatasi jumlah baris yang diambil per permintaan sehingga performa tetap terjaga.',
                    ],
                ],
            ],
            [
                'slug' => 'fundamental-hirarki-visual-ui',
                'title' => 'Fundamental Hirarki Visual & Kontras UI',
                'category' => 'Desain Produk',
                'difficulty' => 'Menengah',
                'questions_count' => 3,
                'duration' => '5 menit',
                'description' => 'Evaluasi kepekaan terhadap kontras warna, keterbacaan tipografi, dan konsistensi komponen.',
                'questions' => [
                    [
                        'question' => 'Mengapa status keberhasilan atau error tidak boleh disampaikan hanya melalui warna?',
                        'options' => [
                            'Karena browser tidak mendukung warna merah dan hijau',
                            'Agar pengguna dengan gangguan penglihatan warna dan pembaca layar tetap memahami maknanya melalui teks atau ikon',
                            'Karena warna memperlambat rendering CSS',
                            'Supaya semua tombol berwarna abu-abu',
                        ],
                        'correct' => 1,
                        'explanation' => 'Prinsip aksesibilitas mensyaratkan informasi status disertai label teks atau ikon pendukung, bukan warna semata.',
                    ],
                    [
                        'question' => 'Berapa kisaran panjang baris (line length) yang umumnya nyaman dibaca untuk teks paragraf UI?',
                        'options' => [
                            '15–20 karakter',
                            '50–75 karakter',
                            '140–180 karakter',
                            'Selalu memenuhi 100% lebar layar monitor',
                        ],
                        'correct' => 1,
                        'explanation' => 'Panjang baris di bawah ~80 karakter membantu mata berpindah antarbaris dengan nyaman tanpa mudah kehilangan fokus.',
                    ],
                    [
                        'question' => 'Apa tujuan utama dari focus-visible ring pada elemen interaktif?',
                        'options' => [
                            'Menghias kartu agar terlihat bersinar',
                            'Menunjukkan elemen yang sedang aktif saat pengguna menavigasi dengan keyboard',
                            'Menggantikan label pada input form',
                            'Menonaktifkan tombol di perangkat mobile',
                        ],
                        'correct' => 1,
                        'explanation' => 'Indikator fokus yang jelas wajib ada untuk pengguna navigasi keyboard dan teknologi bantu.',
                    ],
                ],
            ],
            [
                'slug' => 'logika-query-sql-dasar',
                'title' => 'Logika Query SQL & Agregasi Data',
                'category' => 'Data & Analitik',
                'difficulty' => 'Pemula',
                'questions_count' => 3,
                'duration' => '5 menit',
                'description' => 'Latihan membaca relasi tabel, pengelompokan data, dan penyaringan hasil kueri.',
                'questions' => [
                    [
                        'question' => 'Klausa SQL manakah yang digunakan untuk mengelompokkan baris sebelum menghitung SUM atau COUNT?',
                        'options' => [
                            'ORDER BY',
                            'GROUP BY',
                            'LIMIT',
                            'DISTINCT',
                        ],
                        'correct' => 1,
                        'explanation' => 'GROUP BY mengelompokkan baris berdasarkan kolom tertentu agar fungsi agregasi bekerja per kelompok.',
                    ],
                    [
                        'question' => 'Apa perbedaan utama antara WHERE dan HAVING dalam SQL?',
                        'options' => [
                            'WHERE menyaring baris sebelum agregasi, sedangkan HAVING menyaring hasil setelah GROUP BY',
                            'HAVING hanya berjalan di tabel tanpa primary key',
                            'WHERE hanya untuk angka, HAVING hanya untuk teks',
                            'Tidak ada perbedaan sama sekali',
                        ],
                        'correct' => 0,
                        'explanation' => 'WHERE memfilter baris mentah, sedangkan HAVING memfilter kelompok hasil agregasi.',
                    ],
                    [
                        'question' => 'Untuk menghindari masalah N+1 query di Eloquent saat mengambil daftar kelas beserta mentornya, teknik apa yang digunakan?',
                        'options' => [
                            'Lazy loading di dalam loop Blade',
                            'Eager loading menggunakan with()',
                            'Menghapus relasi foreign key',
                            'Menyimpan seluruh data di cookie',
                        ],
                        'correct' => 1,
                        'explanation' => 'Eager loading (`with()`) mengambil data relasi dalam kueri terpisah yang efisien sebelum loop.',
                    ],
                ],
            ],
        ];
    }

    public static function blogArticles(): array
    {
        return [
            [
                'slug' => 'memilih-belajar-satuan-dibanding-langganan',
                'title' => 'Mengapa Belajar per Kelas Lebih Efektif daripada Menumpuk Langganan',
                'category' => 'Strategi Belajar',
                'reading_time' => '4 menit baca',
                'author' => 'Tim Redaksi Learnix',
                'published_label' => 'Artikel Demo',
                'excerpt' => 'Membeli kelas sesuai kebutuhan spesifik membantu peserta menyelesaikan materi hingga tuntas tanpa tekanan waktu langganan bulanan.',
                'image' => 'images/course-dev.jpg',
                'image_alt' => 'Ruang kerja tenang dengan laptop untuk membaca panduan belajar',
                'body' => [
                    'Banyak pembelajar mendaftar paket langganan bulanan dengan niat menyelesaikan lima hingga sepuluh kelas sekaligus. Pada praktiknya, kesibukan kerja membuat sebagian besar materi tidak sempat dibuka.',
                    'Dengan model pembelian satuan per kelas atau per produk digital, Anda memilih satu topik yang paling berdampak pada pekerjaan atau proyek saat ini. Fokus belajar menjadi lebih terarah dari modul pertama hingga selesai.',
                    'Selain itu, produk digital pendukung seperti workbook atau checklist dapat langsung digunakan sebagai alat bantu kerja harian tanpa harus menunggu seluruh silabus video selesai ditonton.',
                ],
            ],
            [
                'slug' => 'merancang-kurikulum-video-dan-teks-yang-nyaman',
                'title' => 'Panduan Ringkas Menyusun Kurikulum Kelas Video & Bacaan untuk Mentor',
                'category' => 'Untuk Mentor',
                'reading_time' => '5 menit baca',
                'author' => 'Tim Redaksi Learnix',
                'published_label' => 'Artikel Demo',
                'excerpt' => 'Kombinasi video berdurasi ringkas, ringkasan teks, dan kuis singkat membantu peserta memahami konsep lebih cepat.',
                'image' => 'images/course-design.svg',
                'image_alt' => 'Ilustrasi penyusunan struktur modul dan antarmuka materi',
                'body' => [
                    'Pelajaran yang baik tidak selalu harus berdurasi satu jam penuh. Membagi satu topik besar menjadi pelajaran 10–18 menit membuat peserta lebih mudah menandai progres dan mengulang bagian tertentu.',
                    'Sertakan materi teks atau file ringkasan di akhir bagian agar peserta dapat mencari ulang perintah atau konsep penting tanpa harus memutar ulang seluruh video.',
                    'Tambahkan kuis evaluasi singkat setelah topik inti selesai dibahas untuk membantu peserta memverifikasi pemahamannya secara mandiri.',
                ],
            ],
            [
                'slug' => 'mengenal-produk-digital-untuk-alur-kerja',
                'title' => 'Kapan Sebaiknya Memilih Template & Ebook Dibanding Kelas Video?',
                'category' => 'Produk Digital',
                'reading_time' => '3 menit baca',
                'author' => 'Tim Redaksi Learnix',
                'published_label' => 'Artikel Demo',
                'excerpt' => 'Memahami perbedaan kebutuhan antara mempelajari konsep baru dan mempercepat eksekusi kerja dengan aset digital siap pakai.',
                'image' => 'images/course-data.svg',
                'image_alt' => 'Ilustrasi produk digital berupa spreadsheet dan grafik analitik',
                'body' => [
                    'Jika Anda ingin memahami cara kerja suatu sistem dari dasar—misalnya arsitektur Laravel atau pemodelan SQL—kelas terstruktur adalah pilihan paling tepat.',
                    'Namun jika Anda sudah memahami konsepnya dan membutuhkan kerangka kerja siap pakai seperti workbook arus kas atau checklist audit, produk digital langsung memangkas waktu persiapan awal.',
                ],
            ],
        ];
    }

    public static function learnerStories(): array
    {
        return [
            [
                'quote' => 'Materi disusun per modul yang jelas. Saya bisa langsung menerapkan struktur Blade dan validasi ke proyek kerja tanpa harus menebak-nebak urutan belajarnya.',
                'name' => 'Bagus Santoso',
                'role' => 'Peserta Kelas Web Development (Contoh Demo)',
                'course' => 'Laravel 13 Monolith',
            ],
            [
                'quote' => 'Selain kelas video, template worksheet-nya sangat membantu. Saya tidak perlu membuat format arus kas dari nol setiap kali memulai proyek baru.',
                'name' => 'Dewi Anggraini',
                'role' => 'Peserta Produk Digital (Contoh Demo)',
                'course' => 'Workbook Keuangan Kreator',
            ],
            [
                'quote' => 'Kuis gratisnya membantu saya mengukur bagian mana yang masih lemah sebelum memutuskan mengambil kelas yang lebih mendalam.',
                'name' => 'Fajar Nugroho',
                'role' => 'Peserta Kuis Publik (Contoh Demo)',
                'course' => 'Fundamental Hirarki Visual',
            ],
        ];
    }

    public static function faqs(): array
    {
        return [
            [
                'question' => 'Apakah saya harus berlangganan bulanan untuk belajar di Learnix?',
                'answer' => 'Tidak. Learnix menggunakan model pembelian per kelas atau per produk digital. Anda hanya membayar materi yang benar-benar ingin Anda pelajari atau miliki.',
            ],
            [
                'question' => 'Bagaimana akses materi setelah membeli kelas atau produk digital?',
                'answer' => 'Setelah pembayaran terkonfirmasi, kelas langsung tersedia di dashboard Pembeli dengan akses belajar seumur hidup (kecuali dinyatakan lain pada kelas tertentu), dan produk digital dapat langsung diunduh.',
            ],
            [
                'question' => 'Apakah kuis gratis bisa dikerjakan tanpa membuat akun?',
                'answer' => 'Ya. Kuis gratis publik dapat diakses langsung oleh pengunjung. Jika Anda masuk ke akun, riwayat hasil kuis juga dapat disimpan di dashboard Anda.',
            ],
            [
                'question' => 'Bagaimana cara bergabung sebagai mentor di Learnix?',
                'answer' => 'Anda dapat mendaftar akun dan mengajukan materi kelas atau produk digital melalui dashboard Mentor. Setiap konten akan melalui peninjauan kualitas sebelum dipublikasikan.',
            ],
        ];
    }
}
