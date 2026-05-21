@extends('layouts.app')
@section('title', __('messages.manage_classes'))

@section('content')
<div class="page-header">
    <h1>{{ __('messages.manage_classes') }}</h1>
    <a href="{{ route('admin.classes.create') }}" class="btn btn-primary">
        + {{ __('messages.add_class') }}
    </a>
</div>

<table class="data-table">
    <thead>
        <tr>
            <th>{{ __('messages.title') }}</th>
            <th>{{ __('messages.category') }}</th>
            <th>{{ __('messages.instructor') }}</th>
            <th>{{ __('messages.schedule') }}</th>
            <th>{{ __('messages.capacity') }}</th>
            <th>{{ __('messages.actions') }}</th>
        </tr>
    </thead>
    <tbody>
        @foreach($classes as $class)
        <tr>
            <td>{{ $class->title }}</td>
            <td>{{ $class->category->name }}</td>
            <td>{{ $class->instructor }}</td>
            <td>{{ $class->schedule_at->format('d M Y H:i') }}</td>
            <td>{{ $class->confirmedBookingsCount() }}/{{ $class->capacity }}</td>
            <td class="actions">
                <a href="{{ route('admin.classes.edit', $class) }}"
                   class="btn btn-sm btn-outline">{{ __('messages.edit') }}</a>