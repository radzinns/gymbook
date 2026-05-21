@extends('layouts.app')
@section('title', __('messages.login'))

@section('content')
<div class="auth-card">
    <h1>{{ __('messages.login') }}</h1>

    <form action="/login" method="POST">
        @csrf

        <div class="form-group">
            <label for="email">{{ __('messages.email') }}</label>
            <input type="email" id="email" name="email"
                   value="{{ old('email') }}" required autofocus>
            @error('email')
                <span class="error">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label for="password">{{ __('messages.password') }}</label>
            <input type="password" id="password" name="password" required>
            @error('password')
                <span class="error">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group checkbox">
            <label>
                <input type="checkbox" name="remember">
                {{ __('messages.remember_me') }}
            </label>
        </div>

        <button type="submit" class="btn btn-primary">{{ __('messages.login') }}</button>
    </form>

    <p class="auth-link">
        {{ __('messages.no_account') }}
        <a href="{{ route('register') }}">{{ __('messages.register') }}</a>
    </p>
</div>
@endsection