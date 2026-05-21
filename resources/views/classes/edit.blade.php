@extends('layouts.app')
@section('title', __('messages.edit_class'))

@section('content')
<div class="form-card">
    <h1>{{ __('messages.edit_class') }}: {{ $class->title }}</h1>

    <form action="{{ route('admin.classes.update', $class) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="title">{{ __('messages.title') }}</label>
            <input type="text" id="title" name="title"
                   value="{{ old('title', $class->title) }}" required>
            @error('title') <span class="error">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label for="description">{{ __('messages.description') }}</label>
            <textarea id="description" name="description" rows="4">{{ old('description', $class->description) }}</textarea>
        </div>

        <div class="form-group">
            <label for="category_id">{{ __('messages.category') }}</label>
            <select id="category_id" name="category_id" required>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}"
                        {{ old('category_id', $class->category_id) == $cat->id ? 'selected' : '' }}>
                        {{ $cat->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="instructor">{{ __('messages.instructor') }}</label>
            <input type="text" id="instructor" name="instructor"
                   value="{{ old('instructor', $class->instructor) }}" required>
        </div>

        <div class="form-group">
            <label for="schedule_at">{{ __('messages.schedule') }}</label>
            <input type="datetime-local" id="schedule_at" name="schedule_at"
                   value="{{ old('schedule_at', $class->schedule_at->format('Y-m-d\TH:i')) }}" required>
        </div>

        <div class="form-group">
            <label for="capacity">{{ __('messages.capacity') }}</label>
            <input type="number" id="capacity" name="capacity"
                   value="{{ old('capacity', $class->capacity) }}" min="1" max="100" required>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">{{ __('messages.update') }}</button>
            <a href="{{ route('admin.classes.index') }}" class="btn btn-outline">
                {{ __('messages.cancel') }}
            </a>
        </div>
    </form>
</div>
@endsection