@extends('layouts.app')
@section('title', 'Create Announcement')

@section('content')
<div class="form-card">
    <h1>📝 Create New Announcement</h1>

    <form method="POST" action="{{ route('admin.announcements.store') }}">
        @csrf

        <div class="form-group">
            <label for="title">Title</label>
            <input type="text" name="title" id="title" class="form-control" value="{{ old('title') }}" placeholder="Enter announcement title..." required>
            @error('title') <p class="error-text">{{ $message }}</p> @enderror
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="category">Category</label>
                <select name="category" id="category" class="form-control" required>
                    <option value="General" {{ old('category') === 'General' ? 'selected' : '' }}>General</option>
                    <option value="Academic" {{ old('category') === 'Academic' ? 'selected' : '' }}>Academic</option>
                    <option value="Sports" {{ old('category') === 'Sports' ? 'selected' : '' }}>Sports</option>
                    <option value="Events" {{ old('category') === 'Events' ? 'selected' : '' }}>Events</option>
                    <option value="Emergency" {{ old('category') === 'Emergency' ? 'selected' : '' }}>Emergency</option>
                    <option value="Administration" {{ old('category') === 'Administration' ? 'selected' : '' }}>Administration</option>
                </select>
                @error('category') <p class="error-text">{{ $message }}</p> @enderror
            </div>
            <div class="form-group">
                <label for="date">Date</label>
                <input type="date" name="date" id="date" class="form-control" value="{{ old('date', date('Y-m-d')) }}" min="{{ date('Y-m-d') }}" required>
                @error('date') <p class="error-text">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="form-group">
            <label for="priority">Priority</label>
            <select name="priority" id="priority" class="form-control" required>
                <option value="low" {{ old('priority') === 'low' ? 'selected' : '' }}>🟢 Low</option>
                <option value="normal" {{ old('priority', 'normal') === 'normal' ? 'selected' : '' }}>🔵 Normal</option>
                <option value="high" {{ old('priority') === 'high' ? 'selected' : '' }}>🟡 High</option>
                <option value="urgent" {{ old('priority') === 'urgent' ? 'selected' : '' }}>🔴 Urgent</option>
            </select>
            @error('priority') <p class="error-text">{{ $message }}</p> @enderror
        </div>

        <div class="form-group">
            <label for="content">Content</label>
            <textarea name="content" id="content" class="form-control" placeholder="Write the announcement details..." required>{{ old('content') }}</textarea>
            @error('content') <p class="error-text">{{ $message }}</p> @enderror
        </div>

        <div class="form-group">
            <div class="form-check">
                <input type="checkbox" name="is_published" id="is_published" value="1" {{ old('is_published', true) ? 'checked' : '' }}>
                <label for="is_published">Publish immediately</label>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">🚀 Publish Announcement</button>
            <a href="{{ route('admin.announcements.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
