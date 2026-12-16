<?php

namespace App\Filament\Resources\JournalEntries\Schemas;

use App\Models\Account;
use App\Models\AccountingPeriod;
use Carbon\Carbon;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class JournalEntryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Jurnal Umum')
                ->description('Total debit harus sama dengan total kredit. Jurnal yang sudah diposting tidak dapat diubah — koreksi memakai reversal.')
                ->schema([
                    TextInput::make('journal_number')
                        ->label('Nomor Jurnal')
                        ->required()
                        ->unique(ignoreRecord: true)
                        ->helperText('Unik per periode, contoh: JU-2026-001.'),
                    DatePicker::make('entry_date')
                        ->label('Tanggal Jurnal')
                        ->native(false)
                        ->displayFormat('d/m/Y')
                        ->required(),
                    Select::make('accounting_period_id')
                        ->label('Periode Akuntansi')
                        ->options(fn (): array => AccountingPeriod::query()
                            ->with('fiscalYear')
                            ->orderBy('start_date')
                            ->get()
                            ->mapWithKeys(fn (AccountingPeriod $period): array => [
                                $period->getKey() => Carbon::create($period->fiscalYear->year, $period->month, 1)->translatedFormat('F Y').($period->is_closed ? ' (ditutup)' : ''),
                            ])
                            ->all())
                        ->searchable()
                        ->required(),
                    Select::make('fund_id')
                        ->label('Dana')
                        ->relationship('fund', 'name')
                        ->searchable()
                        ->preload()
                        ->required()
                        ->helperText('Pembatasan dana mengikuti dana terpilih (ISAK 35).'),
                    Select::make('cost_center_id')
                        ->label('Pusat Biaya / Program')
                        ->relationship('costCenter', 'name')
                        ->searchable()
                        ->preload(),
                    Select::make('status')
                        ->label('Status')
                        ->options(['draft' => 'Draft', 'posted' => 'Terposting', 'reversed' => 'Telah Direversal'])
                        ->disabled()
                        ->dehydrated(false),
                    Textarea::make('description')
                        ->label('Keterangan')
                        ->rows(2)
                        ->columnSpanFull(),
                ])
                ->columns(2)
                ->columnSpanFull(),
            Section::make('Baris Jurnal')
                ->columnSpanFull()
                ->description('Isi debit ATAU kredit pada setiap baris. Minimal dua baris dan total harus seimbang.')
                ->schema([
                    Repeater::make('lines')
                        ->label('Baris Jurnal')
                        // Tanpa relationship(): baris disimpan oleh JournalService (create) / handleRecordUpdate (edit),
                        // bukan oleh saveRelationships bawaan Filament yang dapat menggagalkan transaksi.
                        ->schema([
                            Select::make('account_id')
                                ->label('Akun')
                                ->columnSpan(2)
                                ->options(fn (): array => Account::query()
                                    ->where('is_postable', true)
                                    ->where('is_active', true)
                                    ->orderBy('code')
                                    ->get()
                                    ->mapWithKeys(fn ($account): array => [$account->getKey() => $account->code.' — '.$account->name])
                                    ->all())
                                ->searchable()
                                ->required(),
                            TextInput::make('debit')
                                ->label('Debit (Rp)')
                                ->numeric()
                                ->step(0.01)
                                ->minValue(0)
                                ->default(0),
                            TextInput::make('credit')
                                ->label('Kredit (Rp)')
                                ->numeric()
                                ->step(0.01)
                                ->minValue(0)
                                ->default(0),
                        ])
                        ->columns(4)
                        ->minItems(2)
                        ->defaultItems(2)
                        ->addActionLabel('Tambah Baris')
                        ->columnSpanFull(),
                ]),
        ]);
    }
}
