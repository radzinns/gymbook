@extends('layouts.app')
@section('title', $class->title)

@section('content')
<div class="class-detail">
    <div class="class-detail-header">
        <span class="badge">{{ $class->category->name }}</span>
        <h1>{{ $class->title }}</h1>
        <p class="instructor">👤 {{ __('messages.instructor') }}: {{ $class->instructor }}</p>
        <p class="schedule">🕐 {{ $class->schedule_at->format('l, d F Y \a\t H:i') }}</p>
        <p class="capacity">
            👥 {{ $class->confirmedBookingsCount() }} / {{ $class->capacity }}
            {{ __('messages.spots_taken') }}
        </p>
    </div>

    <div class="class-detail-body">
        <p>{{ $class->description }}</p>
    </div>

    <div class="class-detail-actions">
        @auth
            @if($class->hasAvailableSpots())
                <form action="{{ route('bookings.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="class_id" value="{{ $class->id }}">
                    <button type="submit" class="btn btn-primary">
                        {{ __('messages.book_now') }}
                    </button>
                </form>
            @else
                <button class="btn btn-disabled" disabled>{{ __('messages.full') }}</button>
            @endif
        @else
            <a href="{{ route('login') }}" class="btn btn-primary">
                {{ __('messages.login_to_book') }}
            </a>
        @endauth

        <a href="{{ route('classes.index') }}" class="btn btn-outline">
            {{ __('messages.back') }}
        </a>
    </div>
</div>
@endsection