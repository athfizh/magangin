<x-filament-panels::page>
    <div class="space-y-6">
        {{-- Deskripsi halaman --}}
        <div
            class="p-4 rounded-xl bg-warning-50 dark:bg-warning-950/20 border border-warning-200 dark:border-warning-800">
            <div class="flex items-start gap-3">
                <x-heroicon-o-exclamation-triangle
                    class="w-5 h-5 text-warning-600 dark:text-warning-400 mt-0.5 shrink-0" />
                <div class="text-sm text-warning-800 dark:text-warning-200">
                    <p class="font-semibold">Perhatian</p>
                    <p>Halaman ini digunakan untuk me-reset password akun dosen. Password akan di-reset menjadi
                        <strong>NIP dosen</strong> yang bersangkutan. Pastikan untuk menginformasikan dosen agar segera
                        mengganti password setelah login.
                    </p>
                </div>
            </div>
        </div>

        {{-- Tabel dosen --}}
        {{ $this->table }}
    </div>
</x-filament-panels::page>