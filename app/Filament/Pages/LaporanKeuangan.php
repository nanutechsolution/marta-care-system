<?php

namespace App\Filament\Pages;

use App\Services\Accounting\AccountingReportService;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Pages\Page;
use Filament\Schemas\Schema;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class LaporanKeuangan extends Page implements HasForms
{
    use InteractsWithForms;

    protected string $view = 'filament.pages.laporan-keuangan';

    protected static \UnitEnum|string|null $navigationGroup = 'Keuangan';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-document-chart-bar';

    protected static ?string $title = 'Laporan Keuangan';

    protected static ?int $navigationSort = 90;

    /**
     * @var array<string, mixed>|null
     */
    public ?array $data = null;

    /**
     * @var Collection<int, array<string, mixed>>
     */
    public Collection $rows;

    public string $totalDebit = '0.0000';

    public string $totalCredit = '0.0000';

    public static function canAccess(): bool
    {
        return auth()->user()?->hasAnyRole([
            'super_admin',
            'bendahara',
            'ketua_yayasan',
            'sekretaris',
            'auditor',
        ]) ?? false;
    }

    public function mount(): void
    {
        $this->rows = collect();
        $this->form->fill([
            'as_of' => now()->toDateString(),
            'fund_id' => null,
        ]);
        $this->tampilkan();
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->statePath('data')
            ->components([
                DatePicker::make('as_of')
                    ->label('Per Tanggal')
                    ->native(false)
                    ->displayFormat('d/m/Y')
                    ->required(),
                Select::make('fund_id')
                    ->label('Dana (semua bila kosong)')
                    ->relationship('fund', 'name')
                    ->searchable()
                    ->preload(),
            ])
            ->columns(2);
    }

    public function tampilkan(): void
    {
        $data = $this->form->getState();
        $asOf = Carbon::parse($data['as_of'] ?? now());
        $fundId = $data['fund_id'] ?? null;

        $service = app(AccountingReportService::class);
        $this->rows = $service->trialBalance($asOf, $fundId !== null && $fundId !== '' ? (int) $fundId : null);
        $totals = $service->trialBalanceTotals($asOf, $fundId !== null && $fundId !== '' ? (int) $fundId : null);
        $this->totalDebit = $totals['debit'];
        $this->totalCredit = $totals['credit'];
    }
}
