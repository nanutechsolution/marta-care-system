<?php

namespace App\Filament\Pages;

use App\Models\Contribution;
use App\Models\Donor;
use Filament\Pages\Page;
use Illuminate\Support\Collection;

class DonorPortal extends Page
{
    protected string $view = 'filament.pages.donor-portal';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-heart';

    protected static \UnitEnum|string|null $navigationGroup = 'Portal Saya';

    protected static ?string $title = 'Portal Donor';

    protected static ?int $navigationSort = 20;

    public function getDonorProperty(): ?Donor
    {
        return Donor::where('user_id', auth()->id())->first();
    }

    public static function canAccess(): bool
    {
        return auth()->user()?->hasAnyRole(['donor', 'super_admin']) ?? false;
    }

    /**
     * @return Collection<int, Contribution>
     */
    public function getContributionsProperty(): Collection
    {
        $user = auth()->user();

        if ($user->hasRole('super_admin') && ! $user->hasRole('donor')) {
            return Contribution::query()->with(['donor', 'fund'])->latest('received_at')->take(20)->get();
        }

        $donor = Donor::where('user_id', $user->getKey())->first();

        if (! $donor) {
            return collect();
        }

        return Contribution::query()
            ->where('donor_id', $donor->getKey())
            ->with(['donor', 'fund'])
            ->latest('received_at')
            ->get();
    }

    public function getTotalProperty(): string
    {
        return bcadd((string) $this->contributions->sum('amount'), '0', 2);
    }
}
