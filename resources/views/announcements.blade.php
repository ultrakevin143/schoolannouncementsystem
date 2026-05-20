@extends('layouts.app')
@section('title', 'Announcements — Cordova Public College')

@section('content')
<!-- Hero with CPC background -->
<div class="hero-bg">
    <div class="hero-content">
        <h1>📢 <span class="gold-text">School</span> Announcements</h1>
        <p>Stay updated with the latest news, events, and important notices from Cordova Public College.</p>
    </div>
</div>

<div class="container">
    <!-- Filters -->
    <form method="GET" action="{{ route('announcements.index') }}" class="filters-bar" id="filter-form">
        <div class="filter-group">
            <label for="category-filter">Category</label>
            <select name="category" id="category-filter" onchange="this.form.submit()">
                <option value="all">All Categories</option>
                @foreach ($categories as $cat)
                    <option value="{{ $cat }}" {{ request('category') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                @endforeach
            </select>
        </div>
        <div class="filter-group">
            <label for="priority-filter">Priority</label>
            <select name="priority" id="priority-filter" onchange="this.form.submit()">
                <option value="all">All Priorities</option>
                <option value="low" {{ request('priority') === 'low' ? 'selected' : '' }}>Low</option>
                <option value="normal" {{ request('priority') === 'normal' ? 'selected' : '' }}>Normal</option>
                <option value="high" {{ request('priority') === 'high' ? 'selected' : '' }}>High</option>
                <option value="urgent" {{ request('priority') === 'urgent' ? 'selected' : '' }}>Urgent</option>
            </select>
        </div>
        <div class="filter-group">
            <label for="search-input">Search</label>
            <input type="text" name="search" id="search-input" class="search-input" placeholder="Search announcements..." value="{{ request('search') }}">
        </div>
    </form>

    @if ($announcements->isEmpty())
        <div class="empty-state">
            <div class="icon">📭</div>
            <h3>No Announcements Found</h3>
            <p>There are no announcements matching your criteria at the moment.</p>
        </div>
    @else
        <div class="announcement-grid">
            @foreach ($announcements as $ann)
                <article class="announcement-card">
                    <div class="card-accent"></div>
                    <div class="card-body">
                        <div class="card-meta">
                            <span class="badge badge-category">{{ $ann->category }}</span>
                            <span class="badge badge-priority-{{ $ann->priority }}">{{ ucfirst($ann->priority) }}</span>
                            <span class="card-date">{{ $ann->date->format('M d, Y') }}</span>
                        </div>
                        <h2 class="card-title">
                            <a href="{{ route('announcements.show', $ann) }}">{{ $ann->title }}</a>
                        </h2>
                        <p class="card-content">{{ $ann->content }}</p>
                    </div>
                    <div class="card-footer">
                        <a href="{{ route('announcements.show', $ann) }}" class="read-more">
                            Read more →
                        </a>
                    </div>
                </article>
            @endforeach
        </div>

        <div class="pagination-wrapper">
            {{ $announcements->withQueryString()->links() }}
        </div>
    @endif
</div>
@endsection
