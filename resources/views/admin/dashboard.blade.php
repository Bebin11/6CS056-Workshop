@extends('layouts.app')

@section('content')
<section>
    <h1>Admin dashboard</h1>
    <p>Welcome, {{ auth()->user()->name }}. You can manage all courses.</p>
    <a href="{{ route('courses.index') }}">Manage courses</a>
</section>
@endsection
