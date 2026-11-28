<footer class="border-t border-navy-800 bg-navy-950 text-slate-300">
    <div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
        <div class="grid gap-10 sm:grid-cols-2 lg:grid-cols-12">
            <div class="lg:col-span-4">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5 text-white">
                    <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-teal-600 text-white">
                        <svg class="h-4.5 w-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H19a1 1 0 0 1 1 1v18a1 1 0 0 1-1 1H6.5a1 1 0 0 1 0-5H20" />
                        </svg>
                    </span>
                    <span class="text-lg font-bold tracking-tight">Learnix</span>
                </a>
                <p class="mt-4 max-w-xs text-sm leading-relaxed text-slate-300">
                    Platform pembelajaran online dan marketplace produk digital. Beli kelas atau materi praktis secara satuan tanpa biaya langganan wajib.
                </p>
            </div>

            <div class="lg:col-span-2">
                <h3 class="text-sm font-semibold text-white">Belajar</h3>
                <ul class="mt-4 space-y-2.5 text-sm">
                    <li><a href="{{ route('courses.index') }}" class="hover:text-teal-400 transition-colors">Katalog Kelas</a></li>
                    <li><a href="{{ route('products.index') }}" class="hover:text-teal-400 transition-colors">Produk Digital</a></li>
                    <li><a href="{{ route('quizzes.index') }}" class="hover:text-teal-400 transition-colors">Kuis Gratis</a></li>
                    <li><a href="{{ route('mentors.index') }}" class="hover:text-teal-400 transition-colors">Daftar Mentor</a></li>
                </ul>
            </div>

            <div class="lg:col-span-2">
                <h3 class="text-sm font-semibold text-white">Platform</h3>
                <ul class="mt-4 space-y-2.5 text-sm">
                    <li><a href="{{ route('about') }}" class="hover:text-teal-400 transition-colors">Tentang Kami</a></li>
                    <li><a href="{{ route('blog.index') }}" class="hover:text-teal-400 transition-colors">Blog & Artikel</a></li>
                    <li><a href="{{ route('contact') }}" class="hover:text-teal-400 transition-colors">Kontak</a></li>
                    <li><a href="{{ route('home') }}#faq" class="hover:text-teal-400 transition-colors">Pertanyaan Umum</a></li>
                </ul>
            </div>

            <div class="lg:col-span-2">
                <h3 class="text-sm font-semibold text-white">Untuk Mentor</h3>
                <ul class="mt-4 space-y-2.5 text-sm">
                    <li><a href="{{ route('register') }}" class="hover:text-teal-400 transition-colors">Daftar Sebagai Mentor</a></li>
                    <li><a href="{{ route('login') }}" class="hover:text-teal-400 transition-colors">Masuk Akun</a></li>
                    <li><a href="{{ route('about') }}" class="hover:text-teal-400 transition-colors">Skema Komisi Transparan</a></li>
                </ul>
            </div>

            <div class="lg:col-span-2">
                <h3 class="text-sm font-semibold text-white">Legal</h3>
                <ul class="mt-4 space-y-2.5 text-sm">
                    <li><a href="{{ route('terms') }}" class="hover:text-teal-400 transition-colors">Syarat & Ketentuan</a></li>
                    <li><a href="{{ route('privacy') }}" class="hover:text-teal-400 transition-colors">Kebijakan Privasi</a></li>
                </ul>
            </div>
        </div>

        <div class="mt-12 flex flex-col items-start justify-between gap-4 border-t border-white/10 pt-8 text-xs text-slate-400 sm:flex-row sm:items-center">
            <p>&copy; {{ date('Y') }} Learnix. Seluruh hak cipta dilindungi.</p>
            <p>Antarmuka tahap UI-first dengan data demo lokal.</p>
        </div>
    </div>
</footer>
