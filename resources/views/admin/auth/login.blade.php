@extends('layouts.admin')

@section('title', 'Login Admin')

@section('content')
<div class="card" style="width: 100%; max-width: 400px;">
    <h2 style="margin-bottom: 2rem; font-size: 1.5rem; font-weight: 700;">Login Admin</h2>
    
    <form action="{{ route('admin.login.store') }}" method="POST">
        @csrf
        
        @if ($errors->any())
            <div style="color: #ef4444; margin-bottom: 1rem; font-size: 0.875rem;">
                {{ $errors->first() }}
            </div>
        @endif
        
        <div class="form-group">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-input" required autofocus>
        </div>
        
        <div class="form-group">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-input" required>
        </div>
        
        <button type="submit" class="btn-primary">Login</button>
    </form>
</div>
@endsection
