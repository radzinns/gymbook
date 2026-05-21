@extends('layouts.app')
@section('title', __('messages.manage_categories'))

@section('content')
<div class="page-header">
    <h1>{{ __('messages.manage_categories') }}</h1>
</div>

<div class="form-card" style="margin-bottom: 24px;">
    <h2>{{ __('messages.add_category') }}</h2>
    <form action="{{ route('admin.categories.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label for="name">{{ __('messages.name') }}</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" required>
            @error('name') <span class="error">{{ $message }}</span> @enderror
        </div>
        <button type="submit" class="btn btn-primary">{{ __('messages.save') }}</button>
    </form>
</div>

<table class="data-table">
    <thead>
        <tr>
            <th>#</th>
            <th>{{ __('messages.name') }}</th>
            <th>{{ __('messages.classes') }}</th>
            <th>{{ __('messages.actions') }}</th>
        </tr>
    </thead>
    <tbody>
        @foreach($categories as $category)
        <tr>
            <td>{{ $category->id }}</td>
            <td>{{ $category->name }}</td>
            <td>{{ $category->classes_count }}</td>
            <td class="actions">
                <a href="{{ route('admin.categories.edit', $category) }}"
                   class="btn btn-sm btn-outline">{{ __('messages.edit') }}</a>
                <form action="{{ route('admin.categories.destroy', $category) }}" method="POST"
                      onsubmit="return confirm(this.dataset.confirm)"
                      data-confirm="{{ __('messages.confirm_delete') }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger">
                        {{ __('messages.delete') }}
                    </button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
{{ $categories->links() }}
@endsection