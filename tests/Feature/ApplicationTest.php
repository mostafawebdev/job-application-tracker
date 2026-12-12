<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\Stage;
use App\Models\Application;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApplicationTest extends TestCase
{
    use RefreshDatabase;

    private function application(array $overrides = []): Application
    {
        return Application::create(array_merge([
            'company' => 'Atlas Freight',
            'role' => 'Senior PHP Developer',
            'stage' => Stage::Applied->value,
            'applied_at' => today()->subDays(5)->toDateString(),
        ], $overrides));
    }

    public function test_the_board_shows_each_application_under_its_stage(): void
    {
        $this->application(['company' => 'Atlas Freight']);
        $this->application(['company' => 'Cedar Studio', 'stage' => Stage::Interview->value]);

        $response = $this->get('/applications');

        $response->assertOk();
        $response->assertSee('Atlas Freight');
        $response->assertSee('Cedar Studio');
        $response->assertSee('Wishlist');
        $response->assertSee('Interview');
    }

    public function test_an_application_can_be_created(): void
    {
        $response = $this->post('/applications', [
            'company' => 'Blue Harbor',
            'role' => 'Backend Engineer',
            'stage' => 'applied',
            'applied_at' => '2026-12-01',
            'next_follow_up_at' => '2026-12-15',
        ]);

        $application = Application::firstWhere('company', 'Blue Harbor');

        $response->assertRedirect(route('applications.show', $application));
        $this->assertSame(Stage::Applied, $application->stage);
        $this->assertSame('2026-12-15', $application->next_follow_up_at->toDateString());
    }

    public function test_a_company_and_a_role_are_required(): void
    {
        $response = $this->post('/applications', ['company' => '', 'role' => '', 'stage' => 'applied']);

        $response->assertSessionHasErrors(['company', 'role']);
        $this->assertSame(0, Application::count());
    }

    public function test_a_url_must_look_like_a_url(): void
    {
        $response = $this->post('/applications', [
            'company' => 'Delta Systems',
            'role' => 'Laravel Engineer',
            'stage' => 'applied',
            'url' => 'not a url',
        ]);

        $response->assertSessionHasErrors(['url']);
    }

    public function test_moving_a_card_records_the_move(): void
    {
        $application = $this->application(['stage' => Stage::Applied->value]);

        $this->post(route('applications.stage', $application), ['stage' => 'screening'])
            ->assertRedirect();

        $application->refresh();

        $this->assertSame(Stage::Screening, $application->stage);
        $this->assertDatabaseHas('stage_events', [
            'application_id' => $application->id,
            'from_stage' => 'applied',
            'to_stage' => 'screening',
        ]);
    }

    public function test_moving_to_a_closed_stage_closes_it_and_drops_the_follow_up(): void
    {
        $application = $this->application([
            'stage' => Stage::Interview->value,
            'next_follow_up_at' => today()->toDateString(),
        ]);

        $this->post(route('applications.stage', $application), ['stage' => 'rejected']);

        $application->refresh();

        $this->assertSame(Stage::Rejected, $application->stage);
        $this->assertNotNull($application->closed_at);
        $this->assertNull($application->next_follow_up_at);
    }

    public function test_reopening_a_closed_application_clears_the_close_date(): void
    {
        $application = $this->application(['stage' => Stage::Rejected->value, 'closed_at' => now()]);

        $this->post(route('applications.stage', $application), ['stage' => 'applied']);

        $this->assertNull($application->refresh()->closed_at);
    }

    public function test_an_unknown_stage_is_rejected(): void
    {
        $application = $this->application();

        $this->post(route('applications.stage', $application), ['stage' => 'hired'])
            ->assertSessionHasErrors(['stage']);

        $this->assertSame(Stage::Applied, $application->refresh()->stage);
    }

    public function test_a_note_can_be_added(): void
    {
        $application = $this->application();

        $this->post(route('applications.notes.store', $application), ['body' => 'Recruiter called, sending a sample.'])
            ->assertRedirect();

        $this->assertDatabaseHas('application_notes', [
            'application_id' => $application->id,
            'body' => 'Recruiter called, sending a sample.',
        ]);
    }

    public function test_an_empty_note_is_rejected(): void
    {
        $application = $this->application();

        $this->post(route('applications.notes.store', $application), ['body' => ''])
            ->assertSessionHasErrors(['body']);

        $this->assertSame(0, $application->notes()->count());
    }

    public function test_an_application_can_be_updated(): void
    {
        $application = $this->application();

        $this->put(route('applications.update', $application), [
            'company' => 'Atlas Freight',
            'role' => 'Lead PHP Developer',
            'stage' => 'interview',
        ])->assertRedirect(route('applications.show', $application));

        $application->refresh();

        $this->assertSame('Lead PHP Developer', $application->role);
        $this->assertSame(Stage::Interview, $application->stage);
    }

    public function test_deleting_an_application_takes_its_notes(): void
    {
        $application = $this->application();
        $application->notes()->create(['body' => 'Note']);

        $this->delete(route('applications.destroy', $application))->assertRedirect(route('applications.index'));

        $this->assertSame(0, Application::count());
        $this->assertDatabaseCount('application_notes', 0);
    }
}
