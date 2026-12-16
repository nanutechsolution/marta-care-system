<?php

namespace Database\Seeders;

use App\Models\Account;
use App\Models\AccountingPeriod;
use App\Models\Activity;
use App\Models\ActivityAssignment;
use App\Models\ActivityParticipant;
use App\Models\AssistanceCategory;
use App\Models\AssistanceItem;
use App\Models\Beneficiary;
use App\Models\Budget;
use App\Models\CmsPage;
use App\Models\Contribution;
use App\Models\Cooperation;
use App\Models\Distribution;
use App\Models\District;
use App\Models\Division;
use App\Models\Document;
use App\Models\Donor;
use App\Models\Employee;
use App\Models\Finding;
use App\Models\FindingFollowup;
use App\Models\FiscalYear;
use App\Models\Fund;
use App\Models\Gallery;
use App\Models\GalleryItem;
use App\Models\JournalEntry;
use App\Models\MonitoringPlan;
use App\Models\MonitoringVisit;
use App\Models\Partner;
use App\Models\Position;
use App\Models\Post;
use App\Models\Program;
use App\Models\ProgramCategory;
use App\Models\ProgramIndicator;
use App\Models\Province;
use App\Models\Regency;
use App\Models\Setting;
use App\Models\StockMovement;
use App\Models\User;
use App\Models\Village;
use App\Models\Volunteer;
use App\Models\Warehouse;
use App\Services\Accounting\JournalService;
use App\Services\Inventory\DistributionService;
use App\Services\Inventory\StockService;
use App\Services\Programs\ProgramApprovalService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

/**
 * DATA DEMO — hanya untuk pengembangan & pratinjau tampilan (browser).
 * JANGAN dijalankan di database produksi. Nama orang dalam seeder ini fiktif.
 * Jalankan: php artisan migrate:fresh --seed && php artisan db:seed --class=DemoSeeder
 */
class DemoSeeder extends Seeder
{
    public function run(): void
    {
        if (Setting::getString('demo_seeded_v1') === '1') {
            $this->command?->warn('DemoSeeder sudah pernah dijalankan (demo_seeded_v1=1) — dilewati.');

            return;
        }

        $this->seedSettings();
        $geo = $this->seedGeography();
        [$divisions, $employees] = $this->seedOrganization();
        $programs = $this->seedPrograms($employees);
        $beneficiaries = $this->seedBeneficiaries($geo['villages']);
        $this->seedActivities($programs, $employees, $beneficiaries, $geo['villages']);
        $stock = $this->seedInventory();
        $this->seedDistributions($programs, $beneficiaries, $stock);
        $this->seedPartnersAndDonors($programs);
        $this->seedAccounting($programs);
        $this->seedMonitoring($programs, $employees, $geo['villages']);
        $this->seedDocuments();
        $this->seedCms($programs);

        Setting::updateOrCreate(['key' => 'demo_seeded_v1'], ['value' => ['value' => '1']]);

        $this->command?->info('DemoSeeder selesai. Akun demo: bendahara@demo.test / petugas@demo.test (password: Demo#2026)');
    }

    private function set(string $key, string $value): void
    {
        Setting::updateOrCreate(['key' => $key], ['value' => ['value' => $value]]);
    }

    private function seedSettings(): void
    {
        $this->set('org_name', 'Yayasan Marta Peduli Sumba');
        $this->set('org_established', 'Berdiri tahun 2015 · Terdaftar sebagai yayasan berbadan hukum');
        $this->set('org_vision', 'Masyarakat Sumba Barat Daya yang sehat, terdidik, dan berdaya — dengan setiap keluarga memiliki akses pada layanan dasar dan kesempatan untuk bertumbuh.');
        $this->set('org_mission', "1. Mendampingi keluarga dan anak melalui layanan kesehatan dasar serta gizi.\n2. Membuka akses pendidikan dan beasiswa bagi anak-anak di desa terpencil.\n3. Memperkuat kemandirian ekonomi keluarga melalui pendampingan dan pelatihan.\n4. Hadir secara konsisten di lapangan dengan data yang dapat dipertanggungjawabkan.");
        $this->set('org_history', 'Yayasan Marta Peduli Sumba dirintis oleh sekelompok warga yang prihatin terhadap jauhnya akses layanan kesehatan dan pendidikan di wilayah barat Pulau Sumba. Sejak 2015, yayasan memulai pendampingan dari satu desa, lalu bertumbuh ke belasan desa melalui kemitraan dengan pemerintah desa, gereja, sekolah, dan para donatur. Setiap program dijalankan bersama masyarakat: warga menjadi kader, guru pendamping, dan pengelola kelompok — bukan sekadar penerima.');
        $this->set('home_headline', 'Bersama membangun Sumba Barat Daya, satu keluarga pada satu waktu.');
        $this->set('home_subheadline', 'Kami mendampingi ibu dan anak, membuka akses pendidikan, serta memperkuat kemandirian keluarga di desa-desa Sumba Barat Daya — dengan keterbukaan penuh atas setiap program dan dana yang dipercayakan.');
        $this->set('contact_address', 'Jl. Merdeka Raya No. 12, Tambolaka, Kabupaten Sumba Barat Daya, Nusa Tenggara Timur 87154');
        $this->set('contact_email', 'info@martapedulisumba.org');
        $this->set('contact_phone', '+62 812-3456-7890');
        $this->set('org_tagline', 'Bersama Peduli, Bersama Membangun');
        $this->set('contact_hours', 'Senin - Sabtu, 08.00 - 16.00 WITA');
        $this->set('contact_latitude', '-9.4046000');
        $this->set('contact_longitude', '119.2570000');
        $this->set('social_instagram', 'https://instagram.com/yayasanmartapedulisumba');
        $this->set('social_facebook', 'https://facebook.com/yayasanmartapedulisumba');
        $this->set('social_youtube', 'https://youtube.com/@yayasanmartapedulisumba');
        $this->set('social_tiktok', 'https://tiktok.com/@yayasanmartapedulisumba');
        $this->set('social_x', 'https://x.com/yayasanmartapeduli');
        $this->set('donation_info', 'Rekening resmi yayasan: Bank BRI Cabang Tambolaka — 0000-01-000000-00-0 a.n. Yayasan Marta Peduli Sumba. Setiap donasi dicatat dan dilaporkan pada halaman Transparansi.');
    }

