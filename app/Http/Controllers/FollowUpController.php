<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Application;
use Illuminate\View\View;

class FollowUpController extends Controller
{
    public function index(): View
    {
        $due = Application::query()
            ->dueFollowUp()
            ->orderBy('next_follow_up_at')
            ->get();

        return view('follow-ups.index', [
            'overdue' => $due->filter(fn (Application $application): bool => $application->isOverdue()),
            'today' => $due->filter(fn (Application $application): bool => $application->isDueToday()),
            'upcoming' => Application::query()
                ->whereNotNull('next_follow_up_at')
                ->whereDate('next_follow_up_at', '>', today()->toDateString())
                ->whereNull('closed_at')
                ->orderBy('next_follow_up_at')
                ->limit(10)
                ->get(),
        ]);
    }
}
