@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<div class="admin-header">
    <div>
        <h1 class="admin-page-title">Dashboard</h1>
        <p class="admin-page-subtitle">Welcome back, {{ Auth::user()->name }}</p>
    </div>
</div>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem;">
    <!-- Stat Card 1 -->
    <div class="card">
        <div class="card-content">
            <div style="color: rgba(255,255,255,0.5); font-size: 0.875rem; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 1rem;">Total Projects</div>
            <div style="font-size: 3rem; font-weight: 700; color: #fff; line-height: 1;">{{ \App\Models\Project::count() }}</div>
            <div style="margin-top: 1.5rem;">
                 <a href="{{ route('admin.projects.index') }}" style="color: var(--color-accent); text-decoration: none; font-size: 0.9rem; display: flex; align-items: center; gap: 0.5rem;">
                    Manage Projects →
                </a>
            </div>
        </div>
    </div>

    <!-- Quick Action Card -->
    <div class="card" style="display: flex; flex-direction: column; justify-content: center; align-items: start;">
        <div class="card-content">
            <h3 style="font-size: 1.25rem; font-weight: 600; margin-bottom: 0.5rem;">Quick Actions</h3>
            <p style="color: rgba(255,255,255,0.6); margin-bottom: 1.5rem; font-size: 0.95rem;">Add new work to your portfolio instantly.</p>
            <a href="{{ route('admin.projects.create') }}" class="btn-primary" style="width: auto; text-decoration: none; padding: 0.8rem 1.5rem;">+ Create Project</a>
        </div>
    </div>
</div>
@endsection
