<x-layouts.mentor title="Quiz Builder — Dashboard Mentor Learnix" heading="Quiz Builder">
    <div
        x-data="{
            quizTitle: 'Kuis Evaluasi: Otorisasi & Policy Laravel',
            quizDesc: 'Evaluasi pemahaman peserta terhadap Policy, Gate, dan Form Request.',
            passingScore: 70,
            maxAttempts: 3,
            previewOpen: false,
            questions: [
                {
                    text: 'Di mana pemeriksaan otorisasi akses kelas sebaiknya dilakukan?',
                    type: 'single',
                    options: ['Hanya di Blade view', 'Di Policy / Middleware sisi server', 'Di CSS'],
                    correct: 1,
                    explanation: 'Otorisasi wajib diperiksa di sisi server menggunakan Policy atau Gate.'
                }
            ],
            notice: '',
            addQuestion() {
                this.questions.push({
                    text: 'Pertanyaan baru...',
                    type: 'single',
                    options: ['Pilihan A', 'Pilihan B', 'Pilihan C'],
                    correct: 0,
                    explanation: ''
                });
            },
            setType(idx, type) {
                this.questions[idx].type = type;
                if (type === 'boolean') {
                    this.questions[idx].options = ['Benar', 'Salah'];
                    this.questions[idx].correct = 0;
                } else if (this.questions[idx].options.length < 3) {
                    this.questions[idx].options = ['Pilihan A', 'Pilihan B', 'Pilihan C'];
                }
            },
            removeQuestion(idx) {
                if (this.questions.length > 1) {
                    this.questions.splice(idx, 1);
                }
            }
        }"
        class="space-y-6"
    >
        <div x-show="notice !== ''" x-cloak>
            <x-ui.alert tone="info" title="Simulasi Quiz Builder (UI-First)">
                <span x-text="notice"></span>
            </x-ui.alert>
        </div>

        <div class="rounded-2xl border border-border bg-surface p-6 space-y-4">
            <h2 class="text-base font-bold text-ink">Pengaturan Kuis</h2>
            <div class="grid gap-4 sm:grid-cols-4">
                <div class="sm:col-span-2">
                    <label for="mq-title" class="block text-xs font-semibold text-ink mb-1">Judul Kuis</label>
                    <input id="mq-title" type="text" x-model="quizTitle" class="w-full rounded-[10px] border border-border bg-warm/50 px-3.5 py-2 text-sm text-ink">
                </div>
                <div>
                    <label for="mq-pass" class="block text-xs font-semibold text-ink mb-1">Nilai Lulus (%)</label>
                    <input id="mq-pass" type="number" x-model.number="passingScore" min="0" max="100" class="w-full rounded-[10px] border border-border bg-warm/50 px-3.5 py-2 text-sm text-ink">
                </div>
                <div>
                    <label for="mq-attempts" class="block text-xs font-semibold text-ink mb-1">Maks. Percobaan</label>
                    <input id="mq-attempts" type="number" x-model.number="maxAttempts" min="1" max="10" class="w-full rounded-[10px] border border-border bg-warm/50 px-3.5 py-2 text-sm text-ink">
                </div>
            </div>
            <div>
                <label for="mq-desc" class="block text-xs font-semibold text-ink mb-1">Deskripsi Kuis</label>
                <textarea id="mq-desc" rows="2" x-model="quizDesc" class="w-full rounded-[10px] border border-border bg-warm/50 px-3.5 py-2 text-sm text-ink"></textarea>
            </div>
        </div>

        <div class="flex items-center justify-between">
            <h2 class="text-base font-bold text-ink">Daftar Pertanyaan (<span x-text="questions.length"></span>)</h2>
            <x-ui.button type="button" @click="addQuestion()" variant="outline" size="sm">+ Tambah Pertanyaan</x-ui.button>
        </div>

        <template x-for="(q, qIdx) in questions" :key="qIdx">
            <div class="rounded-2xl border border-border bg-surface p-6 space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <span class="text-xs font-bold text-teal-700" x-text="'Pertanyaan ' + (qIdx + 1)"></span>
                    <div class="flex items-center gap-3">
                        <select :value="q.type" @change="setType(qIdx, $event.target.value)" aria-label="Tipe pertanyaan" class="rounded-lg border border-border bg-warm px-2.5 py-1 text-xs text-ink">
                            <option value="single">Pilihan Tunggal</option>
                            <option value="boolean">Benar / Salah</option>
                        </select>
                        <button type="button" @click="removeQuestion(qIdx)" class="text-xs font-semibold text-error hover:underline cursor-pointer">Hapus</button>
                    </div>
                </div>

                <input type="text" x-model="q.text" aria-label="Teks pertanyaan" class="w-full rounded-[10px] border border-border bg-warm/50 px-3.5 py-2 text-sm font-semibold text-ink">

                <div class="space-y-2">
                    <template x-for="(opt, oIdx) in q.options" :key="oIdx">
                        <div class="flex items-center gap-2.5">
                            <input type="radio" :name="'correct-' + qIdx" :checked="q.correct === oIdx" @change="q.correct = oIdx" class="accent-teal-600" aria-label="Tandai jawaban benar">
                            <input type="text" x-model="q.options[oIdx]" aria-label="Pilihan jawaban" class="flex-1 rounded-lg border border-border bg-warm/40 px-3 py-1.5 text-sm text-ink">
                        </div>
                    </template>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-ink mb-1">Penjelasan Jawaban</label>
                    <input type="text" x-model="q.explanation" placeholder="Penjelasan singkat setelah peserta menjawab..." class="w-full rounded-lg border border-border bg-warm/40 px-3 py-1.5 text-xs text-ink">
                </div>
            </div>
        </template>

        <div class="flex flex-wrap justify-end gap-3">
            <x-ui.button type="button" @click="previewOpen = true" variant="outline">
                Pratinjau Kuis
            </x-ui.button>
            <x-ui.button type="button" @click="notice = 'Struktur kuis (' + questions.length + ' soal) tervalidasi di UI. Penyimpanan ke database akan aktif pada fase backend.'" variant="primary">
                Simpan Kuis (UI Demo)
            </x-ui.button>
        </div>

        <div x-show="previewOpen" x-cloak role="dialog" aria-modal="true" class="fixed inset-0 z-50 flex items-center justify-center bg-navy-950/70 p-4">
            <div @click.outside="previewOpen = false" class="w-full max-w-lg rounded-2xl border border-border bg-surface p-6 shadow-xl space-y-4">
                <x-ui.badge tone="teal">Pratinjau Kuis</x-ui.badge>
                <h3 class="text-lg font-bold text-ink" x-text="quizTitle"></h3>
                <p class="text-xs text-slate-600" x-text="quizDesc"></p>
                <p class="text-xs font-semibold text-ink" x-text="questions.length + ' soal • Nilai lulus ' + passingScore + '% • Maks. ' + maxAttempts + 'x percobaan'"></p>
                <div class="flex justify-end pt-2">
                    <x-ui.button type="button" @click="previewOpen = false" variant="outline" size="sm">Tutup</x-ui.button>
                </div>
            </div>
        </div>
    </div>
</x-layouts.mentor>
