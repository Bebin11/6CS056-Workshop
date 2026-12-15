@extends('layouts.app')

@section('content')
<h1>Welcome, {{ auth()->user()->name }}</h1>
<p>{{ auth()->user()->email }} · Role: {{ auth()->user()->role }}</p>
@if(auth()->user()->role === 'admin')
    <p><a href="{{ route('admin.dashboard') }}">Admin dashboard</a></p>
@endif
<article><h2><a href="/students">Student directory</a></h2>Manage contact details and dates of birth.</article>
<article><h2><a href="/courses">Course catalogue</a></h2>Review fees, difficulty and availability.</article>
@endsection
