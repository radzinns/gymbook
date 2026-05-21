@extends('layouts.app')
@section('title', __('messages.admin_dashboard'))

@section('content')
<h1>{{ __('messages.admin_dashboard') }}</h1>

<div class="stats-grid">
    <div class="stat-card">
        <span class="stat-number">{{ $stats['total_users'] }}</span>
        <span class="stat-label">{{ __('messages.total_users') }}</span>
    </div>
    <div class="stat-card">
        <span class="stat-number">{{ $stats['total_classes'] }}</span>
        <span class="stat-label">{{ __('messages.total_classes') }}</span>
    </div>
    <div class="stat-card">
        <span class="stat-number">{{ $stats['total_bookings'] }}</span>
        <span class="stat-label">{{ __('messages.total_bookings') }}</span>
    </div>
    <div class="stat-card">
        <span class="stat-number">{{ $stats['total_categories'] }}</span>
        <span class="stat-label">{{ __('messages.total_categories') }}</span>
    </div>
</div>

<div class="admin-nav">
    <a href="{{ route('admin.classes.index') }}" class="btn btn-primary">{{ __('messages.manage_classes') }}</a>
    <a href="{{ route('admin.categories.index') }}" class="btn btn-primary">{{ __('messages.manage_categories') }}</a>
    <a href="{{ route('admin.users.index') }}" class="btn btn-primary">{{ __('messages.manage_users') }}</a>
    <a href="{{ route('admin.bookings.index') }}" class="btn btn-primary">{{ __('messages.manage_bookings') }}</a>
</div>

<h2>{{ __('messages.upcoming_classes') }}</h2>
<table class="data-table">
    <thead>
        <tr>
            <th>{{ __('messages.title') }}</th>
            <th>{{ __('messages.category') }}</th>
            <th>{{ __('messages.instructor') }}</th>
            <th>{{ __('messages.schedule') }}</th>
            <th>{{ __('messages.actions') }}</th>
        </tr>
    </thead>
    <tbody>
        @foreach($upcomingClasses as $class)
        <tr>
            <td>{{ $class->title }}</td>
            <td>{{ $class->category->name }}</td>
            <td>{{ $class->instructor }}</td>
            <td>{{ $class->schedule_at->format('d M Y H:i') }}</td>
            <td>
                <a href="{{ route('admin.classes.edit', $class) }}" class="btn btn-sm btn-outline">
                    {{ __('messages.edit') }}
                </a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection