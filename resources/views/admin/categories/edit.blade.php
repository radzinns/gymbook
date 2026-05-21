@extends('layouts.app')
@section('title', __('messages.edit_category'))

@section('content')
<div class="form-card">
    <h1>{{ __('messages.edit_category') }}: {{ $category->name }}</h1>

    <form action="{{ route('admin.categories.update', $category) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="name">{{ __('messages.name') }}</label>
            <input type="text" id="name" name="name"
                   value="{{ old('name', $category->name) }}" required>
            @error('name') <span class="error">{{ $message }}</span> @enderror
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">{{ __('messages.update') }}</button>
            <a href="{{ route('admin.categories.index') }}" class="btn btn-outline">
                {{ __('messages.cancel') }}
            </a>
        </div>
    </form>
</div>
@endsection