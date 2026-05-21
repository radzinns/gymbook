@extends('layouts.app')
@section('title', __('messages.my_bookings'))

@section('content')
<h1>{{ __('messages.my_bookings') }}</h1>

@if($bookings->isEmpty())
    <p class="empty-state">
        {{ __('messages.no_bookings') }}
        <a href="{{ route('classes.index') }}">{{ __('messages.browse_classes') }}</a>
    </p>
@else
    <table class="data-table">
        <thead>
            <tr>
                <th>{{ __('messages.class') }}</th>
                <th>{{ __('messages.category') }}</th>
                <th>{{ __('messages.instructor') }}</th>
                <th>{{ __('messages.schedule') }}</th>
                <th>{{ __('messages.status') }}</th>
                <th>{{ __('messages.actions') }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach($bookings as $booking)
            <tr>
                <td>{{ $booking->gymClass->title }}</td>
                <td>{{ $booking->gymClass->category->name }}</td>
                <td>{{ $booking->gymClass->instructor }}</td>
                <td>{{ $booking->gymClass->schedule_at->format('d M Y H:i') }}</td>
                <td>
                    <span class="status-badge status-{{ $booking->status }}">
                        {{ __('messages.' . $booking->status) }}
                    </span>
                </td>
                <td>
                    @if($booking->status === 'confirmed')
                        <form action="{{ route('bookings.destroy', $booking) }}" method="POST"
                             onsubmit="return confirm(this.dataset.confirm)" data-confirm="{{ __('messages.confirm_cancel') }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">
                                {{ __('messages.cancel') }}
                            </button>
                        </form>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{ $bookings->links() }}
@endif
@endsection