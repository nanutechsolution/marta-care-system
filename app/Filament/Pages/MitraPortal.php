<?php

namespace App\Filament\Pages;

use App\Models\Cooperation;
use App\Models\Partner;
use Filament\Pages\Page;
use Illuminate\Support\Collection;

class MitraPortal extends Page
{
    protected string $view = 'filament.pages.mitra-portal';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-building-office-2';

    protected static \UnitEnum|string|null $navigationGroup = 'Portal Saya';

    protected static ?string $title = 'Portal Mitra';

    protected static ?int $navigationSort = 10;

    public function getPartnerProperty(): ?Partner
    {
        return Partner::where('user_id', auth()->id())->first();
    }

    public static function canAccess(): bool
    {
        return auth()->user()?->hasAnyRole(['mitra', 'super_admin']) ?? false;
    }

    /**
     * @return Collection<int, Cooperation>
     */
    public function getCooperationsProperty(): Collection
    {
        $user = auth()->user();

        if ($user->hasRole('super_admin') && ! $user->hasRole('mitra')) {
            return Cooperation::query()->with(['partner', 'program'])->latest('start_date')->take(20)->get();
        }

        $partner = Partner::where('user_id', $user->getKey())->first();

        if (! $partner) {
            return collect();
        }

        return Cooperation::query()
            ->where('partner_id', $partner->getKey())
            ->with(['partner', 'program'])
            ->latest('start_date')
            ->get();
    }
}
