@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<div class="admin-header">
    <h1 style="font-size: 1.875rem; font-weight: 700;">Dashboard</h1>
</div>

<div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 1.5rem;">
    <!-- Simple Stats Card -->
    <div class="card">
        <h3 style="color: var(--color-text-secondary); font-size: 0.875rem; margin-bottom: 0.5rem;">Selamat Datang</h3>
        <p style="font-size: 1.5rem; font-weight: 600;">{{ Auth::user()->name }}</p>
    </div>
    
    <div class="card">
        <h3 style="color: var(--color-text-secondary); font-size: 0.875rem; margin-bottom: 0.5rem;">Status System</h3>
        <p style="font-size: 1.5rem; font-weight: 600; color: #22c55e;">Active</p>
    </div>
</div>

<div class="card" style="margin-top: 2rem;">
    <h2 style="margin-bottom: 1rem;">Action Center</h2>
    <p style="color: var(--color-text-secondary);">Fitur manajemen project akan segera hadir disini.</p>
</div>
@endsection
