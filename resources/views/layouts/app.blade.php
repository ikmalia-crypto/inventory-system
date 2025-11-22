<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Inventory System</title>
    <link rel="stylesheet" href="/css/inventory.css">
</head>
<body>
    <div class="container">
        <div class="site-title" style="position:relative">
            @auth
            <button id="sidebarToggle" class="sidebar-toggle" aria-label="Toggle sidebar" aria-expanded="true">☰</button>
            @endauth
            <div class="site-logo" aria-hidden>
                <!-- simple box logo -->
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <rect x="3" y="3" width="18" height="18" rx="4" fill="white" fill-opacity="0.14"/>
                    <path d="M7 12h10M7 8h10M7 16h6" stroke="white" stroke-opacity="0.95" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>

            <div>
                <h1>Inventory System</h1>
                <div class="site-desc">Kelola produk, pergerakan stok, dan laporan secara efisien.</div>
            </div>
        </div>

        <div class="layout-body">
            @auth
            <aside class="sidebar">
                <div class="sidebar-profile">
                    @auth
                        @php
                            $name = auth()->user()->name ?? 'User';
                            $initials = collect(explode(' ', $name))->map(fn($p)=> strtoupper(substr($p,0,1)))->take(2)->join('');
                        @endphp
                        <div class="avatar">{{ $initials }}</div>
                        <div class="profile-name">{{ $name }}</div>
                    @else
                        <a class="btn" href="/login">Login</a>
                    @endauth
                </div>

                <nav class="sidebar-nav">
    <a href="/dashboard" class="{{ request()->is('dashboard') ? 'active' : '' }}">Dashboard</a>
    <a href="/inventory/products" class="{{ request()->is('inventory/products*') ? 'active' : '' }}">Produk</a>
    <a href="/inventory/stock" class="{{ request()->is('inventory/stock*') ? 'active' : '' }}">Stok</a>
    <a href="/inventory/reports" class="{{ request()->is('inventory/reports*') ? 'active' : '' }}">Laporan</a>
    
    @auth
        <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a>
        <form id="logout-form" method="post" action="/logout" style="display: none;">
            @csrf
        </form>
    @endauth
</nav>
            </aside>
            @endauth

            <main class="main-content">
                <div class="content-inner">
                    <div class="page-title">@yield('pageTitle', 'Dashboard')</div>
                    @include('partials.flash')
                    @yield('content')
                </div>
            </main>
        </div>
    </div>
</div>

<script>
document.addEventListener('click', function(e){
    const btn = document.getElementById('profileToggle');
    const dd = document.getElementById('profileDropdown');
    if (!btn || !dd) return;
    if (btn.contains(e.target)) {
        const show = dd.classList.toggle('show');
        btn.setAttribute('aria-expanded', show ? 'true' : 'false');
        return;
    }
    if (!dd.contains(e.target)) {
        dd.classList.remove('show');
        btn.setAttribute('aria-expanded','false');
    }
});
document.addEventListener('keydown', function(e){
    if (e.key === 'Escape'){
        const dd = document.getElementById('profileDropdown');
        const btn = document.getElementById('profileToggle');
        if (dd) dd.classList.remove('show');
        if (btn) btn.setAttribute('aria-expanded','false');
    }
});

// Sidebar toggle: persist state in localStorage
(function(){
    const toggle = document.getElementById('sidebarToggle');
    const body = document.body;
    const key = 'sidebarCollapsed';
    if (!toggle) return;
    const saved = localStorage.getItem(key) === '1';
    if (saved) {
        body.classList.add('sidebar-collapsed');
        toggle.setAttribute('aria-expanded','false');
    } else {
        toggle.setAttribute('aria-expanded','true');
    }
    toggle.addEventListener('click', function(){
        const collapsed = body.classList.toggle('sidebar-collapsed');
        toggle.setAttribute('aria-expanded', collapsed ? 'false' : 'true');
        localStorage.setItem(key, collapsed ? '1' : '0');
    });
        // keyboard shortcut: Ctrl/Cmd + B to toggle sidebar
        document.addEventListener('keydown', function(e){
            if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'b'){
                e.preventDefault();
                const collapsed = body.classList.toggle('sidebar-collapsed');
                toggle.setAttribute('aria-expanded', collapsed ? 'false' : 'true');
                localStorage.setItem(key, collapsed ? '1' : '0');
            }
        });
})();
</script>
</body>
</html>
