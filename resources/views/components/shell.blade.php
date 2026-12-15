<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Workshop register · 6CS056</title>
<link rel="stylesheet" href="/register.css">
</head>
<body>
<header><nav>
<strong>6CS056 / Register</strong>
<a href="/students">Students</a><a href="/courses">Courses</a>
@auth
<form method="post" action="/logout">@csrf<button>Sign out</button></form>
@else
<a href="/login">Sign in</a><a href="/register">Register</a>
@endauth
</nav></header>
<main>
@if(session('notice')) <p role="status">{{ session('notice') }}</p> @endif
@if($errors->any())
<ul role="alert">
@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
</ul>
@endif
{{ $slot }}
</main>
</body>
</html>
