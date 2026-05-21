@extends('layouts.app')
@section('title', __('messages.manage_bookings'))

@section('content')
<h1>{{ __('messages.manage_bookings') }}</h1>

<table class="data-table">
    <thead>
        <tr>
            <th>#</th>
            <th>{{ __('messages.name') }}</th>
            <th>{{ __('messages.class') }}</th>
            <th>{{ __('messages.schedule') }}</th>
            <th>{{ __('messages.status') }}</th>
            <th>{{ __('messages.joined') }}</th>
        </tr>
    </thead>
    <tbody>
        @foreach($bookings as $booking)
        <tr>
            <td>{{ $booking->id }}</td>
            <td>{{ $booking->user->name }}</td>
            <td>{{ $booking->gymClass->title }}</td>
            <td>{{ $booking->gymClass->schedule_at->format('d M Y H:i') }}</td>
            <td>
                <span class="status-badge status-{{ $booking->status }}">
                    {{ __('messages.' . $booking->status) }}
                </span>
            </td>
            <td>{{ $booking->created_at->format('d M Y') }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
{{ $bookings->links() }}
@endsection