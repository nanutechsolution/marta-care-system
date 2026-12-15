<x-filament-panels::page>
    <form wire:submit="simpanPengaturan">
        {{ $this->form }}

        <div class="mt-4">
            <x-filament::button type="submit" icon="heroicon-o-check">
                Simpan Pengaturan
            </x-filament::button>
            <p class="mt-3 text-sm text-gray-500 dark:text-gray-400">
                Perubahan langsung tampil di halaman Kontak website publik. Pastikan data sudah terkonfirmasi pengurus sebelum disimpan.
            </p>
        </div>
    </form>
</x-filament-panels::page>
