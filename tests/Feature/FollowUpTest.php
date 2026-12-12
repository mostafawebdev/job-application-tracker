<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\Stage;
use App\Models\Application;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FollowUpTest extends TestCase
{
    use RefreshDatabase;

    private function application(string $company, ?string $followUp, string $stage = 'applied', ?string $closedAt = null): Application
    {
        return Application::create([
            'company' => $company,
            'role' => 'Developer',
            'stage' => $stage,
            'next_follow_up_at' => $followUp,
            'closed_at' => $closedAt,
        ]);
    }

    public function test_it_lists_overdue_and_today_but_not_later(): void
    {
        $this->application('Overdue Co', today()->subDays(3)->toDateString());
        $this->application('Today Co', today()->toDateString());
        $this->application('Later Co', today()->addDays(4)->toDateString());
        $this->application('Never Co', null);

        $response = $this->get('/follow-ups');

        $response->assertOk();
        $response->assertSee('Overdue Co');
        $response->assertSee('Today Co');
        $response->assertSee('Later Co');
        $response->assertSee('Overdue');
        $response->assertSee('Due today');
        $response->assertDontSee('Never Co');
    }

    public function test_a_follow_up_on_the_last_day_of_a_month_still_counts(): void
    {
        $this->application('Month End Co', '2026-12-31');

        $this->travelTo('2026-12-31 09:00:00');

        $this->get('/follow-ups')->assertSee('Month End Co');
    }

    public function test_a_single_day_follow_up_is_due_only_on_that_day(): void
    {
        $application = $this->application('One Day Co', '2026-12-20');

        $this->travelTo('2026-12-20 08:00:00');
        $this->assertTrue($application->fresh()->isDueToday());
        $this->assertSame(1, Application::dueFollowUp()->count());

        $this->travelTo('2026-12-19 23:00:00');
        $this->assertSame(0, Application::dueFollowUp()->count());
        $this->assertFalse($application->fresh()->isOverdue());
    }

    public function test_closed_applications_never_show_up(): void
    {
        $this->application('Rejected Co', today()->subDay()->toDateString(), Stage::Rejected->value, now()->toDateTimeString());

        $this->get('/follow-ups')->assertDontSee('Rejected Co');
    }

    public function test_the_header_counts_what_is_due(): void
    {
        $this->application('Overdue Co', today()->subDays(2)->toDateString());
        $this->application('Today Co', today()->toDateString());

        $this->get('/applications')->assertSee('Follow-ups');
    }
}
