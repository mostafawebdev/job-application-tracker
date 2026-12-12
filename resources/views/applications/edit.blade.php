@extends('layouts.app')

@section('title', 'Edit application')

@section('content')
    <div class="page-head"><h1>Edit {{ $application->company }}</h1></div>

    <form class="panel" method="post" action="{{ route('applications.update', $application) }}">
        @include('applications._form')
    </form>
@endsection
