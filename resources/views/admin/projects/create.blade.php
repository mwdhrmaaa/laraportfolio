@extends('layouts.admin')

@section('title', 'Add New Project')

@section('content')
<div class="admin-header">
    <h1 style="font-size: 1.875rem; font-weight: 700;">Add New Project</h1>
    <a href="{{ route('admin.projects.index') }}" style="color: var(--color-text-secondary); text-decoration: none;">Back to List</a>
</div>

<div class="card" style="max-width: 800px;">
    <form action="{{ route('admin.projects.store') }}" method="POST">
        @csrf
        
        <div class="form-group">
            <label class="form-label">Title</label>
            <input type="text" name="title" class="form-input" value="{{ old('title') }}" required>
            @error('title') <span style="color: #ef4444; font-size: 0.875rem;">{{ $message }}</span> @enderror
        </div>
        
        <div class="form-group">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-input" rows="5" required>{{ old('description') }}</textarea>
            @error('description') <span style="color: #ef4444; font-size: 0.875rem;">{{ $message }}</span> @enderror
        </div>
        
        <div class="form-group">
            <label class="form-label">Tags (comma separated, e.g. Laravel, React)</label>
            <input type="text" name="tags" class="form-input" value="{{ old('tags') }}" placeholder="Laravel, Vue.js, Tailwind">
        </div>
        
        <div class="form-group">
            <label class="form-label">Project Link (Optional)</label>
            <input type="url" name="link" class="form-input" value="{{ old('link') }}">
        </div>
        
        <div style="margin-top: 2rem;">
            <button type="submit" class="btn-primary" style="width: auto;">Create Project</button>
        </div>
    </form>
</div>
@endsection
