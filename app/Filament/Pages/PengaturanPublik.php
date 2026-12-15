<?php

namespace App\Filament\Pages;

use App\Models\Setting;
use Filament\Actions\Action;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class PengaturanPublik extends Page implements HasForms
{
    use InteractsWithForms;

    protected string $view = 'filament.pages.pengaturan-publik';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected static \UnitEnum|string|null $navigationGroup = 'Konten Publik';

    protected static ?string $title = 'Pengaturan Publik';

    protected static ?int $navigationSort = 90;

    /**
     * @var array<string, mixed>|null
     */
    public ?array $data = null;

    /**
     * @var array<int, string>
     */
    public array $keys = [
        'contact_address',
        'contact_email',
        'contact_phone',
        'donation_info',
    ];

    public static function canAccess(): bool
    {
        return auth()->user()?->hasAnyRole(['super_admin', 'sekretaris', 'pengelola_publikasi']) ?? false;
    }

    public function mount(): void
    {
        $values = [];
        foreach ($this->keys as $key) {
            $value = Setting::getValue($key);
            $values[$key] = is_array($value) ? ($value['value'] ?? '') : (string) ($value ?? '');
        }

        $this->form->fill($values);
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->statePath('data')
            ->components([
                Section::make('Informasi Kontak Tampil di Website')
                    ->description('Isi hanya dengan data resmi yang telah dikonfirmasi pengurus. Kosongkan bila belum terkonfirmasi — website akan menampilkan keterangan menunggu konfirmasi.')
                    ->schema([
                        Textarea::make('contact_address')->label('Alamat Resmi Yayasan')->rows(2),
                        TextInput::make('contact_email')->label('Email Resmi')->email(),
                        TextInput::make('contact_phone')->label('Telepon / WhatsApp Resmi'),
                        Textarea::make('donation_info')->label('Informasi Donasi untuk Publik')->rows(3)
                            ->helperText('Contoh: instruksi transfer resmi yayasan. Kosongkan bila belum ditetapkan.'),
                    ])
                    ->columns(1),
            ]);
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('simpan')
                ->label('Simpan Pengaturan')
                ->icon('heroicon-o-check')
                ->action('simpanPengaturan'),
        ];
    }

    public function simpanPengaturan(): void
    {
        $data = $this->form->getState();

        foreach ($this->keys as $key) {
            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => ['value' => $data[$key] ?? null]],
            );
        }

        Notification::make()->title('Pengaturan publik tersimpan')->success()->send();
    }
}
