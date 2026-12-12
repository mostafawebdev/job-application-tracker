<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Job applications')</title>
    <link rel="stylesheet" href="{{ asset('assets/app.css') }}">
</head>
<body>
<header class="topbar">
    <a class="brand" href="{{ route('applications.index') }}">
        <span class="mark" aria-hidden="true"></span>
        <span>
            <strong>Pipeline</strong>
            <small>job applications, one board</small>
        </span>
    </a>
    <nav>
        <a href="{{ route('applications.index') }}" @class(['is-active' => request()->routeIs('applications.index')])>Board</a>
        <a href="{{ route('follow-ups.index') }}" @class(['is-active' => request()->routeIs('follow-ups.*')])>
            Follow-ups
            @if ($dueCount = \App\Models\Application::query()->dueFollowUp()->count())
                <span class="pill">{{ $dueCount }}</span>
            @endif
        </a>
        <a class="button" href="{{ route('applications.create') }}">Add application</a>
    </nav>
</header>

<main>
    <p class="notice">Public demo with invented companies and notes. Anything you add or change is visible to other visitors.</p>

    @if (session('status'))
        <p class="flash" role="status">{{ session('status') }}</p>
    @endif

    @yield('content')
</main>

<footer>
    <span>Built by Mostafa Ahmed. MIT licensed.</span>
    <span>Laravel 13 · SQLite · no sign-in on this demo</span>
</footer>
</body>
</html>
