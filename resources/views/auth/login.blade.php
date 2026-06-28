@extends('layouts.app')

@section('content')
<section class="auth-page">
    <form method="POST" action="/login" class="form-panel">
        @csrf
        <p class="eyebrow">Login</p>
        <h1>Welcome back</h1>
        <label>Email <input type="email" name="email" value="{{ old('email') }}" required autofocus></label>
        <label>Password <input type="password" name="password" required></label>
        <label class="check"><input type="checkbox" name="remember"> Remember me</label>
        <button class="button button-dark">Login</button>
    </form>
</section>
@endsection
