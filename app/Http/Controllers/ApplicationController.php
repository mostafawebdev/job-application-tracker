<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\Stage;
use App\Models\Application;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ApplicationController extends Controller
{
    public function index(): View
    {
        $applications = Application::query()
            ->orderByRaw('next_follow_up_at is null')
            ->orderBy('next_follow_up_at')
            ->orderBy('company')
            ->get()
            ->groupBy(fn (Application $application): string => $application->stage->value);

        return view('applications.index', [
            'columns' => Stage::board(),
            'closedStages' => [Stage::Rejected, Stage::Archived],
            'applications' => $applications,
        ]);
    }

    public function create(): View
    {
        return view('applications.create', ['application' => new Application(['stage' => Stage::Wishlist])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $application = Application::create($this->validated($request));

        return redirect()
            ->route('applications.show', $application)
            ->with('status', 'Application saved.');
    }

    public function show(Application $application): View
    {
        return view('applications.show', [
            'application' => $application->load(['notes', 'stageEvents']),
        ]);
    }

    public function edit(Application $application): View
    {
        return view('applications.edit', ['application' => $application]);
    }

    public function update(Request $request, Application $application): RedirectResponse
    {
        $application->update($this->validated($request));

        return redirect()
            ->route('applications.show', $application)
            ->with('status', 'Application updated.');
    }

    public function destroy(Application $application): RedirectResponse
    {
        $application->delete();

        return redirect()->route('applications.index')->with('status', 'Application deleted.');
    }

    public function moveStage(Request $request, Application $application): RedirectResponse
    {
        $data = $request->validate([
            'stage' => ['required', 'string', 'in:' . implode(',', array_column(Stage::cases(), 'value'))],
        ]);

        $application->moveTo(Stage::from($data['stage']));

        return back()->with('status', sprintf('%s moved to %s.', $application->company, $application->stage->label()));
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request): array
    {
        return $request->validate([
            'company' => ['required', 'string', 'max:120'],
            'role' => ['required', 'string', 'max:120'],
            'location' => ['nullable', 'string', 'max:120'],
            'source' => ['nullable', 'string', 'max:60'],
            'url' => ['nullable', 'url', 'max:500'],
            'salary_range' => ['nullable', 'string', 'max:60'],
            'stage' => ['required', 'string', 'in:' . implode(',', array_column(Stage::cases(), 'value'))],
            'applied_at' => ['nullable', 'date'],
            'next_follow_up_at' => ['nullable', 'date'],
        ]);
    }
}
