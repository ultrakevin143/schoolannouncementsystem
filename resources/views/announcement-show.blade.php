@extends('layouts.app')
@section('title', $announcement->title . ' — School Announcements')

@section('content')
<div class="article-container">
    <a href="{{ route('announcements.index') }}" class="article-back">← Back to Announcements</a>

    <div class="article-header">
        <div class="card-meta" style="margin-bottom: 1rem;">
            <span class="badge badge-category">{{ $announcement->category }}</span>
            <span class="badge badge-priority-{{ $announcement->priority }}">{{ ucfirst($announcement->priority) }}</span>
            <span class="card-date">{{ $announcement->date->format('F d, Y') }}</span>
        </div>
        <h1>{{ $announcement->title }}</h1>
    </div>

    <div class="article-body">
        <p>{{ $announcement->content }}</p>
    </div>
</div>
@endsection
