@extends('layouts.app')
@section('title', __('messages.classes'))

@section('content')
<div class="page-header">
    <h1>{{ __('messages.classes') }}</h1>

    <form action="{{ route('classes.index') }}" method="GET" class="filter-form">
        <select name="category" onchange="this.form.submit()">
            <option value="">{{ __('messages.all_categories') }}</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}"
                    {{ request('category') == $cat->id ? 'selected' : '' }}>
                    {{ $cat->name }}
                </option>
            @endforeach
        </select>
    </form>
</div>

@if($classes->isEmpty())
    <p class="empty-state">{{ __('messages.no_classes') }}</p>
@else
    <div class="class-grid">
        @foreach($classes as $class)
        <div class="class-card">
            <div class="class-card-header">
                <span class="badge">{{ $class->category->name }}</span>
                <span class="spots {{ $class->hasAvailableSpots() ? 'spots-available' : 'spots-full' }}">
                    {{ $class->hasAvailableSpots()
                        ? $class->confirmedBookingsCount() . '/' . $class->capacity . ' ' . __('messages.booked')
                        : __('messages.full') }}
                </span>
            </div>
            <h2>{{ $class->title }}</h2>
            <p class="instructor">👤 {{ $class->instructor }}</p>
            <p class="schedule">🕐 {{ $class->schedule_at->format('D, d M Y H:i') }}</p>
            <p class="description">{{ Str::limit($class->description, 80) }}</p>
            <a href="{{ route('classes.show', $class) }}" class="btn btn-outline">
                {{ __('messages.view_details') }}
            </a>
        </div>
        @endforeach
    </div>

    <div class="pagination">
        {{ $classes->appends(request()->query())->links() }}
    </div>
@endif
@endsection