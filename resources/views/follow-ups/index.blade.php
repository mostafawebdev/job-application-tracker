@extends('layouts.app')

@section('title', 'Follow-ups')

@section('content')
    <div class="page-head">
        <div>
            <h1>Follow-ups</h1>
            <p class="sub">Anything with a date today or in the past, newest deadline first.</p>
        </div>
    </div>

    <div class="two-col">
        <section class="panel">
            <h2>Overdue <span class="count">{{ $overdue->count() }}</span></h2>
            <ul class="follow-list">
                @forelse ($overdue as $application)
                    <li>
                        <a href="{{ route('applications.show', $application) }}">{{ $application->company }}</a>
                        <span class="muted">{{ $application->role }}</span>
                        <span class="badge badge-late">{{ $application->next_follow_up_at->format('j M') }}</span>
                    </li>
                @empty
                    <li class="muted">Nothing overdue.</li>
                @endforelse
            </ul>
        </section>

        <section class="panel">
            <h2>Due today <span class="count">{{ $today->count() }}</span></h2>
            <ul class="follow-list">
                @forelse ($today as $application)
                    <li>
                        <a href="{{ route('applications.show', $application) }}">{{ $application->company }}</a>
                        <span class="muted">{{ $application->role }}</span>
                    </li>
                @empty
                    <li class="muted">Nothing due today.</li>
                @endforelse
            </ul>
        </section>
    </div>

    <section class="panel">
        <h2>Coming up</h2>
        <ul class="follow-list">
            @forelse ($upcoming as $application)
                <li>
                    <a href="{{ route('applications.show', $application) }}">{{ $application->company }}</a>
                    <span class="muted">{{ $application->role }}</span>
                    <span class="badge">{{ $application->next_follow_up_at->format('j M') }}</span>
                </li>
            @empty
                <li class="muted">No future follow-ups set.</li>
            @endforelse
        </ul>
    </section>
@endsection