    /**
     * @return array{province: Province, regency: Regency, districts: array<int, District>, villages: array<int, Village>}
     */
    private function seedGeography(): array
    {
        $province = Province::firstOrCreate(['name' => 'Nusa Tenggara Timur']);
        $regency = Regency::firstOrCreate(
            ['name' => 'Sumba Barat Daya', 'province_id' => $province->id],
        );

        $districtNames = [
            'Kodi', 'Kodi Bangedo', 'Kodi Balaghar', 'Loura', 'Kota Tambolaka',
            'Wewewa Barat', 'Wewewa Selatan', 'Wewewa Tengah', 'Wewewa Timur',
        ];
        $villageNames = [
            'Waiwela', 'Hobawawi', 'Tema Tana', 'Kodi Kaka', 'Mboka', 'Raba',
            'Kalembu', 'Panenggo Ede', 'Wano Kasa', 'Bondo Kodi', 'Tara Manu',
            'Hameli Ate', 'Waikabula', 'Loura Bila', 'Papoda', 'Bondo Ate',
            'Wewewa Rindi', 'Loku Ati', 'Mbiru', 'Kabila',
        ];

        $districts = [];
        $villages = [];
        $villageIndex = 0;
        $withCoords = function (Village $village) use (&$villageIndex): Village {
            if ($village->latitude === null) {
                $village->update([
                    'latitude' => number_format(-9.40 + ((($villageIndex * 37) % 70) - 35) / 100, 7),
                    'longitude' => number_format(119.26 + ((($villageIndex * 53) % 70) - 35) / 100, 7),
                ]);
            }
            $villageIndex++;

            return $village->refresh();
        };

        foreach ($districtNames as $i => $name) {
            $district = District::firstOrCreate(['name' => $name, 'regency_id' => $regency->id]);
            $districts[] = $district;
            foreach (array_slice($villageNames, $i * 2, 2) as $vName) {
                $villages[] = $withCoords(Village::firstOrCreate(['name' => $vName, 'district_id' => $district->id]));
            }
            if ($i === 0) {
                $villages[] = $withCoords(Village::firstOrCreate(['name' => 'Bondo Kodi', 'district_id' => $district->id]));
            }
        }

        return compact('province', 'regency', 'districts', 'villages');
    }

    /**
     * @return array{0: array<string, Division>, 1: array<int, Employee>}
     */
    private function seedOrganization(): array
    {
        $bendaharaUser = User::updateOrCreate(
            ['email' => 'bendahara@demo.test'],
            ['name' => 'Maria Ndjukambani (Demo)', 'password' => Hash::make('Demo#2026')],
        );
        if (! $bendaharaUser->hasRole('bendahara')) {
            $bendaharaUser->assignRole('bendahara');
        }
        $petugasUser = User::updateOrCreate(
            ['email' => 'petugas@demo.test'],
            ['name' => 'Yohanis Umbu Hurit (Demo)', 'password' => Hash::make('Demo#2026')],
        );
        if (! $petugasUser->hasRole('petugas_lapangan')) {
            $petugasUser->assignRole('petugas_lapangan');
        }

        $divisions = [];
        foreach (['Program', 'Keuangan', 'Administrasi & Umum', 'Monitoring & Evaluasi'] as $name) {
            $divisions[$name] = Division::firstOrCreate(['name' => $name]);
        }

        Position::firstOrCreate(['name' => 'Koordinator Program', 'division_id' => $divisions['Program']->id]);
        Position::firstOrCreate(['name' => 'Staf Lapangan', 'division_id' => $divisions['Program']->id]);
        Position::firstOrCreate(['name' => 'Bendahara', 'division_id' => $divisions['Keuangan']->id]);

        $people = [
            ['Maria Ndjukambani (Demo)', $bendaharaUser->id, 'Keuangan'],
            ['Yohanis Umbu Hurit (Demo)', $petugasUser->id, 'Program'],
            ['Elisabeth Lende (Demo)', null, 'Program'],
            ['Kornelis Kali Kaboro (Demo)', null, 'Monitoring & Evaluasi'],
            ['Adriana Ana (Demo)', null, 'Administrasi & Umum'],
            ['Leonardus Bili (Demo)', null, 'Program'],
            ['Rambu Ani (Demo)', null, 'Program'],
            ['Fransiskus Mbiru (Demo)', null, 'Monitoring & Evaluasi'],
        ];

        $employees = [];
        foreach ($people as [$name, $userId, $division]) {
            $employees[] = Employee::firstOrCreate(
                ['full_name' => $name],
                ['user_id' => $userId, 'division_id' => $divisions[$division]->id, 'employment_status' => 'aktif'],
            );
        }

        foreach (['Sara Tema (Demo)', 'Dominggus Kora (Demo)', 'Yuliana Wano (Demo)', 'Markus Hameli (Demo)', 'Christina Tara (Demo)', 'Petrus Loku (Demo)'] as $name) {
            Volunteer::firstOrCreate(
                ['full_name' => $name],
                ['phone' => '0812-0000-00'.rand(10, 99), 'competencies' => ['Logistik', 'Dokumentasi'], 'status' => 'aktif'],
            );
        }

        return [$divisions, $employees];
    }

