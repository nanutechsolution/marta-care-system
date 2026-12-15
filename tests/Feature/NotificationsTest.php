<?php

namespace Tests\Feature;

use App\Models\Account;
use App\Models\AccountingPeriod;
use App\Models\Finding;
use App\Models\FindingFollowup;
use App\Models\Fund;
use App\Models\MonitoringPlan;
use App\Models\MonitoringVisit;
use App\Models\Program;
use App\Models\User;
use App\Notifications\FindingCreatedNotification;
use App\Notifications\FollowupReminderNotification;
use App\Notifications\JournalPostedNotification;
use App\Notifications\ProgramSubmittedNotification;
use App\Services\Accounting\JournalService;
use App\Services\Programs\ProgramApprovalService;
use Database\Seeders\AccountingSeeder;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class NotificationsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolesAndPermissionsSeeder::class);
        Notification::fake();
    }

    private function userWithRole(string $role): User
    {
        $user = User::factory()->create();
        $user->assignRole($role);

        return $user;
    }

    public function test_program_submission_notifies_chair(): void
    {
        $ketua = $this->userWithRole('ketua_yayasan');
        $program = Program::factory()->create(['status' => Program::STATUS_DRAFT]);

        app(ProgramApprovalService::class)->submit($program);

        Notification::assertSentTo($ketua, ProgramSubmittedNotification::class);
    }

    public function test_journal_posting_notifies_chair_but_not_actor(): void
    {
        $this->seed(AccountingSeeder::class);

        $bendahara = $this->userWithRole('bendahara');
        $ketua = $this->userWithRole('ketua_yayasan');

        $fund = Fund::where('code', 'UMUM')->firstOrFail();
        $period = AccountingPeriod::where('month', 1)->firstOrFail();
        $kas = Account::where('code', '1000')->firstOrFail();
        $pendapatan = Account::where('code', '4000')->firstOrFail();

        $service = app(JournalService::class);
        $entry = $service->createDraft($bendahara, [
            'journal_number' => 'JU-NOTIF-1',
            'entry_date' => '2026-01-15',
            'accounting_period_id' => $period->getKey(),
            'fund_id' => $fund->getKey(),
        ], [
            ['account_id' => $kas->getKey(), 'debit' => '500000'],
            ['account_id' => $pendapatan->getKey(), 'credit' => '500000'],
        ]);
        $service->post($bendahara, $entry);

        Notification::assertSentTo($ketua, JournalPostedNotification::class);
        Notification::assertNotSentTo($bendahara, JournalPostedNotification::class);
    }

    public function test_finding_creation_notifies_monitoring_team(): void
    {
        $tim = $this->userWithRole('tim_monitoring');
        $plan = MonitoringPlan::create([
            'program_id' => Program::factory()->create()->getKey(),
            'scheduled_at' => now(),
            'status' => 'terjadwal',
        ]);
        $visit = MonitoringVisit::create(['monitoring_plan_id' => $plan->getKey(), 'visited_at' => now()]);

        Finding::create([
            'monitoring_visit_id' => $visit->getKey(),
            'description' => 'Temuan untuk notifikasi uji.',
            'severity' => 'sedang',
            'status' => 'terbuka',
        ]);

        Notification::assertSentTo($tim, FindingCreatedNotification::class);
    }

    public function test_overdue_followup_reminder_command_notifies_team(): void
    {
        $tim = $this->userWithRole('tim_monitoring');
        $plan = MonitoringPlan::create([
            'program_id' => Program::factory()->create()->getKey(),
            'scheduled_at' => now(),
            'status' => 'terjadwal',
        ]);
        $visit = MonitoringVisit::create(['monitoring_plan_id' => $plan->getKey(), 'visited_at' => now()]);
        $finding = Finding::create([
            'monitoring_visit_id' => $visit->getKey(),
            'description' => 'Temuan pengingat.',
            'severity' => 'sedang',
            'status' => 'terbuka',
        ]);

        FindingFollowup::create([
            'finding_id' => $finding->getKey(),
            'description' => 'Sudah lewat batas.',
            'due_at' => now()->subDay(),
        ]);
        FindingFollowup::create([
            'finding_id' => $finding->getKey(),
            'description' => 'Masih jauh batasnya.',
            'due_at' => now()->addMonth(),
        ]);

        $this->artisan('marta:remind-followups')->assertSuccessful();

        Notification::assertSentTo($tim, FollowupReminderNotification::class);
        Notification::assertSentToTimes($tim, FollowupReminderNotification::class, 1);
    }
}
