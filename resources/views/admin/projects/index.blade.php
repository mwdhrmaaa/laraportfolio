@extends('layouts.admin')

@section('title', 'Manage Projects')

@section('content')
<div class="admin-header">
    <h1 style="font-size: 1.875rem; font-weight: 700;">Projects</h1>
    <a href="{{ route('admin.projects.create') }}" class="btn-primary" style="width: auto; text-decoration: none;">Add New Project</a>
</div>

@if(session('success'))
    <div style="background-color: rgba(34, 197, 94, 0.1); border: 1px solid #22c55e; color: #22c55e; padding: 1rem; border-radius: var(--radius-md); margin-bottom: 2rem;">
        {{ session('success') }}
    </div>
@endif

<div class="card">
    <table style="width: 100%; border-collapse: collapse; text-align: left;">
        <thead>
            <tr style="border-bottom: 1px solid var(--color-border);">
                <th style="padding: 1rem; color: var(--color-text-secondary); width: 40%">Title</th>
                <th style="padding: 1rem; color: var(--color-text-secondary);">Tags</th>
                <th style="padding: 1rem; color: var(--color-text-secondary); text-align: right;">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($projects as $project)
            <tr style="border-bottom: 1px solid rgba(255,255,255,0.05);">
                <td style="padding: 1rem;">
                    <div style="font-weight: 500;">{{ $project->title }}</div>
                    <div style="font-size: 0.875rem; color: var(--color-text-secondary); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 300px;">
                        {{ Str::limit($project->description, 50) }}
                    </div>
                </td>
                <td style="padding: 1rem;">
                    <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
                        @if(is_array($project->tags))
                            @foreach($project->tags as $tag)
                                <span style="background: rgba(255,255,255,0.1); padding: 0.25rem 0.5rem; border-radius: 4px; font-size: 0.75rem;">{{ $tag }}</span>
                            @endforeach
                        @endif
                    </div>
                </td>
                <td style="padding: 1rem; text-align: right;">
                    <a href="{{ route('admin.projects.edit', $project) }}" style="color: var(--color-text-primary); margin-right: 1rem; text-decoration: none;">Edit</a>
                    <form action="{{ route('admin.projects.destroy', $project) }}" method="POST" style="display: inline-block;" onsubmit="return confirm('Are you sure?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" style="background: none; border: none; color: #ef4444; cursor: pointer;">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
            
            @if($projects->isEmpty())
            <tr>
                <td colspan="3" style="padding: 2rem; text-align: center; color: var(--color-text-secondary);">
                    No projects found.
                </td>
            </tr>
            @endif
        </tbody>
    </table>
</div>
@endsection