    /**
     * @param  array<int, Employee>  $employees
     * @return array<int, Program>
     */
    private function seedPrograms(array $employees): array
    {
        $categories = [];
        foreach (['Kesehatan', 'Pendidikan', 'Air & Sanitasi', 'Ekonomi Keluarga'] as $name) {
            $categories[$name] = ProgramCategory::firstOrCreate(['name' => $name]);
        }

        $defs = [
            ['code' => 'PRG-KIA-2026', 'name' => 'Kesehatan Ibu dan Anak', 'cat' => 'Kesehatan', 'cover' => 'kia', 'funding' => 'Donatur Lembaga Kesehatan', 'indicators' => [['Kelas ibu hamil terselenggara', 48, 'sesi'], ['Balita ditimbang di posyandu mitra', 1200, 'anak']]],
            ['code' => 'PRG-BEA-2026', 'name' => 'Beasiswa Anak Sumba', 'cat' => 'Pendidikan', 'cover' => 'beasiswa', 'funding' => 'Donatur Individu & Alumni', 'indicators' => [['Anak menerima beasiswa', 250, 'anak'], ['Sekolah mitra terlayani', 18, 'sekolah']]],
            ['code' => 'PRG-AIR-2026', 'name' => 'Air Bersih untuk Desa', 'cat' => 'Air & Sanitasi', 'helper' => null, 'cover' => 'air', 'funding' => 'APBD Kabupaten (pendampingan)', 'indicators' => [['Desa mendapat akses air bersih', 6, 'desa'], ['Keluarga terhubung jaringan air', 450, 'keluarga']]],
            ['code' => 'PRG-GIZI-2026', 'name' => 'Gerakan Gizi Balita', 'cat' => 'Kesehatan', 'cover' => 'gizi', 'funding' => 'Dana Terikat Program', 'indicators' => [['Balita mengikuti pemantauan gizi', 800, 'anak'], ['Kader gizi terlatih', 60, 'orang']]],
            ['code' => 'PRG-EKO-2026', 'name' => 'Pemberdayaan Ekonomi Keluarga', 'cat' => 'Ekonomi Keluarga', 'cover' => 'ekonomi', 'funding' => 'Mitra Usaha Sosial', 'indicators' => [['Kelompok usaha terbentuk', 12, 'kelompok'], ['Keluarga peserta pelatihan', 180, 'keluarga']]],
        ];

        $programs = [];
        $approval = app(ProgramApprovalService::class);
        $superAdmin = User::role('super_admin')->first();

        $photoQueries = [
            'kia' => 'mother baby health clinic midwife',
            'beasiswa' => 'indonesia elementary school students',
            'air' => 'clean water pump village children',
            'gizi' => 'children eating healthy food asia',
            'ekonomi' => 'traditional weaving loom textile women',
        ];

        foreach ($defs as $i => $def) {
            $coverPath = $this->realPhoto($def['cover'], $photoQueries[$def['cover']] ?? $def['name'])
                ?? $this->makeCover("demo/programs/{$def['cover']}.png", $i + 2, 1200, 800);
            $program = Program::firstOrCreate(
                ['code' => $def['code']],
                [
                    'program_category_id' => $categories[$def['cat']]->id,
                    'name' => $def['name'],
                    'description' => 'Program pendampingan masyarakat di wilayah kerja Sumba Barat Daya, dijalankan bersama kader desa, sekolah, dan puskesmas mitra hingga akhir 2026.',
                    'cover_path' => $coverPath,
                    'period_start' => '2026-01-01',
                    'period_end' => '2026-12-31',
                    'pic_employee_id' => $employees[$i % count($employees)]->id,
                    'funding_source' => $def['funding'],
                    'status' => Program::STATUS_DRAFT,
                ],
            );
            $program->cover_path = $coverPath;
            $program->save();

            foreach ($def['indicators'] as [$iname, $target, $unit]) {
                ProgramIndicator::firstOrCreate(
                    ['program_id' => $program->id, 'name' => $iname],
                    ['target_value' => $target, 'unit' => $unit, 'type' => 'output'],
                );
            }

            if ($program->status === Program::STATUS_DRAFT) {
                $program->update(['status' => Program::STATUS_PENDING]);
                if ($superAdmin) {
                    $approval->approve($superAdmin, $program);
                }
            }
            if ($program->status === Program::STATUS_APPROVED) {
                $approval->activate($program);
            }
            $programs[] = $program->refresh();
        }

        return $programs;
    }

    /**
     * @param  array<int, Village>  $villages
     * @return array<int, Beneficiary>
     */
    private function seedBeneficiaries(array $villages): array
    {
        $names = [
            'Umbu Hurit', 'Maria Lende', 'Yohanis Bili', 'Elisabeth Ana', 'Kornelis Kale',
            'Adriana Mboka', 'Leonardus Tara', 'Rambu Kora', 'Dominggus Wano', 'Sara Hameli',
            'Petrus Loku', 'Yuliana Mbiru', 'Markus Kabila', 'Christina Raba', 'Fransiskus Tema',
            'Agustina Kodi', 'Benediktus Soba', 'Veronika Ndua', 'Silvester Horo', 'Rosina Dendo',
            'Emmanuel Kura', 'Maria Gadi', 'Yosef Boba', 'Dorothea Lede',
        ];

        $beneficiaries = [];
        foreach ($names as $i => $name) {
            $nik = '532018'.str_pad((string) (1000000000 + $i * 137), 10, '0');
            $beneficiaries[] = Beneficiary::firstOrCreate(
                ['full_name' => $name],
                [
                    'nik_encrypted' => $nik,
                    'birth_date' => '19'.(70 + ($i % 35)).'-0'.(($i % 9) + 1).'-15',
                    'gender' => $i % 2 === 0 ? 'P' : 'L',
                    'village_id' => $villages[$i % count($villages)]->id,
                    'address_detail' => 'Dusun Demo '.($i + 1).', RT 01/RW 02',
                    'household_size' => 3 + ($i % 5),
                    'verification_status' => $i % 3 === 0 ? 'belum_terverifikasi' : 'terverifikasi',
                ],
            );
        }

        return $beneficiaries;
    }

