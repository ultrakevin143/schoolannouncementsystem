<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Cordova Public College — School Announcement System">
    <title>@yield('title', 'CPC — School Announcement System')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="icon" href="{{ asset('images/cpc-logo.jpg') }}" type="image/jpeg">
</head>
<body>
    <nav class="navbar">
        <div class="navbar-inner">
            <a href="{{ url('/') }}" class="navbar-brand">
                <img src="{{ asset('images/cpc-logo.jpg') }}" alt="CPC Logo">
                <div class="brand-text">
                    <span class="brand-name">Cordova Public College</span>
                    <span class="brand-sub">School Announcement System</span>
                </div>
            </a>
            <ul class="navbar-nav">
                <li><a href="{{ route('announcements.index') }}" class="{{ request()->routeIs('announcements.*') ? 'active' : '' }}">Announcements</a></li>
                @auth
                    <li><a href="{{ route('admin.announcements.index') }}" class="{{ request()->routeIs('admin.*') ? 'active' : '' }}">Admin</a></li>
                    <li style="display: flex; align-items: center; gap: 0.75rem; margin-left: 0.5rem;">
                        <span style="color: white; opacity: 0.85; font-size: 0.9rem;">{{ Auth::user()->name }}</span>
                        <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                            @csrf
                            <button type="submit" style="background: transparent; border: 1px solid rgba(255,255,255,0.4); color: white; padding: 0.3rem 0.6rem; border-radius: 4px; font-size: 0.8rem; cursor: pointer; transition: all 0.2s;">Logout</button>
                        </form>
                    </li>
                @else
                    <li><a href="{{ route('login') }}" class="{{ request()->routeIs('login') ? 'active' : '' }}">Login</a></li>
                @endauth
            </ul>
        </div>
    </nav>
    @if (session('success'))
        <div class="container" id="toast-container">
            <div class="alert alert-success" style="margin-top:1.5rem; background:#16a34a; color:white; padding:12px; border-radius:8px; text-align:center;">
                {{ session('success') }}
            </div>
        </div>
        <script>
            // Automatically hide the notification after 3 seconds
            setTimeout(function() {
                let toast = document.getElementById('toast-container');
                if(toast) {
                    toast.style.transition = 'opacity 0.5s ease';
                    toast.style.opacity = '0';
                    setTimeout(() => toast.remove(), 500); // Remove from DOM after fade out
                }
            }, 3000);
        </script>
    @endif
    @yield('content')
    <footer class="footer">
        <p>&copy; {{ date('Y') }} <strong>Cordova Public College</strong> — Cordova, Cebu, Philippines. Servire Populum.</p>
    </footer>
</body>
</html>
