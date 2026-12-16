<?php

namespace App\Http\Controllers;

use App\Mail\ConfirmSubscriptionMail;
use App\Models\Activity;
use App\Models\Beneficiary;
use App\Models\CmsPage;
use App\Models\Contribution;
use App\Models\Division;
use App\Models\Gallery;
use App\Models\GalleryItem;
use App\Models\NewsletterSubscription;
use App\Models\Partner;
use App\Models\Post;
use App\Models\Program;
use App\Models\ProgramCategory;
use App\Models\Setting;
use App\Models\Village;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PublicSiteController extends Controller
{
    public function home(): View
    {
        return view('public.home', [
            'posts' => Post::published()->latest('published_at')->take(3)->get(),
            'programs' => Program::active()->with('category')->latest('period_start')->take(3)->get(),
            'galleryItems' => GalleryItem::with('gallery')->latest('id')->take(8)->get(),
            'villages' => Village::with('district.regency')->withCoordinates()->orderBy('name')->take(14)->get(),
            'partnerNames' => Partner::orderBy('name')->pluck('name'),
            'stats' => [
                'programs' => Program::active()->count(),
                'beneficiaries' => Beneficiary::where('verification_status', 'terverifikasi')->count(),
                'activities' => Activity::where('status', 'selesai')->count(),
                'villages' => Village::count(),
            ],
            'headline' => Setting::getString('home_headline', 'Melayani masyarakat Sumba Barat Daya dengan kepedulian dan keterbukaan.'),
            'subheadline' => Setting::getString('home_subheadline', 'Yayasan Marta Peduli Sumba bekerja melalui program sosial dan kegiatan lapangan. Halaman ini menampilkan program aktif, berita terbaru, dan ringkasan transparansi yang telah disetujui pengurus.'),
        ]);
    }

    public function profil(): View
    {
        $page = CmsPage::published()->where('slug', 'profil')->first();

        $profile = array_filter([
            'org_name' => Setting::getString('org_name'),
            'org_vision' => Setting::getString('org_vision'),
            'org_mission' => Setting::getString('org_mission'),
            'org_history' => Setting::getString('org_history'),
            'org_established' => Setting::getString('org_established'),
        ]);

        $divisions = Division::with(['positions.employees'])->orderBy('name')->get();

        return view('public.cms-page', [
            'page' => $page,
            'profile' => $profile,
            'divisions' => $divisions,
            'fallback' => 'Profil resmi yayasan belum diisi pengurus. Sekretaris atau Pengelola Publikasi dapat melengkapinya melalui panel admin (menu Konten Publik → Pengaturan Publik, atau Halaman Profil).',
        ]);
    }

    public function programs(Request $request): View
    {
        $kategori = trim((string) $request->query('kategori', ''));
        $keywords = $kategori === '' ? [] : $this->programCategoryKeywords($kategori, forFilter: true);

        $visiblePrograms = fn ($query) => $query->whereIn('status', [Program::STATUS_ACTIVE, Program::STATUS_APPROVED]);

        $totalPrograms = Program::query()->where($visiblePrograms)->count();

        $categories = ProgramCategory::query()
            ->withCount(['programs' => $visiblePrograms])
            ->orderBy('name')
            ->get()
            ->filter(fn ($category) => $category->programs_count > 0)
            ->values();

        $categoryChips = [['label' => 'Semua Program', 'param' => '', 'active' => $kategori === '', 'count' => $totalPrograms]];

        foreach ($categories as $category) {
            $categoryChips[] = [
                'label' => $category->name,
                'param' => $category->name,
                'active' => $kategori !== '' && $this->programCategoryMatches($kategori, $category->name),
                'count' => $category->programs_count,
            ];
        }

        return view('public.programs', [
            'programs' => Program::query()
                ->where($visiblePrograms)
                ->when($keywords !== [], fn ($query) => $query->whereHas(
                    'category',
                    fn ($cat) => $cat->where(function ($inner) use ($keywords) {
                        foreach ($keywords as $keyword) {
                            $inner->orWhere('name', 'like', "%{$keyword}%");
                        }
                    }),
                ))
                ->with('category')
                ->orderBy('period_start')
                ->get(),
            'activeCategory' => $kategori === '' ? null : $kategori,
            'categoryChips' => $categoryChips,
        ]);
    }

    /**
     * Kata kunci pencocokan kategori program. Label menu header dipetakan ke
     * nama kategori database sebenarnya (mis. "Pemberdayaan Masyarakat"
     * mencakup Ekonomi Keluarga; "Kemanusiaan" mencakup Air & Sanitasi).
     *
     * @return array<int, string>
     */
    private function programCategoryKeywords(string $label, bool $forFilter = false): array
    {
        $aliases = [
            'pendidikan' => ['pendidikan'],
            'kesehatan' => ['kesehatan', 'gizi'],
            'pemberdayaan masyarakat' => ['pemberdayaan', 'ekonomi'],
            'kemanusiaan' => ['kemanusiaan', 'air', 'sosial', 'bencana'],
        ];

        $normalized = mb_strtolower(trim($label));

        if ($forFilter) {
            return $aliases[$normalized] ?? [$normalized];
        }

        $tokens = array_values(array_filter(
            preg_split('/[^a-z0-9]+/u', $normalized) ?: [],
            fn ($token) => mb_strlen($token) >= 3,
        ));

        return array_values(array_unique([...$tokens, ...($aliases[$normalized] ?? [])]));
    }

    private function programCategoryMatches(string $activeLabel, string $categoryName): bool
    {
        if (mb_strtolower(trim($activeLabel)) === mb_strtolower(trim($categoryName))) {
            return true;
        }

        $activeKeywords = $this->programCategoryKeywords($activeLabel);
        $categoryKeywords = $this->programCategoryKeywords($categoryName);

        return array_intersect($activeKeywords, $categoryKeywords) !== [];
    }

    public function gallery(): View
    {
        return view('public.gallery', [
            'galleries' => Gallery::with(['items' => fn ($query) => $query->orderBy('sort_order')])
                ->orderBy('title')
                ->get()
                ->filter(fn ($gallery) => $gallery->items->isNotEmpty())
                ->values(),
        ]);
    }

    public function search(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));

        $posts = $programs = $activities = $pages = collect();
        $total = 0;

        if ($q !== '') {
            $postsQuery = Post::published()->where(fn ($query) => $query
                ->where('title', 'like', "%{$q}%")
                ->orWhere('excerpt', 'like', "%{$q}%")
                ->orWhere('body', 'like', "%{$q}%"));
            $programsQuery = Program::query()
                ->whereIn('status', [Program::STATUS_ACTIVE, Program::STATUS_APPROVED])
                ->where(fn ($query) => $query
                    ->where('name', 'like', "%{$q}%")
                    ->orWhere('description', 'like', "%{$q}%"));
            $activitiesQuery = Activity::query()->where(fn ($query) => $query
                ->where('name', 'like', "%{$q}%")
                ->orWhere('location_note', 'like', "%{$q}%"));
            $pagesQuery = CmsPage::published()->where(fn ($query) => $query
                ->where('title', 'like', "%{$q}%")
                ->orWhere('body', 'like', "%{$q}%"));

            $total = $postsQuery->count() + $programsQuery->count()
                + $activitiesQuery->count() + $pagesQuery->count();

            $posts = $postsQuery->latest('published_at')->take(6)->get();
            $programs = $programsQuery->with('category')->orderBy('name')->take(6)->get();
            $activities = $activitiesQuery->with('village')->latest('scheduled_at')->take(6)->get();
            $pages = $pagesQuery->latest('published_at')->take(6)->get();
        }

        return view('public.search', [
            'q' => $q,
            'posts' => $posts,
            'programs' => $programs,
            'activities' => $activities,
            'pages' => $pages,
            'total' => $total,
        ]);
    }

    public function news(Request $request): View|Response
    {
        $kategori = $request->query('kategori');
        if ($kategori !== null && ! array_key_exists($kategori, Post::CATEGORIES)) {
            $kategori = null;
        }
        $q = trim((string) $request->query('q', ''));
        $tahun = $request->query('tahun') !== null && is_numeric($request->query('tahun'))
            ? (int) $request->query('tahun')
            : null;

        $posts = Post::published()
            ->when($kategori, fn ($query) => $query->where('category', $kategori))
            ->when($q !== '', fn ($query) => $query->where(fn ($inner) => $inner
                ->where('title', 'like', "%{$q}%")
                ->orWhere('excerpt', 'like', "%{$q}%")
                ->orWhere('body', 'like', "%{$q}%")))
            ->when($tahun, fn ($query) => $query->whereYear('published_at', $tahun))
            ->latest('published_at')
            ->paginate(7)
            ->withQueryString();

        $popularPosts = Post::published()->orderByDesc('views_count')->take(3)->get();

        $years = Post::published()->pluck('published_at')
            ->map(fn ($date) => $date?->year)
            ->filter()
            ->unique()
            ->sortDesc()
            ->values();

        $showFeatured = ! $kategori && $q === '' && ! $tahun && $posts->currentPage() === 1;

        if ($request->ajax()) {
            return response()->view('public.partials.news-results', compact('posts', 'showFeatured'));
        }

        return view('public.news', [
            'posts' => $posts,
            'post' => null,
            'popularPosts' => $popularPosts,
            'years' => $years,
            'activeCategory' => $kategori,
            'searchQuery' => $q,
            'activeYear' => $tahun,
            'showFeatured' => $showFeatured,
        ]);
    }

    public function subscribeNewsletter(Request $request): RedirectResponse
    {
        // Honeypot: medan "website" harus tetap kosong (bot mengisinya).
        if (filled($request->input('website'))) {
            return back()->with('newsletter_error', 'Permintaan tidak dapat diproses. Silakan coba lagi.');
        }

        $data = $request->validate([
            'email' => ['required', 'email', 'max:255'],
        ]);

        $subscription = NewsletterSubscription::firstOrCreate(
            ['email' => strtolower($data['email'])],
            [
                'token' => Str::uuid(),
                'status' => NewsletterSubscription::STATUS_PENDING,
                'ip_address' => $request->ip(),
            ],
        );

        if ($subscription->status === NewsletterSubscription::STATUS_SUBSCRIBED) {
            return back()->with('newsletter_success', 'Alamat email ini sudah berlangganan berita kami. Terima kasih!');
        }

        Mail::to($subscription->email)
            ->send(new ConfirmSubscriptionMail($subscription));

        return back()->with('newsletter_success', 'Hampir selesai! Kami mengirim tautan konfirmasi ke email Anda — silakan buka dan klik untuk mengaktifkan langganan.');
    }

    public function confirmSubscription(string $token): RedirectResponse
    {
        $subscription = NewsletterSubscription::where('token', $token)->firstOrFail();

        $subscription->update([
            'status' => NewsletterSubscription::STATUS_SUBSCRIBED,
            'confirmed_at' => now(),
        ]);

        return redirect('/berita')->with('newsletter_success', 'Langganan Anda telah aktif. Selamat datang di kabar terbaru kami!');
    }

    public function unsubscribeNewsletter(string $token): RedirectResponse
    {
        $subscription = NewsletterSubscription::where('token', $token)->firstOrFail();
        $subscription->update(['status' => NewsletterSubscription::STATUS_UNSUBSCRIBED]);

        return redirect('/berita')->with('newsletter_success', 'Anda telah berhenti berlangganan. Terima kasih atas perhatiannya.');
    }

    public function newsShow(string $slug): View
    {
        $post = Post::published()->where('slug', $slug)->firstOrFail();
        $post->recordViewOncePerSession();

        $related = Post::published()
            ->whereKeyNot($post->getKey())
            ->when($post->category, fn ($query) => $query->where('category', $post->category))
            ->orderByRaw('CASE WHEN category = ? THEN 0 ELSE 1 END', [$post->category])
            ->latest('published_at')
            ->take(3)
            ->get();

        $previous = Post::published()
            ->where('published_at', '<', $post->published_at)
            ->latest('published_at')
            ->first();

        $next = Post::published()
            ->where('published_at', '>', $post->published_at)
            ->oldest('published_at')
            ->first();

        $readingMinutes = max(1, (int) ceil(str_word_count(strip_tags($post->body ?? '')) / 200));

        return view('public.news', [
            'posts' => collect(),
            'post' => $post,
            'relatedPosts' => $related,
            'previousPost' => $previous,
            'nextPost' => $next,
            'readingMinutes' => $readingMinutes,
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
            'villages' => Village::with('district.regency')->withCoordinates()->orderBy('name')->take(14)->get(),
            'programStats' => Program::active()
                ->withCount(['activities as finished_activities_count' => fn ($q) => $q->where('status', 'selesai')])
                ->orderByDesc('finished_activities_count')
                ->get(),
        ]);
    }

    public function contact(): View
    {
        $phone = Setting::getString('contact_phone');
        $phoneDigits = $phone ? preg_replace('/[^0-9]/', '', $phone) : '';
        $whatsappUrl = '';

        if ($phoneDigits) {
            $international = str_starts_with($phoneDigits, '0') ? '62'.substr($phoneDigits, 1) : $phoneDigits;
            $whatsappUrl = 'https://wa.me/'.$international;
        }

        return view('public.contact', [
            'address' => Setting::getString('contact_address'),
            'email' => Setting::getString('contact_email'),
            'phone' => $phone,
            'hours' => Setting::getString('contact_hours'),
            'whatsappUrl' => $whatsappUrl,
            'donationInfo' => Setting::getString('donation_info'),
            'latitude' => Setting::getString('contact_latitude', '-9.4046000'),
            'longitude' => Setting::getString('contact_longitude', '119.2570000'),
            'socials' => array_filter([
                'facebook' => Setting::getString('social_facebook'),
                'instagram' => Setting::getString('social_instagram'),
                'whatsapp' => $whatsappUrl,
                'youtube' => Setting::getString('social_youtube'),
                'tiktok' => Setting::getString('social_tiktok'),
                'x' => Setting::getString('social_x'),
            ]),
        ]);
    }

    public function activities(): View
    {
        return view('public.activities', [
            'activities' => Activity::with(['program.category', 'village.district'])
                ->orderByDesc('scheduled_at')
                ->paginate(9),
        ]);
    }

    public function page(string $slug): View
    {
        $page = CmsPage::published()->where('slug', $slug)->firstOrFail();

        return view('public.cms-page', ['page' => $page, 'profile' => [], 'fallback' => null]);
    }
}
