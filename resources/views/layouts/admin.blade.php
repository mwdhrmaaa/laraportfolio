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
        :root {
            --font-sans: 'Inter', sans-serif;
            --color-text-primary: #ffffff;
            --color-text-secondary: rgba(255, 255, 255, 0.7);
            --color-text-muted: rgba(255, 255, 255, 0.45);
        }

        body {
            background-color: #050505;
            background-image: radial-gradient(circle at 50% 0%, #2b0307 0%, #050505 50%);
            min-height: 100vh;
            font-family: var(--font-sans);
            color: var(--color-text-primary);
        }
        
        button, input, textarea, select {
            font-family: var(--font-sans);
        }
        
        .admin-sidebar {
            width: 280px;
            background: linear-gradient(180deg, #1a0505 0%, #050505 100%);
            border-right: 1px solid rgba(255, 100, 100, 0.1);
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            display: flex;
            flex-direction: column;
            padding: var(--spacing-md);
            backdrop-filter: blur(20px);
        }
        
        .admin-main {
            margin-left: 280px;
            padding: 2rem 1rem 3rem 1rem;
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
            padding: 0.8rem 1.25rem;
            color: var(--color-text-secondary);
            text-decoration: none;
            border-radius: 16px;
            transition: all 0.3s ease;
            font-weight: 500;
            border: 1px solid transparent;
            font-size: 0.95rem;
        }
        
        .admin-nav-item:hover, .admin-nav-item.active {
            background: rgba(139, 69, 69, 0.1);
            color: #fff;
            border-color: rgba(139, 69, 69, 0.2);
            transform: translateX(4px);
        }
        
        .admin-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: none;
            margin-bottom: 3.5rem;
            padding-bottom: 0;
        }

        .admin-page-title {
            font-size: 1.3rem;
            font-weight: 800;
            color: white;
            margin: 0;
            letter-spacing: -0.01em;
        }

        .admin-page-subtitle {
            color: rgba(255,255,255,0.6);
            font-size: 0.9rem;
            margin-top: 0.25rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-label {
            display: block;
            margin-bottom: 0.75rem;
            font-size: 0.925rem;
            font-weight: 500;
            color: #ccc;
        }

        .form-input {
            width: 100%;
            padding: 1rem 1.25rem;
            background: rgba(0, 0, 0, 0.3);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 16px;
            color: white;
            font-family: inherit;
            transition: all 0.3s ease;
        }

        .form-input:focus {
            outline: none;
            border-color: var(--color-accent);
            background: rgba(139, 69, 69, 0.05);
            box-shadow: 0 0 0 4px rgba(139, 69, 69, 0.1);
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #8b4545 0%, #5a2e2e 100%);
            color: white;
            padding: 1rem 2rem;
            border-radius: 50px;
            border: none;
            cursor: pointer;
            font-weight: 600;
            width: 100%;
            transition: all 0.3s ease;
            box-shadow: 0 10px 20px -5px rgba(139, 69, 69, 0.3);
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 25px -5px rgba(139, 69, 69, 0.4);
            filter: brightness(110%);
        }
        
        .card {
            background: linear-gradient(180deg, #1a0505 0%, #050505 100%);
            border: 1px solid rgba(255, 100, 100, 0.1);
            border-radius: 24px;
            padding: 1.5rem;
            box-shadow: 0 20px 40px -10px rgba(0,0,0,0.5);
            position: relative;
            overflow: hidden;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        .card:hover {
            transform: translateY(-8px);
            border-color: rgba(139, 69, 69, 0.95);
            box-shadow: 0 30px 60px -12px rgba(0,0,0,0.8), 
                        0 0 40px 8px rgba(139, 69, 69, 0.6);
        }

        .card-content {
            position: relative;
            z-index: 2;
        }

        .card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(255, 100, 100, 0.2), transparent);
        }

        /* Table Styling */
        th {
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            font-size: 0.75rem;
        }
        
        td {
            vertical-align: middle;
        }
    </style>
</head>
<body>
    @auth
        <aside class="admin-sidebar" style="padding: 2rem 0.5rem 2rem 0.25rem;">
            <div style="font-size: 1.3rem; font-weight: 800; color: white; padding: 0 1rem; margin-bottom: 2rem; letter-spacing: -0.01em;">Admin Panel</div>
            
            <nav class="admin-nav" style="padding: 0; gap: 0.5rem;">
                <a href="{{ route('admin.dashboard.index') }}" class="admin-nav-item {{ request()->routeIs('admin.dashboard.*') ? 'active' : '' }}" style="padding: 0.85rem 0.5rem;">
                    Dashboard
                </a>
                <a href="{{ route('admin.projects.index') }}" class="admin-nav-item {{ request()->routeIs('admin.projects.*') ? 'active' : '' }}" style="padding: 0.85rem 0.5rem;">
                    Portfolio Projects
                </a>
            </nav>
            
            <div style="margin-top: auto; padding: 0;">
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="admin-nav-item" style="width: 100%; background: rgba(239, 68, 68, 0.03); border: 1px solid rgba(239, 68, 68, 0.08); color: #ef4444; cursor: pointer; text-align: left; padding: 0.85rem 0.5rem; justify-content: center; font-size: 0.9rem;">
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