    /**
     * @param  array<int, Program>  $programs
     * @param  array<int, Employee>  $employees
     * @param  array<int, Beneficiary>  $beneficiaries
     * @param  array<int, Village>  $villages
     */
    private function seedActivities(array $programs, array $employees, array $beneficiaries, array $villages): void
    {
        $defs = [
            ['Kelas Ibu Hamil Desa Waiwela', 0, -6, 'selesai'],
            ['Penimbangan Balita Posyandu Kodi', 3, -3, 'selesai'],
            ['Pembagian Beasiswa Semester', 1, 4, 'terjadwal'],
            ['Perbaikan Titik Air Desa Tema', 2, 9, 'terjadwal'],
            ['Pelatihan Kader Gizi', 3, -10, 'selesai'],
            ['Pendampingan Kelompok Usaha Tenun', 4, 14, 'terjadwal'],
        ];

        foreach ($defs as $i => [$name, $programIdx, $dayOffset, $status]) {
            $activity = Activity::firstOrCreate(
                ['name' => $name],
                [
                    'program_id' => $programs[$programIdx]->id,
                    'scheduled_at' => now()->addDays($dayOffset)->setTime(9, 0),
                    'village_id' => $villages[$i % count($villages)]->id,
                    'location_note' => 'Balai desa setempat',
                    'status' => $status,
                ],
            );

            ActivityAssignment::firstOrCreate(
                ['activity_id' => $activity->id, 'employee_id' => $employees[1]->id],
                ['role' => 'Petugas lapangan'],
            );
            ActivityAssignment::firstOrCreate(
                ['activity_id' => $activity->id, 'employee_id' => $employees[2]->id],
                ['role' => 'Koordinator lapangan'],
            );

            foreach (array_slice($beneficiaries, $i * 2, 3) as $beneficiary) {
                ActivityParticipant::firstOrCreate(
                    ['activity_id' => $activity->id, 'beneficiary_id' => $beneficiary->id],
                    ['attendance' => 'hadir'],
                );
            }

            if ($status === 'selesai') {
                $activity->report()->firstOrCreate([], [
                    'summary' => 'Kegiatan berjalan baik dengan partisipasi warga. Dokumentasi dan daftar hadir terlampir dalam arsip kegiatan.',
                    'realization_amount' => 1500000 + $i * 250000,
                    'status' => 'disetujui',
                    'approved_by' => $employees[2]->user_id,
                    'approved_at' => now()->subDays(2),
                ]);
            }
        }
    }

    /**
     * @return array{warehouses: array<int, Warehouse>, items: array<int, AssistanceItem>}
     */
    private function seedInventory(): array
    {
        $category = AssistanceCategory::firstOrCreate(['name' => 'Sembako'], ['unit' => 'paket']);
        $category2 = AssistanceCategory::firstOrCreate(['name' => 'Buku & Alat Sekolah'], ['unit' => 'paket']);

        $warehouses = [
            Warehouse::firstOrCreate(['name' => 'Gudang Tambolaka (Demo)']),
            Warehouse::firstOrCreate(['name' => 'Gudang Kodi (Demo)']),
        ];

        $defs = [
            ['SMB-001', 'Paket Sembako Keluarga', $category, 'paket'],
            ['SMB-002', 'Beras 5 kg', $category, 'karung'],
            ['SMB-003', 'Minyak Goreng 1 L', $category, 'botol'],
            ['SMB-004', 'Susu Balita', $category, 'dus'],
            ['PEN-001', 'Paket Buku Sekolah', $category2, 'paket'],
            ['PEN-002', 'Alat Tulis Lengkap', $category2, 'paket'],
            ['KES-001', 'Vitamin Anak', $category, 'botol'],
            ['KES-002', 'Sabun Mandi', $category, 'batang'],
        ];

        $items = [];
        foreach ($defs as [$code, $name, $cat, $unit]) {
            $items[] = AssistanceItem::firstOrCreate(['code' => $code], [
                'assistance_category_id' => $cat->id,
                'name' => $name,
                'unit' => $unit,
            ]);
        }

        $actor = User::role('super_admin')->first() ?? User::first();
        $stock = app(StockService::class);
        foreach ($items as $i => $item) {
            $exists = StockMovement::where('assistance_item_id', $item->id)->exists();
            if (! $exists && $actor) {
                $stock->record($item, $warehouses[$i % 2], StockMovement::TYPE_IN, (string) (50 + $i * 10), now()->subDays(10), $actor, null, 'Stok awal demo');
            }
        }

        return ['warehouses' => $warehouses, 'items' => $items];
    }

    /**
     * @param  array<int, Program>  $programs
     * @param  array<int, Beneficiary>  $beneficiaries
     * @param  array{warehouses: array<int, Warehouse>, items: array<int, AssistanceItem>}  $stock
     */
    private function seedDistributions(array $programs, array $beneficiaries, array $stock): void
    {
        $actor = User::role('super_admin')->first();
        if (! $actor) {
            return;
        }

        $activity = Activity::where('status', 'selesai')->first();
        if (! $activity) {
            return;
        }

        foreach (array_slice($beneficiaries, 0, 4) as $i => $beneficiary) {
            $distribution = Distribution::firstOrCreate(
                ['activity_id' => $activity->id, 'beneficiary_id' => $beneficiary->id],
                [
                    'warehouse_id' => $stock['warehouses'][0]->id,
                    'distributed_at' => now()->subDays(3),
                    'status' => 'draft',
                ],
            );

            $distribution->items()->firstOrCreate(
                ['assistance_item_id' => $stock['items'][0]->id],
                ['qty' => 1],
            );

            if ($distribution->status === 'draft') {
                try {
                    app(DistributionService::class)->verify($actor, $distribution->refresh());
                } catch (\Throwable) {
                    // Stok demo tidak mencukupi pada run parsial — biarkan draft.
                }
            }
        }
    }

