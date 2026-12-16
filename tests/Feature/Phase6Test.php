<?php

namespace Tests\Feature;

use App\Models\Beneficiary;
use App\Models\Document;
use App\Models\Finding;
use App\Models\FindingFollowup;
use App\Models\MonitoringPlan;
use App\Models\MonitoringVisit;
use App\Models\Post;
use App\Models\Program;
use App\Models\User;
use App\Policies\DocumentPolicy;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Phase6Test extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolesAndPermissionsSeeder::class);
    }

    private function userWithRole(string $role): User
    {
        $user = User::factory()->create();
        $user->assignRole($role);

        return $user;
    }

    public function test_home_page_shows_brand(): void
    {
        $this->get('/')->assertOk()->assertSee('MARTA CARE SYSTEM');
    }

    public function test_only_published_posts_are_public(): void
    {
        Post::create([
            'slug' => 'berita-terbit',
            'title' => 'Berita Terbit Uji',
            'body' => 'Isi berita terbit.',
            'status' => 'published',
            'published_at' => now()->subDay(),
        ]);

        Post::create([
            'slug' => 'berita-draf',
            'title' => 'Berita Draf Rahasia',
            'body' => 'Belum boleh tampil.',
            'status' => 'draft',
        ]);

        $this->get('/berita')->assertOk()->assertSee('Berita Terbit Uji')->assertDontSee('Berita Draf Rahasia');
        $this->get('/berita/berita-terbit')->assertOk()->assertSee('Isi berita terbit.')
            ->assertSee('Bagikan Berita Ini')
            ->assertSee('wa.me', false)
            ->assertSee('Salin Tautan');
        $this->get('/berita/berita-draf')->assertNotFound();
    }

    public function test_transparency_never_shows_beneficiary_names(): void
    {
        Beneficiary::create([
            'full_name' => 'NamaRahasiaXYZ',
            'verification_status' => 'terverifikasi',
        ]);

        Program::factory()->create(['status' => Program::STATUS_ACTIVE]);

        $this->get('/transparansi')
            ->assertOk()
            ->assertDontSee('NamaRahasiaXYZ')
            ->assertSee('Penerima Terverifikasi');
    }

    public function test_confidential_document_policy(): void
    {
        $policy = app(DocumentPolicy::class);
        $confidential = Document::create([
            'title' => 'Dokumen Rahasia Uji',
            'file_path' => 'documents/uji.pdf',
            'classification' => Document::CLASS_CONFIDENTIAL,
        ]);
        $internal = Document::create([
            'title' => 'Dokumen Internal Uji',
            'file_path' => 'documents/uji2.pdf',
            'classification' => Document::CLASS_INTERNAL,
        ]);

        $bendahara = $this->userWithRole('bendahara');
        $staf = $this->userWithRole('staf_program');

        $this->assertTrue($policy->view($bendahara, $confidential)->allowed());
        $this->assertFalse($policy->view($staf, $confidential)->allowed());
        $this->assertTrue($policy->view($staf, $internal)->allowed());
    }

    public function test_finding_followup_lifecycle(): void
    {
        $plan = MonitoringPlan::create([
            'program_id' => Program::factory()->create()->getKey(),
            'scheduled_at' => now(),
            'status' => 'terjadwal',
        ]);

        $visit = MonitoringVisit::create([
            'monitoring_plan_id' => $plan->getKey(),
            'visited_at' => now(),
        ]);

        $finding = Finding::create([
            'monitoring_visit_id' => $visit->getKey(),
            'description' => 'Temuan uji: bukti distribusi belum lengkap.',
            'severity' => 'tinggi',
            'status' => 'terbuka',
        ]);

        $followup = FindingFollowup::create([
            'finding_id' => $finding->getKey(),
            'description' => 'Lengkapi bukti dalam 7 hari.',
            'due_at' => now()->addDays(7),
        ]);

        $this->assertSame(1, $visit->findings()->count());
        $this->assertSame(1, $finding->followups()->count());
        $this->assertNull($followup->done_at);

        $followup->update(['done_at' => now(), 'done_by' => $this->userWithRole('tim_monitoring')->getKey()]);
        $finding->update(['status' => 'selesai']);

        $this->assertNotNull($followup->refresh()->done_at);
        $this->assertSame('selesai', $finding->refresh()->status);
    }
}
