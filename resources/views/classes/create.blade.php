@extends('layouts.app')
@section('title', __('messages.add_class'))

@section('content')
<div class="form-card">
    <h1>{{ __('messages.add_class') }}</h1>

    <form action="{{ route('admin.classes.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label for="title">{{ __('messages.title') }}</label>
            <input type="text" id="title" name="title" value="{{ old('title') }}" required>
            @error('title') <span class="error">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label for="description">{{ __('messages.description') }}</label>
            <textarea id="description" name="description" rows="4">{{ old('description') }}</textarea>
            @error('description') <span class="error">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label for="category_id">{{ __('messages.category') }}</label>
            <select id="category_id" name="category_id" required>
                <option value="">-- {{ __('messages.select_category') }} --</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                        {{ $cat->name }}
                    </option>
                @endforeach
            </select>
            @error('category_id') <span class="error">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label for="instructor">{{ __('messages.instructor') }}</label>
            <input type="text" id="instructor" name="instructor"
                   value="{{ old('instructor') }}" required>
            @error('instructor') <span class="error">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label for="schedule_at">{{ __('messages.schedule') }}</label>
            <input type="datetime-local" id="schedule_at" name="schedule_at"
                   value="{{ old('schedule_at') }}" required>
            @error('schedule_at') <span class="error">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label for="capacity">{{ __('messages.capacity') }}</label>
            <input type="number" id="capacity" name="capacity"
                   value="{{ old('capacity', 10) }}" min="1" max="100" required>
            @error('capacity') <span class="error">{{ $message }}</span> @enderror
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">{{ __('messages.save') }}</button>
            <a href="{{ route('admin.classes.index') }}" class="btn btn-outline">
                {{ __('messages.cancel') }}
            </a>
        </div>
    </form>
</div>
@endsection