    /**
     * @param  array<int, Program>  $programs
     */
    private function seedPartnersAndDonors(array $programs): void
    {
        // Akun portal demo (ditautkan ke mitra/donor pertama di bawah).
        $mitraUser = User::updateOrCreate(
            ['email' => 'mitra@demo.test'],
            ['name' => 'Mitra Demo', 'password' => Hash::make('Demo#2026')],
        );
        if (! $mitraUser->hasRole('mitra')) {
            $mitraUser->assignRole('mitra');
        }
        $donorUser = User::updateOrCreate(
            ['email' => 'donor@demo.test'],
            ['name' => 'Donor Demo', 'password' => Hash::make('Demo#2026')],
        );
        if (! $donorUser->hasRole('donor')) {
            $donorUser->assignRole('donor');
        }
        $partners = [];
        foreach ([
            ['Pemerintah Kabupaten Sumba Barat Daya', 'pemerintah'],
            ['RSUD Tambolaka', 'pemerintah'],
            ['Forum Gereja-gereja Sumba Barat Daya', 'ormas'],
            ['Perusahaan KASIH Foundation', 'swasta'],
        ] as [$name, $type]) {
            $partners[] = Partner::firstOrCreate(['name' => $name], ['type' => $type, 'contact_person' => 'Narahubung Demo']);
        }
        if (! $partners[0]->user_id) {
            $partners[0]->update(['user_id' => $mitraUser->id]);
        }

        Cooperation::firstOrCreate(
            ['partner_id' => $partners[0]->id, 'title' => 'Kemitraan Layanan Kesehatan Desa'],
            ['program_id' => $programs[0]->id, 'start_date' => '2026-01-01', 'end_date' => '2026-12-31'],
        );
        Cooperation::firstOrCreate(
            ['partner_id' => $partners[2]->id, 'title' => 'Pendampingan Beasiswa Berbasis Jemaat'],
            ['program_id' => $programs[1]->id, 'start_date' => '2026-02-01', 'end_date' => '2026-12-31'],
        );

        $fundFree = Fund::where('code', 'UMUM')->first();
        $fundRestricted = Fund::where('code', 'TERIKAT')->first();

        $donors = [];
        foreach (['Keluarga Hamba Tuhan (Demo)', 'Komunitas Alumni Tambolaka (Demo)', 'PT Sejahtera Abadi (Demo)', 'Hamba Tuhan Tanpa Nama (Demo)'] as $name) {
            $donors[] = Donor::firstOrCreate(['name' => $name], ['type' => 'lembaga']);
        }
        if (! $donors[0]->user_id) {
            $donors[0]->update(['user_id' => $donorUser->id]);
        }

        foreach ($donors as $i => $donor) {
            Contribution::firstOrCreate(
                ['donor_id' => $donor->id, 'received_at' => now()->subDays(20 - $i * 3)->toDateString()],
                ['fund_id' => ($i % 2 === 0 ? $fundFree : $fundRestricted)?->id, 'amount' => 2500000 + $i * 1500000, 'notes' => 'Kontribusi demo'],
            );
        }
    }

    /**
     * @param  array<int, Program>  $programs
     */
    private function seedAccounting(array $programs): void
    {
        $bendahara = User::where('email', 'bendahara@demo.test')->first() ?? User::role('super_admin')->first();
        if (! $bendahara) {
            return;
        }

        $fiscal = FiscalYear::where('year', (int) now()->format('Y'))->first();
        if ($fiscal) {
            foreach ($programs as $program) {
                Budget::firstOrCreate(
                    ['program_id' => $program->id, 'fiscal_year_id' => $fiscal->id],
                    ['status' => 'aktif'],
                );
            }
        }

        $kas = Account::where('code', '1000')->first();
        $pendapatan = Account::where('code', '4000')->first();
        $pendapatanTerikat = Account::where('code', '4100')->first();
        $bebanProgram = Account::where('code', '5000')->first();
        $bebanAdmin = Account::where('code', '5100')->first();
        $period = AccountingPeriod::where('month', (int) now()->format('m'))
            ->whereHas('fiscalYear', fn ($q) => $q->where('year', (int) now()->format('Y')))
            ->first();
        $fundFree = Fund::where('code', 'UMUM')->first();
        $fundRestricted = Fund::where('code', 'TERIKAT')->first();

        if (! $kas || ! $period || ! $fundFree) {
            return;
        }

        $service = app(JournalService::class);
        $month = now()->format('Ym');

        $entries = [
            ["JU-DEMO-{$month}-01", $fundFree, [['account_id' => $kas->id, 'debit' => '15000000'], ['account_id' => $pendapatan->id, 'credit' => '15000000']], 'Penerimaan donasi umum (demo)'],
            ["JU-DEMO-{$month}-02", $fundRestricted, [['account_id' => $kas->id, 'debit' => '20000000'], ['account_id' => $pendapatanTerikat->id, 'credit' => '20000000']], 'Penerimaan donasi terikat program (demo)'],
            ["JU-DEMO-{$month}-03", $fundFree, [['account_id' => $bebanProgram->id, 'debit' => '8750000'], ['account_id' => $kas->id, 'credit' => '8750000']], 'Operasional program lapangan (demo)'],
            ["JU-DEMO-{$month}-04", $fundFree, [['account_id' => $bebanAdmin->id, 'debit' => '1250000'], ['account_id' => $kas->id, 'credit' => '1250000']], 'Administrasi kantor yayasan (demo)'],
        ];

        foreach ($entries as [$number, $fund, $lines, $desc]) {
            if (JournalEntry::where('journal_number', $number)->exists()) {
                continue;
            }
            $entry = $service->createDraft($bendahara, [
                'journal_number' => $number,
                'entry_date' => now()->toDateString(),
                'accounting_period_id' => $period->id,
                'fund_id' => $fund->id,
                'description' => $desc,
            ], $lines);
            $service->post($bendahara, $entry);
        }
    }

