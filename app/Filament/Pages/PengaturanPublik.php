<?php

namespace App\Filament\Pages;

use App\Models\Setting;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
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
     * Kunci teks yang dikelola halaman ini (logo ditangani khusus).
     *
     * @var array<int, string>
     */
    public array $keys = [
        'org_name',
        'org_tagline',
        'org_vision',
        'org_mission',
        'org_history',
        'org_established',
        'home_headline',
        'home_subheadline',
        'contact_address',
        'contact_email',
        'contact_phone',
        'contact_hours',
        'contact_latitude',
        'contact_longitude',
        'donation_info',
        'social_instagram',
        'social_facebook',
        'social_youtube',
        'social_tiktok',
        'social_x',
    ];

    public static function canAccess(): bool
    {
        return auth()->user()?->hasAnyRole(['super_admin', 'sekretaris', 'pengelola_publikasi']) ?? false;
    }

    public function mount(): void
    {
        $values = [];
        foreach ($this->keys as $key) {
            $values[$key] = Setting::getString($key, '') ?? '';
        }
        $values['org_logo'] = Setting::getString('org_logo');

        $this->form->fill($values);
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->statePath('data')
            ->components([
                Section::make('Profil Organisasi')
                    ->description('Tampil di halaman Profil website publik bila halaman CMS Profil tidak diisi. Isi hanya data resmi terkonfirmasi.')
                    ->schema([
                        TextInput::make('org_name')->label('Nama Resmi Yayasan')->helperText('Contoh: Yayasan Marta Peduli Sumba.'),
                        TextInput::make('org_tagline')->label('Tagline Header')->helperText('Tampil kecil di bawah nama yayasan pada header website. Contoh: Bersama Peduli, Bersama Membangun.'),
                        FileUpload::make('org_logo')->label('Logo Yayasan')->image()->disk('public')->directory('settings')->maxSize(2048)->helperText('Logo tampil di header website. Kosongkan untuk memakai inisial default.'),
                        Textarea::make('org_vision')->label('Visi')->rows(3),
                        Textarea::make('org_mission')->label('Misi')->rows(4),
                        Textarea::make('org_history')->label('Sejarah Singkat')->rows(5),
                        TextInput::make('org_established')->label('Tahun Berdiri / Dasar Hukum Singkat')->helperText('Contoh: Berdiri 2015 — sesuai akta.'),
                    ])
                    ->columns(1),
                Section::make('Beranda Website')
                    ->schema([
                        TextInput::make('home_headline')->label('Judul Utama Beranda')->helperText('Kosongkan untuk memakai teks default.'),
                        Textarea::make('home_subheadline')->label('Paragraf Pembuka Beranda')->rows(3),
                    ])
                    ->columns(1),
                Section::make('Informasi Kontak & Donasi')
                    ->description('Tampil di halaman Kontak website publik.')
                    ->schema([
                        Textarea::make('contact_address')->label('Alamat Resmi Yayasan')->rows(2),
                        TextInput::make('contact_email')->label('Email Resmi')->email(),
                        TextInput::make('contact_phone')->label('Telepon / WhatsApp Resmi'),
                        TextInput::make('contact_hours')->label('Jam Operasional')->helperText('Tampil di topbar header. Contoh: Senin - Sabtu, 08.00 - 16.00 WITA. Kosongkan bila belum ditetapkan.'),
                        Textarea::make('donation_info')->label('Informasi Donasi untuk Publik')->rows(3)
                            ->helperText('Contoh: instruksi transfer resmi yayasan. Kosongkan bila belum ditetapkan.'),
                        TextInput::make('contact_latitude')->label('Lintang Kantor (Peta Kontak)')->numeric()->step(0.0000001)->helperText('Contoh: -9.4046000. Kosongkan untuk memakai titik tengah Tambolaka.'),
                        TextInput::make('contact_longitude')->label('Bujur Kantor (Peta Kontak)')->numeric()->step(0.0000001)->helperText('Contoh: 119.2570000.'),
                    ])
                    ->columns(1),
                Section::make('Sosial Media Resmi')
                    ->description('Tautan tampil sebagai ikon di footer website dan kartu kontak. Isi URL lengkap; kosongkan bila belum ada akun resmi.')
                    ->schema([
                        TextInput::make('social_instagram')->label('Instagram')->url()->placeholder('https://instagram.com/nama.yayasan'),
                        TextInput::make('social_facebook')->label('Facebook')->url()->placeholder('https://facebook.com/namayayasan'),
                        TextInput::make('social_youtube')->label('YouTube')->url()->placeholder('https://youtube.com/@namayayasan'),
                        TextInput::make('social_tiktok')->label('TikTok')->url()->placeholder('https://tiktok.com/@namayayasan'),
                        TextInput::make('social_x')->label('X (Twitter)')->url()->placeholder('https://x.com/namayayasan'),
                    ])
                    ->columns(2),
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

        $logo = $data['org_logo'] ?? null;
        if (is_array($logo)) {
            $logo = array_values($logo)[0] ?? null;
        }
        Setting::updateOrCreate(
            ['key' => 'org_logo'],
            ['value' => ['value' => $logo]],
        );

        Notification::make()->title('Pengaturan publik tersimpan')->success()->send();
    }
}
