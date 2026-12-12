@extends('layouts.app')

@section('title', 'Board')

@section('content')
    <div class="page-head">
        <div>
            <h1>Board</h1>
            <p class="sub">{{ $applications->flatten()->count() }} applications across {{ count($columns) }} open stages.</p>
        </div>
    </div>

    <div class="board">
        @foreach ($columns as $stage)
            @php $cards = $applications->get($stage->value, collect()); @endphp
            <section class="column">
                <header>
                    <h2>{{ $stage->label() }}</h2>
                    <span class="count">{{ $cards->count() }}</span>
                </header>

                @forelse ($cards as $application)
                    <article class="card">
                        <a class="card-title" href="{{ route('applications.show', $application) }}">{{ $application->company }}</a>
                        <p class="card-role">{{ $application->role }}</p>
                        <p class="card-meta">
                            @if ($application->location){{ $application->location }}@endif
                            @if ($application->applied_at)
                                <span class="dot">&middot;</span> applied {{ $application->applied_at->format('j M') }}
                            @endif
                        </p>

                        @if ($application->isOverdue())
                            <p class="badge badge-late">Follow up: {{ $application->next_follow_up_at->format('j M') }}</p>
                        @elseif ($application->isDueToday())
                            <p class="badge badge-today">Follow up today</p>
                        @elseif ($application->next_follow_up_at)
                            <p class="badge">Follow up {{ $application->next_follow_up_at->format('j M') }}</p>
                        @endif

                        <div class="card-actions">
                            @if ($stage->previous())
                                <form method="post" action="{{ route('applications.stage', $application) }}">
                                    @csrf
                                    <input type="hidden" name="stage" value="{{ $stage->previous()->value }}">
                                    <button class="icon" type="submit" title="Move back to {{ $stage->previous()->label() }}">&larr;</button>
                                </form>
                            @endif

                            @if ($stage->next())
                                <form method="post" action="{{ route('applications.stage', $application) }}">
                                    @csrf
                                    <input type="hidden" name="stage" value="{{ $stage->next()->value }}">
                                    <button class="icon" type="submit" title="Move on to {{ $stage->next()->label() }}">&rarr;</button>
                                </form>
                            @endif

                            <form class="grow" method="post" action="{{ route('applications.stage', $application) }}">
                                @csrf
                                <select name="stage" aria-label="Move {{ $application->company }} to">
                                    @foreach (\App\Enums\Stage::cases() as $option)
                                        <option value="{{ $option->value }}" @selected($option === $stage)>{{ $option->label() }}</option>
                                    @endforeach
                                </select>
                                <button class="small" type="submit">Move</button>
                            </form>
                        </div>
                    </article>
                @empty
                    <p class="empty">Nothing here yet.</p>
                @endforelse
            </section>
        @endforeach
    </div>

    <section class="closed">
        <h2>Closed</h2>
        @php
            $closedCards = collect($closedStages)->flatMap(fn ($stage) => $applications->get($stage->value, collect()));
        @endphp
        @forelse ($closedCards as $application)
            <div class="closed-row">
                <span>
                    <a href="{{ route('applications.show', $application) }}">{{ $application->company }}</a>
                    <span class="muted">{{ $application->role }}</span>
                </span>
                <span class="stage-tag">{{ $application->stage->label() }}</span>
                <form method="post" action="{{ route('applications.stage', $application) }}">
                    @csrf
                    <input type="hidden" name="stage" value="applied">
                    <button class="small" type="submit">Reopen</button>
                </form>
            </div>
        @empty
            <p class="empty">No rejected or archived applications.</p>
        @endforelse
    </section>
@endsection
