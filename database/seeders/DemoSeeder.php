<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\Stage;
use App\Models\Application;
use Illuminate\Database\Seeder;

/**
 * Invented companies and notes for the public demo. Nothing here is real.
 */
class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $today = today();

        $rows = [
            ['Atlas Freight', 'Senior PHP Developer', 'Cairo, EG', 'referral', 'applied', -12, -3, 42000],
            ['Blue Harbor Health', 'Backend Engineer', 'Remote, EU', 'company site', 'screening', -9, 0, 55000],
            ['Cedar Studio', 'Full-stack Developer', 'Alexandria, EG', 'job board', 'interview', -21, -1, 38000],
            ['Delta Systems', 'Laravel Engineer', 'Remote', 'referral', 'interview', -18, 3, 60000],
            ['Everline Media', 'Web Developer', 'Cairo, EG', 'job board', 'offer', -30, 1, 45000],
            ['Fernway', 'Platform Engineer', 'Remote, UK', 'company site', 'applied', -6, 0, 70000],
            ['Granite Labs', 'Software Engineer', 'Dubai, AE', 'recruiter', 'screening', -14, 5, 52000],
            ['Harborline', 'PHP Developer', 'Remote', 'job board', 'wishlist', null, 4, null],
            ['Ironwood', 'Backend Developer', 'Cairo, EG', 'referral', 'wishlist', null, null, null],
            ['Juniper Health', 'Full-stack Engineer', 'Remote, EU', 'company site', 'applied', -3, -6, 58000],
            ['Keystone Retail', 'Senior Developer', 'Riyadh, SA', 'recruiter', 'rejected', -40, null, 48000],
            ['Lumen Digital', 'Web Developer', 'Cairo, EG', 'job board', 'archived', -55, null, 36000],
        ];

        foreach ($rows as [$company, $role, $location, $source, $stage, $appliedDays, $followUpDays, $salary]) {
            $application = Application::create([
                'company' => $company,
                'role' => $role,
                'location' => $location,
                'source' => $source,
                'salary_range' => $salary === null ? null : sprintf('EGP %s/mo', number_format($salary)),
                'stage' => $stage,
                'applied_at' => $appliedDays === null ? null : $today->copy()->addDays($appliedDays),
                'next_follow_up_at' => $followUpDays === null ? null : $today->copy()->addDays($followUpDays),
                'closed_at' => in_array($stage, ['rejected', 'archived'], true) ? now()->subDays(5) : null,
            ]);

            $application->stageEvents()->create([
                'from_stage' => Stage::Wishlist->value,
                'to_stage' => $stage,
            ]);
        }

        $notes = [
            'Atlas Freight' => 'Recruiter asked for a Laravel sample. Sent the timesheet repo.',
            'Cedar Studio' => 'Second interview booked for Thursday. They use Laravel + Vue.',
            'Delta Systems' => 'Take-home is a small REST API, due in three days.',
            'Everline Media' => 'Offer on the table, waiting on the written version.',
            'Juniper Health' => 'Applied through their site, no reply yet.',
            'Keystone Retail' => 'Rejected after the first call. Wanted on-site in Riyadh.',
        ];

        foreach ($notes as $company => $body) {
            Application::where('company', $company)->first()?->notes()->create(['body' => $body]);
        }
    }
}
