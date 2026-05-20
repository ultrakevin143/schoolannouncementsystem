@extends('layouts.app')
@section('title', 'Sign In — Cordova Public College')

@section('content')
<div class="form-card" style="max-width: 480px; margin: 3rem auto;">
    <h1 style="text-align: center; margin-bottom: 2rem;">🔑 Administrative Login</h1>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="form-group">
            <label for="email">Email Address</label>
            <input type="email" name="email" id="email" class="form-control" value="{{ old('email') }}" placeholder="Enter email..." required autofocus>
            @error('email') <p class="error-text">{{ $message }}</p> @enderror
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" name="password" id="password" class="form-control" placeholder="Enter password..." required>
            @error('password') <p class="error-text">{{ $message }}</p> @enderror
        </div>

        <div class="form-group">
            <div class="form-check">
                <input type="checkbox" name="remember" id="remember" value="1">
                <label for="remember">Remember me</label>
            </div>
        </div>

        <div class="form-actions" style="justify-content: center; margin-top: 2rem;">
            <button type="submit" class="btn btn-primary" style="width: 100%;">Sign In</button>
        </div>
    </form>
</div>
@endsection