    /**
     * @param  array<int, Program>  $programs
     * @param  array<int, Employee>  $employees
     * @param  array<int, Village>  $villages
     */
    private function seedMonitoring(array $programs, array $employees, array $villages): void
    {
        $plan = MonitoringPlan::firstOrCreate(
            ['program_id' => $programs[0]->id, 'scheduled_at' => now()->subDays(5)->setTime(9, 0)],
            ['assigned_to' => $employees[3]->id, 'status' => 'selesai'],
        );

        $visit = MonitoringVisit::firstOrCreate(
            ['monitoring_plan_id' => $plan->id, 'visited_at' => now()->subDays(5)->setTime(10, 0)],
            ['village_id' => $villages[0]->id, 'visited_by' => $employees[3]->id, 'notes' => 'Kunjungan pemantauan kelas ibu hamil dan posyandu.'],
        );

        $finding = Finding::firstOrCreate(
            ['monitoring_visit_id' => $visit->id, 'description' => 'Buku register posyandu belum terisi lengkap untuk dua minggu terakhir.'],
            ['severity' => 'sedang', 'status' => 'ditindaklanjuti'],
        );
        FindingFollowup::firstOrCreate(
            ['finding_id' => $finding->id, 'description' => 'Lengkapi register bersama kader dan kirim foto halaman terbaru.'],
            ['due_at' => now()->subDay()],
        );

        $finding2 = Finding::firstOrCreate(
            ['monitoring_visit_id' => $visit->id, 'description' => 'Jadwal kelas ibu hamil bentrok dengan kegiatan desa pada pekan berjalan.'],
            ['severity' => 'rendah', 'status' => 'terbuka'],
        );
        FindingFollowup::firstOrCreate(
            ['finding_id' => $finding2->id, 'description' => 'Koordinasikan ulang jadwal dengan perangkat desa.'],
            ['due_at' => now()->addDays(5)],
        );
    }

    private function seedDocuments(): void
    {
        $uploader = User::role('super_admin')->first();
        $defs = [
            ['Akta Pendirian Yayasan (Demo)', 'Legalitas', 'confidential'],
            ['Surat Keterangan Terdaftar (Demo)', 'Legalitas', 'internal'],
            ['MoU Kemitraan Puskesmas (Demo)', 'MoU', 'internal'],
            ['Laporan Tahunan 2025 (Demo)', 'Laporan', 'public'],
        ];
        foreach ($defs as [$title, $category, $classification]) {
            $path = 'documents/'.str($title)->slug().'.txt';
            Storage::disk('local')->put($path, "Dokumen demo: {$title}\nDibuat oleh DemoSeeder untuk pratinjau. Bukan dokumen asli yayasan.\n");
            Document::firstOrCreate(
                ['title' => $title],
                ['category' => $category, 'file_path' => $path, 'mime' => 'text/plain', 'uploaded_by' => $uploader?->id, 'classification' => $classification, 'description' => 'Dokumen demo pratinjau.'],
            );
        }
    }

