@extends('layouts.admin')

@section('title', 'Edit Project')

@section('content')
<div class="admin-header">
    <h1 style="font-size: 1.875rem; font-weight: 700;">Edit Project: {{ $project->title }}</h1>
    <a href="{{ route('admin.projects.index') }}" style="color: var(--color-text-secondary); text-decoration: none;">Back to List</a>
</div>

<div class="card" style="max-width: 800px;">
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
        
        <div style="margin-top: 2rem;">
            <button type="submit" class="btn-primary" style="width: auto;">Update Project</button>
        </div>
    </form>
</div>
@endsection
