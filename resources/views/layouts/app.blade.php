<!DOCTYPE html>
<html lang="ar" dir="rtl" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'نظام إدارة الطلبة')</title>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700;900&display=swap" rel="stylesheet">
    <style>
        /* ── Dark Mode ── */
        [data-theme="dark"] {
            --bg:#0f0f14; --surface:#16161f; --card:#1c1c28; --border:#2a2a3a;
            --text:#e8e8f0; --muted:#7070a0; --primary:#6c63ff; --primary2:#a78bfa;
            --accent:#f59e0b; --success:#10b981; --danger:#ef4444; --radius:14px;
            --shadow:rgba(0,0,0,.3);
        }
        /* ── Light Mode ── */
        [data-theme="light"] {
            --bg:#f0f2f8; --surface:#ffffff; --card:#ffffff; --border:#e2e8f0;
            --text:#1a1a2e; --muted:#64748b; --primary:#6c63ff; --primary2:#a78bfa;
            --accent:#f59e0b; --success:#10b981; --danger:#ef4444; --radius:14px;
            --shadow:rgba(0,0,0,.08);
        }

        *{margin:0;padding:0;box-sizing:border-box;}
        body{font-family:'Tajawal',sans-serif;background:var(--bg);color:var(--text);min-height:100vh;display:flex;transition:all .3s;}
        .sidebar{width:260px;background:var(--surface);border-left:1px solid var(--border);display:flex;flex-direction:column;position:fixed;top:0;right:0;bottom:0;z-index:100;overflow-y:auto;transition:all .3s;box-shadow:2px 0 20px var(--shadow);}
        .sidebar-logo{padding:28px 24px;border-bottom:1px solid var(--border);}
        .sidebar-logo .logo-icon{width:48px;height:48px;background:linear-gradient(135deg,var(--primary),var(--primary2));border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:22px;margin-bottom:12px;}
        .sidebar-logo h1{font-size:15px;font-weight:700;}
        .sidebar-logo p{font-size:12px;color:var(--muted);margin-top:2px;}
        .sidebar-nav{padding:16px 12px;flex:1;}
        .nav-section-title{font-size:10px;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:1.5px;padding:8px 12px 4px;}
        .nav-item{display:flex;align-items:center;gap:10px;padding:11px 14px;border-radius:10px;text-decoration:none;color:var(--muted);font-size:14px;font-weight:500;transition:all .2s;margin-bottom:2px;}
        .nav-item:hover{background:var(--bg);color:var(--text);}
        .nav-item.active{background:linear-gradient(135deg,rgba(108,99,255,.2),rgba(167,139,250,.1));color:var(--primary2);border:1px solid rgba(108,99,255,.25);}
        .sidebar-user{padding:16px;border-top:1px solid var(--border);}
        .user-card{display:flex;align-items:center;gap:10px;padding:12px;background:var(--bg);border-radius:10px;}
        .user-avatar{width:36px;height:36px;border-radius:50%;background:linear-gradient(135deg,var(--primary),var(--accent));display:flex;align-items:center;justify-content:center;font-size:14px;font-weight:700;flex-shrink:0;color:#fff;}
        .user-info .name{font-size:13px;font-weight:600;}
        .user-info .role{font-size:11px;color:var(--muted);}
        .logout-btn{margin-top:8px;width:100%;background:transparent;border:1px solid var(--border);color:var(--muted);padding:8px;border-radius:8px;cursor:pointer;font-family:'Tajawal',sans-serif;font-size:13px;transition:all .2s;}
        .logout-btn:hover{background:var(--danger);color:#fff;border-color:var(--danger);}
        .main{flex:1;margin-right:260px;padding:32px;min-height:100vh;transition:all .3s;}
        .page-header{margin-bottom:28px;}
        .page-header h2{font-size:26px;font-weight:800;}
        .page-header p{color:var(--muted);margin-top:4px;font-size:14px;}
        .stats-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:16px;margin-bottom:28px;}
        .stat-card{background:var(--card);border:1px solid var(--border);border-radius:var(--radius);padding:22px;transition:transform .2s,box-shadow .2s;box-shadow:0 2px 10px var(--shadow);}
        .stat-card:hover{transform:translateY(-2px);box-shadow:0 8px 25px var(--shadow);}
        .stat-card .stat-icon{width:44px;height:44px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:20px;margin-bottom:14px;}
        .stat-card .stat-value{font-size:32px;font-weight:800;}
        .stat-card .stat-label{font-size:13px;color:var(--muted);margin-top:4px;}
        .card{background:var(--card);border:1px solid var(--border);border-radius:var(--radius);overflow:hidden;box-shadow:0 2px 10px var(--shadow);}
        .card-header{padding:18px 22px;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;}
        .card-header h3{font-size:16px;font-weight:700;}
        table{width:100%;border-collapse:collapse;}
        th{background:var(--surface);padding:12px 16px;font-size:12px;font-weight:600;color:var(--muted);text-align:right;border-bottom:1px solid var(--border);}
        td{padding:14px 16px;font-size:14px;border-bottom:1px solid var(--border);}
        tr:last-child td{border-bottom:none;}
        tr:hover td{background:var(--bg);}
        .badge{display:inline-flex;align-items:center;gap:4px;padding:3px 10px;border-radius:20px;font-size:12px;font-weight:600;}
        .badge-blue{background:rgba(59,130,246,.15);color:#60a5fa;}
        .badge-green{background:rgba(16,185,129,.15);color:#34d399;}
        .badge-amber{background:rgba(245,158,11,.15);color:#fbbf24;}
        .badge-red{background:rgba(239,68,68,.15);color:#f87171;}
        .badge-purple{background:rgba(108,99,255,.15);color:var(--primary2);}
        .btn{display:inline-flex;align-items:center;gap:6px;padding:8px 18px;border-radius:8px;font-size:13px;font-weight:600;cursor:pointer;border:none;text-decoration:none;transition:all .2s;font-family:'Tajawal',sans-serif;}
        .btn-primary{background:var(--primary);color:#fff;}
        .btn-primary:hover{background:#5b52ee;}
        .btn-danger{background:transparent;color:var(--danger);border:1px solid var(--danger);}
        .btn-danger:hover{background:var(--danger);color:#fff;}
        .btn-outline{background:transparent;color:var(--text);border:1px solid var(--border);}
        .btn-outline:hover{background:var(--border);}
        .btn-sm{padding:5px 12px;font-size:12px;}
        .form-group{margin-bottom:18px;}
        label{display:block;font-size:13px;font-weight:600;color:var(--muted);margin-bottom:6px;}
        input,select,textarea{width:100%;background:var(--bg);border:1px solid var(--border);color:var(--text);border-radius:8px;padding:10px 14px;font-size:14px;font-family:'Tajawal',sans-serif;transition:border-color .2s;outline:none;}
        input:focus,select:focus,textarea:focus{border-color:var(--primary);}
        .form-grid-2{display:grid;grid-template-columns:1fr 1fr;gap:16px;}
        .form-grid-3{display:grid;grid-template-columns:1fr 1fr 1fr;gap:16px;}
        .alert{padding:12px 16px;border-radius:8px;margin-bottom:16px;font-size:14px;display:flex;align-items:center;gap:8px;}
        .alert-success{background:rgba(16,185,129,.1);border:1px solid rgba(16,185,129,.3);color:#34d399;}
        .search-bar{display:flex;gap:10px;margin-bottom:20px;align-items:center;}
        .search-bar input{max-width:320px;}
        .progress{background:var(--border);border-radius:99px;height:6px;overflow:hidden;}
        .progress-bar{height:100%;border-radius:99px;transition:width .5s;}
        .empty-state{text-align:center;padding:48px;color:var(--muted);}
        .empty-state .empty-icon{font-size:48px;margin-bottom:12px;}
        .student-avatar{width:36px;height:36px;border-radius:50%;background:linear-gradient(135deg,var(--primary),var(--accent));display:flex;align-items:center;justify-content:center;font-size:13px;font-weight:700;flex-shrink:0;color:#fff;}
        .student-row{display:flex;align-items:center;gap:10px;}

        /* ── زر Dark/Light ── */
        .theme-toggle{
            position:fixed; top:16px; left:16px; z-index:999;
            width:44px; height:44px; border-radius:50%;
            background:var(--card); border:1px solid var(--border);
            cursor:pointer; font-size:20px;
            display:flex; align-items:center; justify-content:center;
            transition:all .3s; box-shadow:0 2px 10px var(--shadow);
        }
        .theme-toggle:hover{transform:scale(1.1);}

        /* Animation */
        .main > *{animation:fadeIn .4s ease;}
        @keyframes fadeIn{from{opacity:0;transform:translateY(10px);}to{opacity:1;transform:translateY(0);}}
    </style>
</head>
<body>

{{-- زر Dark/Light Mode --}}
<button class="theme-toggle" onclick="toggleTheme()" id="themeBtn">🌙</button>

<aside class="sidebar">
    <div class="sidebar-logo">
        <div class="logo-icon">🎓</div>
        <h1>نظام إدارة الطلبة</h1>
        <p>مؤسسة التكوين المهني</p>
    </div>
    <nav class="sidebar-nav">
        @if(auth()->user()->isAdmin())
            <div class="nav-section-title">الإدارة</div>
            <a href="{{ route('admin.dashboard') }}" class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><span>📊</span> لوحة التحكم</a>
            <a href="{{ route('admin.students') }}" class="nav-item {{ request()->routeIs('admin.students*') ? 'active' : '' }}"><span>👥</span> إدارة الطلبة</a>
            <a href="{{ route('admin.activities') }}" class="nav-item {{ request()->routeIs('admin.activities') ? 'active' : '' }}"><span>🎯</span> الأنشطة</a>
            <a href="{{ route('admin.statistics') }}" class="nav-item {{ request()->routeIs('admin.statistics') ? 'active' : '' }}"><span>📈</span> الإحصائيات</a>
        @else
            <div class="nav-section-title">الطالب</div>
            <a href="{{ route('student.dashboard') }}" class="nav-item {{ request()->routeIs('student.dashboard') ? 'active' : '' }}"><span>🏠</span> الرئيسية</a>
            <a href="{{ route('student.grades') }}" class="nav-item {{ request()->routeIs('student.grades') ? 'active' : '' }}"><span>📝</span> نقاطي</a>
            <a href="{{ route('student.absences') }}" class="nav-item {{ request()->routeIs('student.absences') ? 'active' : '' }}"><span>📅</span> غيابي</a>
            <a href="{{ route('student.activities') }}" class="nav-item {{ request()->routeIs('student.activities') ? 'active' : '' }}"><span>🎯</span> الأنشطة</a>
        @endif
    </nav>
    <div class="sidebar-user">
        <div class="user-card">
            <div class="user-avatar">{{ mb_substr(auth()->user()->name,0,1) }}</div>
            <div class="user-info">
                <div class="name">{{ auth()->user()->name }}</div>
                <div class="role">{{ auth()->user()->isAdmin() ? '🔑 مسؤول' : '🎓 طالب' }}</div>
            </div>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="logout-btn">⬅ تسجيل الخروج</button>
        </form>
    </div>
</aside>

<main class="main">
    @if(session('success'))<div class="alert alert-success">✅ {{ session('success') }}</div>@endif
    @yield('content')
</main>

<script>
    // تحميل الثيم المحفوظ
    const saved = localStorage.getItem('theme') || 'dark';
    document.documentElement.setAttribute('data-theme', saved);
    document.getElementById('themeBtn').textContent = saved === 'dark' ? '🌙' : '☀️';

    function toggleTheme() {
        const current = document.documentElement.getAttribute('data-theme');
        const next = current === 'dark' ? 'light' : 'dark';
        document.documentElement.setAttribute('data-theme', next);
        localStorage.setItem('theme', next);
        document.getElementById('themeBtn').textContent = next === 'dark' ? '🌙' : '☀️';
    }
</script>

@stack('scripts')
</body>
</html>