    /**
     * @param  array<int, Program>  $programs
     */
    private function seedCms(array $programs): void
    {
        $this->realPhoto('hero', 'rice terraces green landscape indonesia')
            ?? $this->makeCover('demo/hero.png', 21, 1920, 1080);
        $this->realPhoto('profil-hero', 'mother children smiling happy family')
            ?? $this->makeCover('demo/profil-hero.png', 31, 1920, 1080);
        $this->realPhoto('tentang-rumah', 'sumba traditional house village')
            ?? $this->makeCover('demo/tentang-rumah.png', 32, 1200, 800);
        CmsPage::firstOrCreate(
            ['slug' => 'profil'],
            [
                'title' => 'Profil Yayasan',
                'body' => "Yayasan Marta Peduli Sumba adalah organisasi nirlaba yang mendampingi masyarakat di Sumba Barat Daya sejak 2015.\n\nKami bekerja bersama kader desa, sekolah, dan puskesmas mitra untuk memastikan ibu dan anak memperoleh layanan kesehatan, anak-anak dapat bersekolah, dan keluarga memiliki penghidupan yang lebih mandiri.\n\nSetiap program dirancang bersama warga dan dilaporkan secara terbuka pada halaman Transparansi.",
                'status' => 'published',
                'published_at' => now()->subMonths(2),
            ],
        );

        $posts = [
            ['kelas-ibu-hamil-desa-waiwela', 'Kelas Ibu Hamil di Desa Waiwela: 34 Ibu Mengikuti Pendampingan', 'Kader kesehatan desa mendampingi 34 ibu hamil dalam kelas bulanan: pemeriksaan, gizi, dan persiapan persalinan yang aman. Kegiatan ini bagian dari Program Kesehatan Ibu dan Anak.<p>Setiap pertemuan dibuka dengan <strong>penimbangan dan pemeriksaan tekanan darah</strong>, dilanjutkan diskusi gizi seimbang dan tanda bahaya kehamilan.</p><h2>Yang dipelajari di kelas</h2><ul><li>Menyiapkan buku KIA dan jadwal kontrol</li><li>Mengenal tanda bahaya yang harus segera dilaporkan</li><li>Menyusun menu bergizi dari bahan lokal</li></ul><blockquote>“Saya sekarang berani bertanya dan tahu harus ke mana saat ada keluhan.” — peserta kelas ibu hamil</blockquote>', 'kegiatan', 'Kader kesehatan desa mendampingi para ibu hamil dalam kelas bulanan: pemeriksaan, gizi, dan persiapan persalinan yang aman.', 214],
            ['beasiswa-anak-sumba-2026', '250 Anak Menerima Beasiswa Tahun 2026', 'Melalui kemitraan dengan 18 sekolah dasar dan menengah, yayasan menyalurkan beasiswa pendidikan bagi anak-anak dari keluarga prasejahtera di wilayah kerja.', 'program', 'Beasiswa pendidikan disalurkan melalui kemitraan sekolah bagi anak-anak dari keluarga prasejahtera di wilayah kerja.', 186],
            ['titik-air-bersih-pertama', 'Titik Air Bersih Pertama Beroperasi di Desa Tema', 'Setelah tiga bulan pekerjaan bersama warga, titik air bersih pertama dari Program Air Bersih untuk Desa kini melayani 90 keluarga dengan air layak minum.', 'program', 'Titik air bersih hasil kerja bersama warga kini melayani keluarga dengan air layak minum.', 168],
            ['pelatihan-kader-gizi', '60 Kader Gizi Desa Mengikuti Pelatihan Pemantauan Balita', 'Kader dari 12 desa dibekali keterampilan menimbang, mengukur, dan mencatat pertumbuhan balita agar tidak ada anak yang terlewat dari layanan.', 'kegiatan', 'Kader desa dibekali keterampilan memantau pertumbuhan balita agar layanan bisa menjangkau semua anak.', 97],
            ['panen-perdana-kelompok-tenun', 'Panen Perdana Kelompok Tenun Ibu-ibu Kodi', 'Kelompok usaha tenun binaan yayasan menyelesaikan produksi perdana dan memasarkannya melalui mitra usaha sosial. Hasil penjualan menjadi tambahan penghasilan keluarga.', 'program', 'Kelompok tenun binaan menyelesaikan produksi perdana dan memasarkannya melalui mitra usaha sosial.', 142],
            // Lima judul contoh dari penugasan halaman Berita — konten DEMO ilustratif, bukan fakta yayasan.
            ['bakti-sosial-desa-wali-ate', '[DEMO] Marta Peduli Sumba Gelar Bakti Sosial di Desa Wali Ate', '<p><strong>Konten DEMO untuk pratinjau tampilan — bukan kegiatan nyata.</strong></p><p>Contoh narasi bakti sosial bersama warga desa: gotong royong membersihkan lingkungan dan pemeriksaan kesehatan sederhana. Setelah data asli tersedia, pengurus mengganti isi ini melalui panel admin → Berita.</p>', 'kegiatan', '[DEMO] Contoh narasi bakti sosial bersama warga — ilustrasi tampilan halaman berita.', 73],
            ['dukungan-pendidikan-anak-sumba', '[DEMO] Dukungan Pendidikan untuk Anak-Anak Sumba', '<p><strong>Konten DEMO untuk pratinjau tampilan — bukan kegiatan nyata.</strong></p><p>Contoh narasi dukungan pendidikan: pendampingan belajar dan bantuan perlengkapan sekolah. Angka penerima, tanggal, dan nama mitra hanya diisi dari data asli oleh pengelola.</p>', 'program', '[DEMO] Contoh narasi dukungan pendidikan anak — ilustrasi tampilan halaman berita.', 58],
            ['pelayanan-kesehatan-gratis-kodi', '[DEMO] Pelayanan Kesehatan Gratis di Kecamatan Kodi', '<p><strong>Konten DEMO untuk pratinjau tampilan — bukan kegiatan nyata.</strong></p><p>Contoh narasi pelayanan kesehatan bersama puskesmas mitra: pemeriksaan umum dan edukasi kesehatan keluarga. Detail layanan diisi dari laporan kegiatan asli.</p>', 'kegiatan', '[DEMO] Contoh narasi pelayanan kesehatan bersama mitra — ilustrasi tampilan halaman berita.', 121],
            ['pelatihan-pemberdayaan-ekonomi-warga', '[DEMO] Pelatihan Pemberdayaan Ekonomi bagi Warga', '<p><strong>Konten DEMO untuk pratinjau tampilan — bukan kegiatan nyata.</strong></p><p>Contoh narasi pelatihan pemberdayaan ekonomi: pencatatan usaha sederhana dan pemasaran produk lokal. Materi asli menggantikan contoh ini dari panel admin.</p>', 'program', '[DEMO] Contoh narasi pelatihan pemberdayaan ekonomi warga — ilustrasi tampilan.', 44],
            ['festival-budaya-sumba', '[DEMO] Marta Peduli Sumba Hadir dalam Festival Budaya Sumba', '<p><strong>Konten DEMO untuk pratinjau tampilan — bukan kegiatan nyata.</strong></p><p>Contoh narasi kehadiran pada festival budaya lokal sebagai bentuk dukungan pelestarian budaya Sumba. Jadwal dan peran yayasan hanya ditulis bila benar-benar terjadi.</p>', 'artikel', '[DEMO] Contoh narasi dukungan pelestarian budaya Sumba — ilustrasi tampilan.', 29],
        ];

        $author = User::role('super_admin')->first();
        $postPhotoQueries = [
            'pregnancy checkup midwife mother',
            'school children classroom asia smiling',
            'water well hand pump village',
            'community health worker children weighing',
            'woman weaving fabric traditional',
            'volunteers community helping village people',
            'students backpack walking to school asia',
            'doctor rural clinic patient examination',
            'sewing machine women working',
            'traditional cultural festival dance asia',
        ];
        $galleryPaths = collect(range(1, 4))
            ->map(fn ($n) => "demo/real/galeri{$n}.jpg")
            ->filter(fn ($path) => Storage::disk('public')->exists($path))
            ->values()
            ->all();
        foreach ($posts as $i => [$slug, $title, $body, $category, $excerpt, $views]) {
            $post = Post::firstOrCreate(
                ['slug' => $slug],
                [
                    'title' => $title,
                    'body' => $body."\n\nKegiatan ini terlaksana berkat dukungan mitra dan donatur. Laporan realisasi kegiatan dapat dilihat pada halaman Transparansi.",
                    'cover_path' => $this->realPhoto('berita'.($i + 1), $postPhotoQueries[$i]) ?? $this->makeCover("demo/posts/{$slug}.png", $i + 5, 1200, 750),
                    'status' => 'published',
                    'published_at' => now()->subDays(2 + $i * 4),
                    'author_id' => $author?->id,
                ],
            );

            // Lengkapi field berita baru hanya bila masih kosong — suntingan admin tidak pernah ditimpa.
            $fills = [];
            if (empty($post->category)) {
                $fills['category'] = $category;
            }
            if (empty($post->excerpt)) {
                $fills['excerpt'] = $excerpt;
            }
            if (empty($post->views_count)) {
                $fills['views_count'] = $views;
            }
            if ($i === 0 && empty($post->gallery) && $galleryPaths !== []) {
                $fills['gallery'] = $galleryPaths;
            }
            if ($fills !== []) {
                $post->update($fills);
            }
        }

        $gallery = Gallery::firstOrCreate(['title' => 'Kegiatan Lapangan 2026 (Demo)'], ['description' => 'Dokumentasi kegiatan pendampingan di desa-desa wilayah kerja.']);
        $galleryQueries = [
            'farmer rice field indonesia worker',
            'traditional market asia women',
            'children playing village indonesia',
            'doctor patient examination rural',
        ];
        foreach (range(1, 4) as $i) {
            GalleryItem::firstOrCreate(
                ['gallery_id' => $gallery->id, 'image_path' => $this->realPhoto("galeri{$i}", $galleryQueries[$i - 1]) ?? $this->makeCover("demo/gallery/galeri-{$i}.png", $i + 11, 900, 650)],
                ['caption' => 'Kegiatan lapangan '.$i.' (ilustrasi demo)', 'sort_order' => $i],
            );
        }
    }

