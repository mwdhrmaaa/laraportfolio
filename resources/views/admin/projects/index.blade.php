@extends('layouts.admin')

@section('title', 'Manage Projects')

@section('content')
<style>
    .project-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 2rem;
    }
    
    @media (max-width: 1200px) {
        .project-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }
    
    @media (max-width: 768px) {
        .project-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="admin-header">
    <div>
        <h1 class="admin-page-title">Portfolio Projects</h1>
        <p class="admin-page-subtitle">Manage your portfolio content</p>
    </div>
    <a href="{{ route('admin.projects.create') }}" class="btn-primary" style="width: auto; text-decoration: none; padding: 0.8rem 1.5rem;">+ New Project</a>
</div>

@if(session('success'))
    <div style="background: rgba(34, 197, 94, 0.1); border: 1px solid rgba(34, 197, 94, 0.3); color: #22c55e; padding: 1rem; border-radius: 16px; margin-bottom: 2rem; backdrop-filter: blur(10px);">
        {{ session('success') }}
    </div>
@endif

<div class="project-grid">
    @foreach($projects as $project)
    <div class="card">
        <div class="card-content" style="height: 100%; display: flex; flex-direction: column; justify-content: space-between;">
            <div>
                <h3 style="font-size: 1.15rem; font-weight: 600; margin-bottom: 0.5rem; color: #fff;">{{ $project->title }}</h3>
                <p style="color: rgba(255,255,255,0.6); font-size: 0.85rem; margin-bottom: 1rem; line-height: 1.5;">{{ $project->description }}</p>
                <div class="project-tags">
                    @if(is_array($project->tags))
                        @foreach($project->tags as $tag)
                            <span class="tag" style="background: rgba(139, 69, 69, 0.15); border-color: rgba(139, 69, 69, 0.2); padding: 0.2rem 0.6rem; font-size: 0.75rem;">{{ $tag }}</span>
                        @endforeach
                    @endif
                </div>
            </div>
            
            <div style="margin-top: 1rem; padding-top: 0.75rem; border-top: 1px solid rgba(255,255,255,0.05); display: flex; justify-content: space-between; align-items: center;">
                <a href="{{ route('admin.projects.edit', $project) }}" style="color: var(--color-text-secondary); text-decoration: none; font-size: 0.85rem; font-weight: 500;">Edit Details</a>
                
                <form action="{{ route('admin.projects.destroy', $project) }}" method="POST" onsubmit="return confirm('Delete this project?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" style="background: none; border: none; color: #ef4444; font-size: 0.85rem; cursor: pointer; opacity: 0.8; font-weight: 500;">Delete</button>
                </form>
            </div>
        </div>
    </div>
    @endforeach

    @if($projects->isEmpty())
    <div style="grid-column: 1/-1; text-align: center; padding: 4rem; border: 1px dashed rgba(255,255,255,0.1); border-radius: 24px;">
        <div style="font-size: 3rem; margin-bottom: 1rem; opacity: 0.2;">📂</div>
        <p style="color: rgba(255,255,255,0.5);">No projects found. Add your first one above!</p>
    </div>
    @endif
</div>
@endsection
