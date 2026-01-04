<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'Admin Dashboard')</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Styles -->
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        <?php echo file_get_contents(resource_path('css/app.css')); ?>
        
        /* Admin Specific Overrides */
        body {
            background-color: #050505;
        }
        
        .admin-sidebar {
            width: 280px;
            background-color: #0f0f0f;
            border-right: 1px solid var(--color-border);
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            display: flex;
            flex-direction: column;
            padding: var(--spacing-md);
        }
        
        .admin-main {
            margin-left: 280px;
            padding: var(--spacing-lg);
            min-height: 100vh;
        }
        
        .admin-nav {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
            margin-top: 2rem;
        }
        
        .admin-nav-item {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.75rem 1rem;
            color: var(--color-text-secondary);
            text-decoration: none;
            border-radius: var(--radius-md);
            transition: all 0.2s;
        }
        
        .admin-nav-item:hover, .admin-nav-item.active {
            background-color: rgba(255, 255, 255, 0.05);
            color: var(--color-text-primary);
        }
        
        .admin-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-bottom: var(--spacing-lg);
            margin-bottom: var(--spacing-lg);
            border-bottom: 1px solid var(--color-border);
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-label {
            display: block;
            margin-bottom: 0.5rem;
            font-size: 0.875rem;
            color: var(--color-text-secondary);
        }

        .form-input {
            width: 100%;
            padding: 0.75rem;
            background-color: rgba(255, 255, 255, 0.05);
            border: 1px solid var(--color-border);
            border-radius: var(--radius-md);
            color: white;
            font-family: inherit;
        }

        .form-input:focus {
            outline: none;
            border-color: var(--color-accent);
        }
        
        .btn-primary {
            background-color: var(--color-accent);
            color: white;
            padding: 0.75rem 1.5rem;
            border-radius: var(--radius-md);
            border: none;
            cursor: pointer;
            font-weight: 500;
            width: 100%;
        }
        
        .card {
            background-color: #0f0f0f;
            border: 1px solid var(--color-border);
            border-radius: var(--radius-lg);
            padding: 1.5rem;
        }
    </style>
</head>
<body>
    @auth
        <aside class="admin-sidebar">
            <div style="font-size: 1.25rem; font-weight: 700; color: white;">Admin Panel</div>
            
            <nav class="admin-nav">
                <a href="{{ route('admin.dashboard.index') }}" class="admin-nav-item {{ request()->routeIs('admin.dashboard.*') ? 'active' : '' }}">
                    Dashboard
                </a>
                <a href="{{ route('admin.projects.index') }}" class="admin-nav-item {{ request()->routeIs('admin.projects.*') ? 'active' : '' }}">
                    Portfolio Projects
                </a>
            </nav>
            
            <div style="margin-top: auto;">
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="admin-nav-item" style="width: 100%; background: none; border: none; cursor: pointer; text-align: left;">
                        Logout
                    </button>
                </form>
            </div>
        </aside>

        <main class="admin-main">
            @yield('content')
        </main>
    @else
        <main style="min-height: 100vh; display: flex; align-items: center; justify-content: center;">
            @yield('content')
        </main>
    @endauth
</body>
</html>
