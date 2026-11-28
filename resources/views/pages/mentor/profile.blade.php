<x-layouts.mentor title="Profil Mentor — Learnix" heading="Profil &amp; Pengaturan Mentor">
    <div
        x-data="{
            name: @js($profile['name']),
            expertise: @js($profile['expertise']),
            bio: @js($profile['bio']),
            saved: false
        }"
        class="max-w-2xl rounded-2xl border border-border bg-surface p-6 sm:p-8"
    >
        <h2 class="text-lg font-bold text-ink">Profil Publik Mentor</h2>
        <p class="mt-1 text-sm text-slate-600">Informasi ini akan ditampilkan pada halaman direktori mentor dan halaman detail kelas Anda.</p>

        <div x-show="saved" x-cloak class="mt-5">
            <x-ui.alert tone="info" title="Simulasi Simpan Profil (UI-First)">
                Perubahan profil mentor divalidasi secara antarmuka.
            </x-ui.alert>
        </div>

        <form @submit.prevent="saved = true" class="mt-6 space-y-4">
            <div>
                <label for="mp-name" class="block text-sm font-semibold text-ink">Nama Mentor</label>
                <input id="mp-name" type="text" x-model="name" required class="mt-1.5 w-full rounded-[10px] border border-border bg-warm/50 px-3.5 py-2.5 text-sm text-ink">
            </div>
            <div>
                <label for="mp-expertise" class="block text-sm font-semibold text-ink">Keahlian Utama</label>
                <input id="mp-expertise" type="text" x-model="expertise" required class="mt-1.5 w-full rounded-[10px] border border-border bg-warm/50 px-3.5 py-2.5 text-sm text-ink">
            </div>
            <div>
                <label for="mp-bio" class="block text-sm font-semibold text-ink">Biografi Singkat</label>
                <textarea id="mp-bio" rows="3" x-model="bio" class="mt-1.5 w-full rounded-[10px] border border-border bg-warm/50 px-3.5 py-2.5 text-sm text-ink"></textarea>
            </div>
            <x-ui.button type="submit" variant="primary">Simpan Profil Mentor</x-ui.button>
        </form>
    </div>
</x-layouts.mentor>
