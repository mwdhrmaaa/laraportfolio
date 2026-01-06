@extends('layouts.admin')

@section('title', 'Edit Project')

@section('content')
<div class="admin-header">
    <h1 class="admin-page-title">Edit Project: {{ $project->title }}</h1>
    <a href="{{ route('admin.projects.index') }}" style="color: var(--color-text-secondary); text-decoration: none; font-size: 0.9rem;">Back to List</a>
</div>

<div class="card" style="max-width: 800px;">
    <div class="card-content">
        <form action="{{ route('admin.projects.update', $project) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="form-group">
            <label class="form-label">Title</label>
            <input type="text" name="title" class="form-input" value="{{ old('title', $project->title) }}" required>
            @error('title') <span style="color: #ef4444; font-size: 0.875rem;">{{ $message }}</span> @enderror
        </div>
        
        <div class="form-group">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-input" rows="5" required>{{ old('description', $project->description) }}</textarea>
            @error('description') <span style="color: #ef4444; font-size: 0.875rem;">{{ $message }}</span> @enderror
        </div>
        
        <div class="form-group">
            <label class="form-label">Tags (comma separated)</label>
            <input type="text" name="tags" class="form-input" value="{{ old('tags', is_array($project->tags) ? implode(', ', $project->tags) : '') }}">
        </div>
        
        <div class="form-group">
            <label class="form-label">Project Link (Optional)</label>
            <input type="url" name="link" class="form-input" value="{{ old('link', $project->link) }}">
        </div>
        
        <div style="margin-top: 2rem; display: flex; gap: 1rem; align-items: center;">
            <button type="submit" class="btn-primary" style="width: auto;">Update Project</button>
            <a href="{{ route('admin.projects.index') }}" style="color: rgba(255,255,255,0.5); text-decoration: none; font-size: 0.9rem; font-weight: 500; border: 1px solid rgba(255,255,255,0.1); padding: 0.8rem 1.5rem; border-radius: 50px; transition: all 0.3s ease;">Cancel</a>
        </div>
        </form>
    </div>
</div>
@endsection
