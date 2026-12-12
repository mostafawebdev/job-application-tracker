@extends('layouts.app')

@section('title', 'Add application')

@section('content')
    <div class="page-head"><h1>Add application</h1></div>

    <form class="panel" method="post" action="{{ route('applications.store') }}">
        @include('applications._form')
    </form>
@endsection
