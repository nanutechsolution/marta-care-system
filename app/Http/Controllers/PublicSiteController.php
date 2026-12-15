<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Beneficiary;
use App\Models\CmsPage;
use App\Models\Contribution;
use App\Models\Post;
use App\Models\Program;
use App\Models\Setting;
use Illuminate\View\View;

class PublicSiteController extends Controller
{
    public function home(): View
    {
        return view('public.home', [
            'posts' => Post::published()->latest('published_at')->take(3)->get(),
            'programs' => Program::active()->with('category')->latest('period_start')->take(3)->get(),
        ]);
    }

    public function profil(): View
    {
        $page = CmsPage::published()->where('slug', 'profil')->first();

        return view('public.cms-page', [
            'page' => $page,
            'fallback' => 'Profil resmi yayasan menunggu konfirmasi dan publikasi oleh pengelola. Informasi yang telah terverifikasi akan tampil di halaman ini.',
        ]);
    }

    public function programs(): View
    {
        return view('public.programs', [
            'programs' => Program::query()
                ->whereIn('status', [Program::STATUS_ACTIVE, Program::STATUS_APPROVED])
                ->with('category')
                ->orderBy('period_start')
                ->get(),
        ]);
    }

    public function news(): View
    {
        return view('public.news', [
            'posts' => Post::published()->latest('published_at')->paginate(9),
            'post' => null,
        ]);
    }

    public function newsShow(string $slug): View
    {
        $post = Post::published()->where('slug', $slug)->firstOrFail();

        return view('public.news', [
            'posts' => collect(),
            'post' => $post,
        ]);
    }

    public function transparency(): View
    {
        return view('public.transparency', [
            'activePrograms' => Program::active()->count(),
            'finishedActivities' => Activity::where('status', 'selesai')->count(),
            'verifiedBeneficiaries' => Beneficiary::where('verification_status', 'terverifikasi')->count(),
            'totalContributions' => bcadd((string) Contribution::sum('amount'), '0', 2),
            'programs' => Program::active()->with('category')->orderBy('name')->get(),
        ]);
    }

    public function contact(): View
    {
        return view('public.contact', [
            'address' => Setting::getValue('contact_address'),
            'email' => Setting::getValue('contact_email'),
            'phone' => Setting::getValue('contact_phone'),
        ]);
    }

    public function page(string $slug): View
    {
        $page = CmsPage::published()->where('slug', $slug)->firstOrFail();

        return view('public.cms-page', ['page' => $page, 'fallback' => null]);
    }
}
