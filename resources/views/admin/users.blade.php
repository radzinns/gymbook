@extends('layouts.app')
@section('title', __('messages.manage_users'))

@section('content')
<h1>{{ __('messages.manage_users') }}</h1>

<table class="data-table">
    <thead>
        <tr>
            <th>#</th>
            <th>{{ __('messages.name') }}</th>
            <th>{{ __('messages.email') }}</th>
            <th>{{ __('messages.role') }}</th>
            <th>{{ __('messages.joined') }}</th>
        </tr>
    </thead>
    <tbody>
        @foreach($users as $user)
        <tr>
            <td>{{ $user->id }}</td>
            <td>{{ $user->name }}</td>
            <td>{{ $user->email }}</td>
            <td>
                <span class="badge badge-{{ $user->role->name }}">
                    {{ $user->role->name }}
                </span>
            </td>
            <td>{{ $user->created_at->format('d M Y') }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
{{ $users->links() }}
@endsection