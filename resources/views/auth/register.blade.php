@extends('layouts.app')

@section('content')
<section class="auth-page">
    <form method="POST" action="/register" class="form-panel">
        @csrf
        <p class="eyebrow">Register</p>
        <h1>Create account</h1>
        <label>Name <input name="name" value="{{ old('name') }}" required autofocus></label>
        <label>Email <input type="email" name="email" value="{{ old('email') }}" required></label>
        <label>Password <input type="password" name="password" required></label>
        <label>Confirm password <input type="password" name="password_confirmation" required></label>
        <button class="button button-dark">Register</button>
    </form>
</section>
@endsection
