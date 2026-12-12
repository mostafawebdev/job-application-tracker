@extends('layouts.app')

@section('title', $application->company)

@section('content')
    <div class="page-head">
        <div>
            <h1>{{ $application->company }}</h1>
            <p class="sub">{{ $application->role }} &middot; {{ $application->stage->label() }}</p>
        </div>
        <div class="head-actions">
            <a class="button ghost" href="{{ route('applications.edit', $application) }}">Edit</a>
            <form method="post" action="{{ route('applications.destroy', $application) }}" onsubmit="return confirm('Delete this application and its notes?')">
                @csrf
                @method('delete')
                <button class="danger" type="submit">Delete</button>
            </form>
        </div>
    </div>

    <div class="two-col">
        <section class="panel">
            <h2>Details</h2>
            <dl class="details">
                <dt>Stage</dt><dd>{{ $application->stage->label() }}</dd>
                <dt>Location</dt><dd>{{ $application->location ?: '—' }}</dd>
                <dt>Source</dt><dd>{{ $application->source ?: '—' }}</dd>
                <dt>Salary</dt><dd>{{ $application->salary_range ?: '—' }}</dd>
                <dt>Applied</dt><dd>{{ $application->applied_at?->format('j M Y') ?: '—' }}</dd>
                <dt>Next follow-up</dt>
                <dd>
                    @if ($application->next_follow_up_at)
                        {{ $application->next_follow_up_at->format('j M Y') }}
                        @if ($application->isOverdue()) <span class="badge badge-late">overdue</span> @endif
                        @if ($application->isDueToday()) <span class="badge badge-today">today</span> @endif
                    @else
                        —
                    @endif
                </dd>
                <dt>Closed</dt><dd>{{ $application->closed_at?->format('j M Y') ?: '—' }}</dd>
                <dt>Post</dt>
                <dd>
                    @if ($application->url)
                        <a href="{{ $application->url }}" rel="noopener noreferrer" target="_blank">{{ $application->url }}</a>
                    @else
                        —
                    @endif
                </dd>
            </dl>

            <h2>Move it</h2>
            <form class="inline" method="post" action="{{ route('applications.stage', $application) }}">
                @csrf
                <select name="stage" aria-label="New stage">
                    @foreach (\App\Enums\Stage::cases() as $stage)
                        <option value="{{ $stage->value }}" @selected($stage === $application->stage)>{{ $stage->label() }}</option>
                    @endforeach
                </select>
                <button class="small" type="submit">Move</button>
            </form>

            <h2>History</h2>
            <ul class="history">
                @forelse ($application->stageEvents as $event)
                    <li>
                        <span class="muted">{{ $event->created_at->format('j M, H:i') }}</span>
                        {{ ucfirst($event->from_stage) }} &rarr; {{ ucfirst($event->to_stage) }}
                    </li>
                @empty
                    <li class="muted">No moves yet.</li>
                @endforelse
            </ul>
        </section>

        <section class="panel">
            <h2>Notes</h2>
            <form class="note-form" method="post" action="{{ route('applications.notes.store', $application) }}">
                @csrf
                <label class="visually-hidden" for="body">Note</label>
                <textarea id="body" name="body" rows="3" maxlength="2000" placeholder="Who you spoke to, what they asked, what to send next">{{ old('body') }}</textarea>
                @error('body') <em>{{ $message }}</em> @enderror
                <button class="small" type="submit">Add note</button>
            </form>

            <ul class="notes">
                @forelse ($application->notes as $note)
                    <li>
                        <p>{{ $note->body }}</p>
                        <span class="muted">{{ $note->created_at->format('j M Y, H:i') }}</span>
                    </li>
                @empty
                    <li class="muted">No notes yet.</li>
                @endforelse
            </ul>
        </section>
    </div>
@endsection