    /**
     * Unduh foto asli berlisensi terbuka (CC0/PDM/CC BY) dari Openverse.
     * Mengembalikan path relatif "demo/real/{slot}.jpg" atau null bila gagal
     * (pemanggil memakai ilustrasi GD sebagai fallback).
     */
    private function realPhoto(string $slot, string $query): ?string
    {
        $relative = "demo/real/{$slot}.jpg";
        if (Storage::disk('public')->exists($relative)) {
            return $relative;
        }

        $context = stream_context_create(['http' => ['header' => "User-Agent: MartaCareDemoSeeder/1.0\r\n", 'timeout' => 25]]);

        foreach ([1, 2] as $attempt) {
            $extra = $attempt === 1 ? '&license=cc0,pdm,by' : '';
            $api = 'https://api.openverse.org/v1/images/?q='.urlencode($query).$extra.'&filter_dead=false&page_size=8&fields=url,license,title,foreign_landing_url,width,height';
            $raw = @file_get_contents($api, false, $context);
            $data = $raw ? json_decode($raw, true) : null;

            foreach (($data['results'] ?? []) as $result) {
                $url = $result['url'] ?? '';
                if (! $url || str_contains($url, 'collectie') || str_contains($url, 'localhost')) {
                    continue;
                }
                if (! in_array(strtolower($result['license'] ?? ''), ['cc0', 'pdm', 'by'], true)) {
                    continue;
                }

                $bin = @file_get_contents($url, false, $context);
                if (! $bin || strlen($bin) < 20000) {
                    continue;
                }

                Storage::disk('public')->put($relative, $bin);
                $this->logCredit($slot, $result, $relative);

                return $relative;
            }
        }

        return null;
    }

    /**
     * @param  array<string, mixed>  $result
     */
    private function logCredit(string $slot, array $result, string $file): void
    {
        $path = storage_path('app/public/demo/real/CREDITS.md');
        $line = sprintf(
            "- %s · \"%s\" · lisensi %s · sumber: %s\n",
            $slot,
            $result['title'] ?? '-',
            strtoupper((string) ($result['license'] ?? '-')),
            $result['foreign_landing_url'] ?? $file,
        );

        if (! file_exists($path)) {
            file_put_contents($path, "# Kredit Foto Demo (Openverse)\n\nFoto berikut berlisensi terbuka (CC0/PDM/CC BY). Atribusi dicantumkan di sini.\n\n");
        }
        file_put_contents($path, $line, FILE_APPEND);
    }

    /**
     * Hasilkan gambar penutup abstrak (landskap berjenjang) via GD —
     * ilustrasi dekoratif demo, bukan foto dokumentasi asli.
     */
    private function makeCover(string $relativePath, int $seed, int $w, int $h): string
    {
        $disk = Storage::disk('public');
        if ($disk->exists($relativePath)) {
            return $relativePath;
        }

        mt_srand($seed * 7919);
        $palettes = [
            [[245, 158, 11], [180, 83, 9], [6, 95, 70], [4, 120, 87], [2, 80, 60]],
            [[14, 116, 144], [8, 145, 178], [6, 95, 70], [4, 120, 87], [2, 80, 60]],
            [[217, 119, 6], [190, 90, 20], [120, 80, 30], [6, 95, 70], [4, 80, 60]],
            [[13, 148, 136], [20, 184, 166], [6, 95, 70], [4, 120, 87], [3, 70, 55]],
            [[180, 83, 9], [202, 138, 4], [6, 95, 70], [5, 110, 80], [2, 80, 60]],
        ];
        $pal = $palettes[$seed % count($palettes)];

        $img = imagecreatetruecolor($w, $h);
        // Gradien langit baris per baris.
        for ($y = 0; $y < $h; $y++) {
            $t = $y / max(1, $h - 1);
            $r = (int) round($pal[0][0] + ($pal[1][0] - $pal[0][0]) * $t);
            $g = (int) round($pal[0][1] + ($pal[1][1] - $pal[0][1]) * $t);
            $b = (int) round($pal[0][2] + ($pal[1][2] - $pal[0][2]) * $t);
            imageline($img, 0, $y, $w, $y, imagecolorallocate($img, $r, $g, $b));
        }

        // Matahari
        $sunX = (int) ($w * (0.25 + ($seed % 5) * 0.12));
        $sunY = (int) ($h * 0.30);
        $sunR = (int) ($w * 0.055);
        imagefilledellipse($img, $sunX, $sunY, $sunR * 2, $sunR * 2, imagecolorallocate($img, 254, 243, 199));

        // Lapisan bukit
        for ($layer = 2; $layer <= 4; $layer++) {
            $color = imagecolorallocate($img, $pal[$layer][0], $pal[$layer][1], $pal[$layer][2]);
            $baseY = (int) ($h * (0.52 + $layer * 0.09));
            $points = [0, $h];
            $step = (int) ($w / 12);
            for ($x = 0; $x <= $w; $x += $step) {
                $points[] = $x;
                $points[] = $baseY + mt_rand(-$step, $step);
            }
            $points[] = $w;
            $points[] = $h;
            imagefilledpolygon($img, $points, (int) (count($points) / 2), $color);
        }

        // Bintik tekstur halus
        $speckle = imagecolorallocate($img, 255, 255, 255);
        for ($i = 0; $i < $w; $i++) {
            imagesetpixel($img, mt_rand(0, $w - 1), mt_rand(0, $h - 1), $speckle);
        }

        $disk->makeDirectory(dirname($relativePath));
        $tmp = tempnam(sys_get_temp_dir(), 'cover_');
        imagepng($img, $tmp, 6);
        imagedestroy($img);
        $disk->put($relativePath, file_get_contents($tmp));
        unlink($tmp);

        return $relativePath;
    }
}
