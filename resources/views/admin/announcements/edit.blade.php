@extends('layouts.app')
@section('title', 'Edit Announcement')

@section('content')
<div class="form-card">
    <h1>✏️ Edit Announcement</h1>

    <form method="POST" action="{{ route('admin.announcements.update', $announcement) }}">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="title">Title</label>
            <input type="text" name="title" id="title" class="form-control" value="{{ old('title', $announcement->title) }}" required>
            @error('title') <p class="error-text">{{ $message }}</p> @enderror
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="category">Category</label>
                <select name="category" id="category" class="form-control" required>
                    @foreach (['General','Academic','Sports','Events','Emergency','Administration'] as $cat)
                        <option value="{{ $cat }}" {{ old('category', $announcement->category) === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                    @endforeach
                </select>
                @error('category') <p class="error-text">{{ $message }}</p> @enderror
            </div>
            <div class="form-group">
                <label for="date">Date</label>
                <input type="date" name="date" id="date" class="form-control" value="{{ old('date', $announcement->date->format('Y-m-d')) }}" min="{{ date('Y-m-d') }}" required>
                @error('date') <p class="error-text">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="form-group">
            <label for="priority">Priority</label>
            <select name="priority" id="priority" class="form-control" required>
                <option value="low" {{ old('priority', $announcement->priority) === 'low' ? 'selected' : '' }}>🟢 Low</option>
                <option value="normal" {{ old('priority', $announcement->priority) === 'normal' ? 'selected' : '' }}>🔵 Normal</option>
                <option value="high" {{ old('priority', $announcement->priority) === 'high' ? 'selected' : '' }}>🟡 High</option>
                <option value="urgent" {{ old('priority', $announcement->priority) === 'urgent' ? 'selected' : '' }}>🔴 Urgent</option>
            </select>
            @error('priority') <p class="error-text">{{ $message }}</p> @enderror
        </div>

        <div class="form-group">
            <label for="content">Content</label>
            <textarea name="content" id="content" class="form-control" required>{{ old('content', $announcement->content) }}</textarea>
            @error('content') <p class="error-text">{{ $message }}</p> @enderror
        </div>

        <div class="form-group">
            <div class="form-check">
                <input type="checkbox" name="is_published" id="is_published" value="1" {{ old('is_published', $announcement->is_published) ? 'checked' : '' }}>
                <label for="is_published">Published</label>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">💾 Save Changes</button>
            <a href="{{ route('admin.announcements.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
