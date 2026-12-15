<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Workshop register · 6CS056</title>
<link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<header><nav>
<strong>6CS056 / Register</strong>
<a href="/students">Students</a><a href="/courses">Courses</a>
@auth
<a href="/dashboard">Dashboard</a>
<form method="post" action="/logout">@csrf<button>Sign out</button></form>
@else
<a href="/login">Sign in</a><a href="/register">Register</a>
@endauth
</nav></header>
<main class="space-y-5">
@if(session('notice')) <p role="status">{{ session('notice') }}</p> @endif
@if($errors->any())
<ul role="alert">
@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
</ul>
@endif
@yield('content')
</main>
@stack('scripts')
</body>
</html>
