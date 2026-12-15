<?php

namespace Database\Seeders;

use App\Models\Account;
use App\Models\FiscalYear;
use App\Models\Fund;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class AccountingSeeder extends Seeder
{
    /**
     * Dana, Chart of Accounts (DRAFT — menunggu pengesahan bendahara yayasan),
     * dan tahun fiskal berjalan (Jan–Des) beserta 12 periodenya.
     */
    public function run(): void
    {
        $free = Fund::updateOrCreate(
            ['code' => 'UMUM'],
            ['name' => 'Dana Umum', 'restriction' => Fund::RESTRICTION_FREE, 'is_active' => true],
        );

        Fund::updateOrCreate(
            ['code' => 'TERIKAT'],
            ['name' => 'Dana Terikat Program', 'restriction' => Fund::RESTRICTION_RESTRICTED, 'is_active' => true],
        );

        $chart = [
            ['1000', 'Kas', Account::TYPE_ASSET, 'debit'],
            ['1010', 'Bank Operasional', Account::TYPE_ASSET, 'debit'],
            ['1020', 'Piutang', Account::TYPE_ASSET, 'debit'],
            ['1100', 'Persediaan Bantuan (barang)', Account::TYPE_ASSET, 'debit'],
            ['1200', 'Aset Tetap (nilai buku)', Account::TYPE_ASSET, 'debit'],
            ['2000', 'Utang Usaha', Account::TYPE_LIABILITY, 'kredit'],
            ['2100', 'Utang Lainnya', Account::TYPE_LIABILITY, 'kredit'],
            ['3000', 'Aset Bersih Tanpa Pembatasan', Account::TYPE_NET_ASSET, 'kredit'],
            ['3100', 'Aset Bersih Dengan Pembatasan — Program', Account::TYPE_NET_ASSET, 'kredit'],
            ['3200', 'Aset Bersih Dengan Pembatasan — Donor', Account::TYPE_NET_ASSET, 'kredit'],
            ['4000', 'Pendapatan Donasi Tanpa Pembatasan', Account::TYPE_REVENUE, 'kredit'],
            ['4100', 'Pendapatan Donasi Terikat', Account::TYPE_REVENUE, 'kredit'],
            ['4200', 'Pendapatan Lainnya', Account::TYPE_REVENUE, 'kredit'],
            ['5000', 'Beban Program', Account::TYPE_EXPENSE, 'debit'],
            ['5100', 'Beban Administrasi & Umum', Account::TYPE_EXPENSE, 'debit'],
            ['5200', 'Beban Penggalangan Dana', Account::TYPE_EXPENSE, 'debit'],
        ];

        foreach ($chart as [$code, $name, $type, $normalBalance]) {
            Account::updateOrCreate(
                ['code' => $code],
                ['name' => $name, 'type' => $type, 'normal_balance' => $normalBalance, 'is_postable' => true, 'is_active' => true],
            );
        }

        $year = (int) now()->format('Y');
        $fiscalYear = FiscalYear::updateOrCreate(
            ['year' => $year],
            ['start_date' => Carbon::create($year, 1, 1)->toDateString(), 'end_date' => Carbon::create($year, 12, 31)->toDateString()],
        );

        for ($month = 1; $month <= 12; $month++) {
            $start = Carbon::create($year, $month, 1);
            $fiscalYear->periods()->updateOrCreate(
                ['month' => $month],
                [
                    'start_date' => $start->toDateString(),
                    'end_date' => $start->copy()->endOfMonth()->toDateString(),
                ],
            );
        }

        unset($free);
    }
}
