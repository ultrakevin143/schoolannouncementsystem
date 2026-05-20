@extends('layouts.app')
@section('title', 'Admin — Manage Announcements')

@section('content')
<div class="container">
    <div class="admin-header">
        <h1>⚙️ Manage Announcements</h1>
        <a href="{{ route('admin.announcements.create') }}" class="btn btn-primary">+ New Announcement</a>
    </div>

    @if ($announcements->isEmpty())
        <div class="empty-state">
            <div class="icon">📭</div>
            <h3>No Announcements Yet</h3>
            <p>Click "+ New Announcement" to create your first one.</p>
        </div>
    @else
        <div class="admin-list">
            @foreach ($announcements as $ann)
                <div class="admin-card" id="card-{{ $ann->id }}">
                    <div class="admin-card-accent"></div>
                    <div class="admin-card-body">
                        <div class="admin-card-left">
                            <div class="admin-card-status">
                                <span class="status-dot {{ $ann->is_published ? 'published' : 'draft' }}"></span>
                                {{ $ann->is_published ? 'Published' : 'Draft' }}
                            </div>
                            <h3 class="admin-card-title">{{ $ann->title }}</h3>
                            <div class="admin-card-meta">
                                <span class="badge badge-category">{{ $ann->category }}</span>
                                <span class="badge badge-priority-{{ $ann->priority }}">{{ ucfirst($ann->priority) }}</span>
                                <span class="admin-card-date">📅 {{ $ann->date->format('M d, Y') }}</span>
                            </div>
                        </div>
                        <div class="admin-card-actions">
                            <a href="{{ route('admin.announcements.edit', $ann) }}" class="btn btn-secondary btn-sm">✏️ Edit</a>
                            <button type="button" class="btn btn-danger btn-sm" onclick="showDeleteModal({{ $ann->id }})">🗑️ Delete</button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="pagination-wrapper">
            {{ $announcements->links() }}
        </div>
    @endif
</div>

<!-- Delete Confirmation Modal -->
<div class="modal-overlay" id="deleteModal" style="display:none;">
    <div class="modal-box">
        <div class="modal-icon">⚠️</div>
        <h3>Delete Announcement?</h3>
        <p>This action cannot be undone. The announcement will be permanently removed from the database.</p>
        <div class="modal-actions">
            <button type="button" class="btn btn-secondary" onclick="hideDeleteModal()">Cancel</button>
            <form id="deleteForm" method="POST" action="" style="margin:0;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">🗑️ Yes, Delete</button>
            </form>
        </div>
    </div>
</div>

<script>
    function showDeleteModal(id) {
        const modal = document.getElementById('deleteModal');
        const form = document.getElementById('deleteForm');
        form.action = '/admin/announcements/' + id;
        modal.style.display = 'flex';
    }
    function hideDeleteModal() {
        document.getElementById('deleteModal').style.display = 'none';
    }
    // Close modal on overlay click
    document.getElementById('deleteModal').addEventListener('click', function(e) {
        if (e.target === this) hideDeleteModal();
    });
</script>
@endsection
