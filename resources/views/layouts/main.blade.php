<?php use Illuminate\Support\Facades\DB; $waNumber = DB::table('site_settings')->where('key', 'whatsapp_number')->first()?->value ?? '27622131095'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="robots" content="noindex, nofollow">
    <meta http-equiv="Content-Security-Policy" content="default-src 'self'; script-src 'self' 'unsafe-inline' https://cdn.jsdelivr.net https://cdnjs.cloudflare.com; style-src 'self' 'unsafe-inline' https://fonts.googleapis.com; font-src 'self' https://fonts.gstatic.com; img-src 'self' data: https:; connect-src 'self' https:;">
    <meta http-equiv="X-Content-Type-Options" content="nosniff">
    <meta http-equiv="X-Frame-Options" content="DENY">
    <meta name="referrer" content="strict-origin-when-cross-origin">
    <title>@yield('title', 'SocialViralHub')</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    @stack('styles')
    <style>
* { margin: 0; padding: 0; box-sizing: border-box; max-width: 100%; }
        html, body { max-width: 100vw; overflow-x: hidden; }
        body { font-family: 'Poppins', sans-serif; background: linear-gradient(135deg, #0a0e27 0%, #1a237e 50%, #0d1b2a 100%); min-height: 100vh; width: 100%; overflow-x: hidden; }
        
        .app-container { display: flex; min-height: 100vh; width: 100%; max-width: 100vw; overflow: hidden; }
        
.sidebar {
            width: 280px;
            min-width: 280px;
            background: rgba(0, 0, 0, 0.4);
            backdrop-filter: blur(20px);
            border-right: 1px solid rgba(255, 255, 255, 0.1);
            padding: 1.5rem;
            display: flex;
            flex-direction: column;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
            z-index: 100;
        }
        
        .sidebar-logo {
            font-size: 1.5rem;
            font-weight: 800;
            background: linear-gradient(135deg, #00d2ff, #8a2be2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        
        .sidebar-user {
            background: rgba(255,255,255,0.05);
            border-radius: 12px;
            padding: 1rem;
            margin-bottom: 1.5rem;
        }
        
        .sidebar-user .name { color: white; font-weight: 600; font-size: 0.95rem; }
        .sidebar-user .email { color: rgba(255,255,255,0.5); font-size: 0.8rem; margin-top: 2px; }
        .sidebar-user .badge { 
            display: inline-block; 
            padding: 3px 10px; 
            border-radius: 20px; 
            font-size: 0.7rem; 
            margin-top: 8px;
            text-transform: uppercase;
            font-weight: 600;
        }
        .badge-admin { background: linear-gradient(135deg, #8a2be2, #ff0080); color: white; }
        .badge-user { background: linear-gradient(135deg, #00d2ff, #00ff88); color: white; }
        
        .sidebar-menu { flex: 1; }
        .sidebar-menu h4 {
            color: rgba(255,255,255,0.4);
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 1rem;
            margin-top: 1rem;
        }
        .sidebar-menu h4:first-child { margin-top: 0; }
        
        .sidebar-menu a {
            display: flex;
            align-items: center;
            gap: 12px;
            color: rgba(255,255,255,0.7);
            text-decoration: none;
            padding: 12px 15px;
            border-radius: 10px;
            margin-bottom: 5px;
            transition: all 0.3s;
            font-size: 0.9rem;
        }
        
        .sidebar-menu a:hover, .sidebar-menu a.active {
            background: rgba(0, 210, 255, 0.15);
            color: #00d2ff;
        }
        
        .sidebar-menu a.active { border-left: 3px solid #00d2ff; }
        
        .sidebar-menu .icon { font-size: 1.2rem; width: 24px; text-align: center; }
        
        .sidebar-footer { 
            border-top: 1px solid rgba(255,255,255,0.1); 
            padding-top: 1rem;
            margin-top: auto;
        }
        
        .sidebar-footer a {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #ff6b6b;
            text-decoration: none;
            padding: 12px 15px;
            border-radius: 10px;
            transition: all 0.3s;
            font-size: 0.9rem;
        }
        
        .sidebar-footer a:hover { background: rgba(255,107,107,0.15); }
        
.main-content {
            flex: 1;
            margin-left: 280px;
            padding: 2rem;
            width: 100%;
            box-sizing: border-box;
            padding-right: 2rem;
        }
        
        .page-header { 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            margin-bottom: 2rem; 
        }
        .page-header h1 { color: white; font-size: 1.8rem; }
        
        .card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 15px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
        }
        
        .card h2 { color: white; font-size: 1.2rem; margin-bottom: 1rem; }
        
        .btn {
            padding: 0.7rem 1.5rem;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            border: none;
            cursor: pointer;
            transition: all 0.3s;
            display: inline-block;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #00d2ff, #8a2be2);
            color: white;
        }
        
        .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 5px 20px rgba(0, 210, 255, 0.4); }
        
        .btn-secondary {
            background: rgba(255,255,255,0.1);
            color: white;
        }
        
        .form-group { margin-bottom: 1rem; }
        .form-group label { display: block; color: white; margin-bottom: 0.5rem; font-weight: 500; }
        .form-group input, .form-group select, .form-group textarea {
            width: 100%;
            padding: 0.8rem 1rem;
            border: 2px solid rgba(255,255,255,0.1);
            border-radius: 10px;
            background: rgba(255,255,255,0.1);
            color: white;
            font-family: inherit;
        }
        
        .form-group select option {
            background: #0a0e27;
            color: white;
        }
        
        .form-group input:focus, .form-group select:focus, .form-group textarea:focus {
            outline: none;
            border-color: #00d2ff;
        }
        
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px 15px; text-align: left; border-bottom: 1px solid rgba(255,255,255,0.1); }
        th { color: rgba(255,255,255,0.6); font-weight: 500; font-size: 0.85rem; }
        td { color: white; }
        tr:hover td { background: rgba(255,255,255,0.03); }
        
        .status-badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
        }
        
        .status-pending { background: rgba(255, 193, 7, 0.2); color: #ffc107; }
        .status-approved { background: rgba(0, 255, 107, 0.2); color: #00ff6b; }
        .status-rejected { background: rgba(255, 107, 107, 0.2); color: #ff6b6b; }
        .status-active { background: rgba(0, 210, 255, 0.2); color: #00d2ff; }
        
.stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        
        .dashboard-stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1.5rem;
            margin-bottom: 2rem;
            width: 100%;
            max-width: 100%;
        }
        
        .stats-row {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
            margin-bottom: 2rem;
            width: 100%;
            box-sizing: border-box;
        }
        
        .stats-row .stat-card {
            flex: 1 1 calc(25% - 0.75rem);
            min-width: 180px;
            max-width: 25%;
            box-sizing: border-box;
        }
        
        .stats-row .card {
            width: 100%;
            box-sizing: border-box;
        }
        
        .dashboard-card {
            width: 100%;
            max-width: 100%;
        }
        
        .stat-card {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 15px;
            padding: 1.5rem;
        }
        
        .stat-card h3 { color: rgba(255, 255, 255, 0.7); font-size: 0.9rem; margin-bottom: 0.5rem; }
        .stat-card .value { color: white; font-size: 2rem; font-weight: 700; }
        .stat-card .value span {
            background: linear-gradient(135deg, #00d2ff, #8a2be2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        .success { background: rgba(0,255,107,0.2); border: 1px solid #00ff6b; color: #00ff6b; padding: 1rem; border-radius: 10px; margin-bottom: 1rem; }
        .error { background: rgba(255,107,107,0.2); border: 1px solid #ff6b6b; color: #ff6b6b; padding: 1rem; border-radius: 10px; margin-bottom: 1rem; }
        
        .referral-box {
            background: linear-gradient(135deg, rgba(0,210,255,0.1), rgba(138,43,226,0.1));
            border: 2px solid rgba(0,210,255,0.3);
            border-radius: 15px;
            padding: 1.5rem;
            text-align: center;
        }
        
        .referral-box h3 { color: white; margin-bottom: 1rem; }
        .referral-link {
            display: flex;
            align-items: center;
            background: rgba(0,0,0,0.3);
            border-radius: 10px;
            padding: 0.5rem;
            margin-top: 1rem;
        }
        
        .referral-link input {
            flex: 1;
            background: transparent;
            border: none;
            color: #00d2ff;
            font-size: 0.95rem;
            padding: 0 1rem;
        }
        
        .referral-link button {
            background: linear-gradient(135deg, #00d2ff, #8a2be2);
            color: white;
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            cursor: pointer;
        }
        
        .balance-display {
            background: linear-gradient(135deg, #00d2ff, #8a2be2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-size: 1.5rem;
            font-weight: 700;
        }
        
        .notification-icon {
            position: relative;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            border-radius: 10px;
            background: rgba(255,255,255,0.1);
            color: white;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .notification-icon:hover {
            background: rgba(0,210,255,0.2);
            color: #00d2ff;
        }
        
        .notification-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background: #ff6b6b;
            color: white;
            font-size: 0.7rem;
            font-weight: 700;
            min-width: 18px;
            height: 18px;
            border-radius: 9px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .sidebar-user-info {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
        }
    </style>
    @yield('extra_styles')
</head>
<body>
    <div class="app-container">
        <aside class="sidebar">
            <a href="{{ route('dashboard') }}" class="sidebar-logo">
                <img src="{{ asset('logo.svg') }}" alt="SocialViralHub" style="height: 35px;">
            </a>
            
            <div class="sidebar-user">
                <div class="sidebar-user-info">
                    <div>
                        <div class="name">{{ auth()->user()->name }}</div>
                        <div class="email">{{ auth()->user()->email }}</div>
                        <span class="badge {{ auth()->user()->role === 'admin' ? 'badge-admin' : 'badge-user' }}">
                            {{ auth()->user()->role === 'admin' ? 'Admin' : 'User' }}
                        </span>
                    </div>
                    @if(auth()->user()->role !== 'admin')
                    <a href="{{ route('notifications') }}" class="notification-icon">
                        🔔
                        @php $unreadCount = auth()->user()->notifications()->where('is_read', false)->count(); @endphp
                        @if($unreadCount > 0)
                        <span class="notification-badge">{{ $unreadCount }}</span>
                        @endif
                    </a>
                    @endif
                </div>
            </div>
            
            <div class="sidebar-menu">
                @if(auth()->user()->role === 'admin')
                    <h4>Admin Panel</h4>
                    <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <span class="icon">📊</span> Dashboard
                    </a>
                    <a href="{{ route('admin.services') }}" class="{{ request()->routeIs('admin.services') ? 'active' : '' }}">
                        <span class="icon">⚙️</span> Services
                    </a>
                    <a href="{{ route('admin.deposits') }}" class="{{ request()->routeIs('admin.deposits') ? 'active' : '' }}">
                        <span class="icon">💰</span> Deposits
                    </a>
                    <a href="{{ route('admin.users') }}" class="{{ request()->routeIs('admin.users') ? 'active' : '' }}">
                        <span class="icon">👥</span> Users
                    </a>
                    <a href="{{ route('admin.payment-settings') }}" class="{{ request()->routeIs('admin.payment-settings') ? 'active' : '' }}">
                        <span class="icon">💳</span> Payment Settings
                    </a>
                    <a href="{{ route('admin.referral-settings') }}" class="{{ request()->routeIs('admin.referral-settings') ? 'active' : '' }}">
                        <span class="icon">🎁</span> Referral Settings
                    </a>
<a href="{{ route('admin.api-settings') }}" class="{{ request()->routeIs('admin.api-settings') ? 'active' : '' }}">
                        <span class="icon">🔌</span> API Settings
                    </a>
                    <a href="{{ route('admin.profile') }}" class="{{ request()->routeIs('admin.profile') ? 'active' : '' }}">
                        <span class="icon">👤</span> My Profile
                    </a>
                    <a href="{{ route('admin.site-settings') }}" class="{{ request()->routeIs('admin.site-settings') ? 'active' : '' }}">
                        <span class="icon">⚙️</span> Site Settings
                    </a>
                    <a href="{{ route('admin.banners') }}" class="{{ request()->routeIs('admin.banners') ? 'active' : '' }}">
                        <span class="icon">📢</span> Banners
                    </a>
                    <a href="{{ route('admin.page-sections') }}" class="{{ request()->routeIs('admin.page-sections') ? 'active' : '' }}">
                        <span class="icon">📄</span> Page Sections
                    </a>
                    <a href="{{ route('admin.referrals') }}" class="{{ request()->routeIs('admin.referrals') ? 'active' : '' }}">
                        <span class="icon">🎁</span> Referrals
                    </a>
                    <a href="{{ route('admin.support') }}" class="{{ request()->routeIs('admin.support*') ? 'active' : '' }}">
                        <span class="icon">🎫</span> Support Tickets
                    </a>
                @else
                    <h4>Menu</h4>
                    <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <span class="icon">🏠</span> Dashboard
                    </a>
                    <a href="{{ route('services') }}" class="{{ request()->routeIs('services') ? 'active' : '' }}">
                        <span class="icon">🚀</span> Services
                    </a>
                    <a href="{{ route('orders') }}" class="{{ request()->routeIs('orders') ? 'active' : '' }}">
                        <span class="icon">📦</span> Orders
                    </a>
                    <a href="{{ route('deposit') }}" class="{{ request()->routeIs('deposit') ? 'active' : '' }}">
                        <span class="icon">💰</span> Deposit
                    </a>
<a href="{{ route('referral') }}" class="{{ request()->routeIs('referral') ? 'active' : '' }}">
                        <span class="icon">🎁</span> Refer & Earn
                    </a>
<a href="{{ route('notifications') }}" class="{{ request()->routeIs('notifications') ? 'active' : '' }}">
                        <span class="icon">🔔</span> Notifications
                    </a>
                    <a href="{{ route('support') }}" class="{{ request()->routeIs('support*') ? 'active' : '' }}">
                        <span class="icon">🎫</span> Support
                    </a>
                    <a href="{{ route('virtual-numbers') }}" class="{{ request()->routeIs('virtual-numbers') ? 'active' : '' }}">
                        <span class="icon">📱</span> Virtual Numbers
                    </a>
                @endif
            </div>
            
            <div class="sidebar-footer">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" style="background: none; border: none; width: 100%; text-align: left;">
                        <a href="#">
                            <span class="icon">🚪</span> Sign Out
                        </a>
                    </button>
                </form>
            </div>
        </aside>
        
<main class="main-content">
            @yield('content')
        </main>
    </div>
    
    @stack('scripts')
    @yield('extra_scripts')
    
    <!-- WhatsApp Chat Widget -->
    <div style="position: fixed; bottom: 30px; right: 30px; z-index: 9999;">
        <div id="wa-chat" style="display: none; position: absolute; bottom: 70px; right: 0; width: 320px; background: #1a1a2e; border-radius: 15px; border: 1px solid rgba(0,210,255,0.3); padding: 1.5rem; box-shadow: 0 10px 40px rgba(0,0,0,0.5);">
            <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 1rem;">
                <div style="width: 50px; height: 50px; background: #25D366; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem;">💬</div>
                <div>
                    <h4 style="color: white; margin: 0; font-size: 1rem;">SocialViralHub Support</h4>
                    <p style="color: #25D366; margin: 0; font-size: 0.8rem;">Online now</p>
                </div>
            </div>
            <div style="background: rgba(255,255,255,0.05); border-radius: 10px; padding: 1rem; margin-bottom: 1rem;">
                <p style="color: rgba(255,255,255,0.8); font-size: 0.9rem; margin: 0;">Hi! 👋 How can we help you today?</p>
            </div>
            <a href="https://wa.me/{{ $waNumber }}" target="_blank" style="display: block; background: #25D366; color: white; text-align: center; padding: 0.8rem; border-radius: 10px; text-decoration: none; font-weight: 600;">Chat on WhatsApp 💬</a>
        </div>
        <button onclick="document.getElementById('wa-chat').style.display = document.getElementById('wa-chat').style.display === 'none' ? 'block' : 'none'" style="width: 60px; height: 60px; background: #25D366; border: none; border-radius: 50%; cursor: pointer; box-shadow: 0 5px 20px rgba(37,211,102,0.4); display: flex; align-items: center; justify-content: center; font-size: 2rem;">
            💬
        </button>
    </div>
</body>
</html>
