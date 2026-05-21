@extends('layouts.app')
@section('title', __('messages.register'))

@section('content')
<div class="auth-card">
    <h1>{{ __('messages.register') }}</h1>

    <form action="/register" method="POST">
        @csrf

        <div class="form-group">
            <label for="name">{{ __('messages.name') }}</label>
            <input type="text" id="name" name="name"
                   value="{{ old('name') }}" required autofocus>
            @error('name')
                <span class="error">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label for="email">{{ __('messages.email') }}</label>
            <input type="email" id="email" name="email"
                   value="{{ old('email') }}" required>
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

        <div class="form-group">
            <label for="password_confirmation">{{ __('messages.confirm_password') }}</label>
            <input type="password" id="password_confirmation"
                   name="password_confirmation" required>
        </div>

        <button type="submit" class="btn btn-primary">{{ __('messages.register') }}</button>
    </form>

    <p class="auth-link">
        {{ __('messages.have_account') }}
        <a href="{{ route('login') }}">{{ __('messages.login') }}</a>
    </p>
</div>
@endsection