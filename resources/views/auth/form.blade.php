<section>
<h1>{{ $register ? 'Create account' : 'Sign in' }}</h1>
<form method="post" action="{{ route($register ? 'register.submit' : 'login.submit') }}">
@csrf
@if($register)
<label>Name<input required name="name" value="{{ old('name') }}"></label>
@endif
<label>Email<input type="email" required name="email" value="{{ old('email') }}"></label>
<label>Password<input type="password" required name="password"></label>
@if($register)
<label>Confirm password<input type="password" required name="password_confirmation"></label>
@endif
<div class="row"><button>{{ $register ? 'Register' : 'Sign in' }}</button></div>
</form>
</section>
