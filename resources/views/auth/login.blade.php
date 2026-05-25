<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الدخول</title>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;700;900&display=swap" rel="stylesheet">
    <style>
        :root{--bg:#0f0f14;--card:#1c1c28;--border:#2a2a3a;--text:#e8e8f0;--muted:#7070a0;--primary:#6c63ff;--primary2:#a78bfa;}
        *{margin:0;padding:0;box-sizing:border-box;}
        body{font-family:'Tajawal',sans-serif;background:var(--bg);color:var(--text);min-height:100vh;display:flex;}

        /* فيديو الخلفية */
        .video-bg{position:fixed;inset:0;z-index:0;}
        .video-bg video{width:100%;height:100%;object-fit:cover;}
        .video-bg .overlay{position:absolute;inset:0;background:linear-gradient(135deg,rgba(15,15,20,.85),rgba(108,99,255,.4));}

        .right-side{flex:1;position:relative;z-index:1;display:flex;align-items:center;justify-content:center;}
        .right-side .text{text-align:center;padding:40px;}
        .right-side .text h2{font-size:42px;font-weight:900;color:#fff;margin-bottom:12px;text-shadow:0 2px 20px rgba(0,0,0,.5);}
        .right-side .text p{font-size:18px;color:rgba(255,255,255,.8);}

        .left-side{width:460px;background:rgba(28,28,40,.95);backdrop-filter:blur(20px);display:flex;flex-direction:column;align-items:center;justify-content:center;padding:48px 40px;border-right:1px solid rgba(255,255,255,.1);position:relative;z-index:1;}
        .logo-img{width:130px;border-radius:16px;margin:0 auto 20px;display:block;box-shadow:0 8px 32px rgba(108,99,255,.3);}
        .header{text-align:center;margin-bottom:32px;}
        .header h1{font-size:24px;font-weight:900;}
        .header p{color:var(--muted);margin-top:6px;font-size:14px;}
        .form-group{margin-bottom:20px;width:100%;}
        label{display:block;font-size:13px;font-weight:600;color:var(--muted);margin-bottom:8px;}
        input{width:100%;background:rgba(15,15,20,.8);border:1px solid var(--border);color:var(--text);border-radius:10px;padding:12px 16px;font-size:14px;font-family:'Tajawal',sans-serif;outline:none;transition:border-color .2s;}
        input:focus{border-color:var(--primary);}
        .remember{display:flex;align-items:center;gap:8px;font-size:13px;color:var(--muted);margin-bottom:24px;width:100%;}
        .remember input{width:auto;}
        .btn{width:100%;padding:13px;background:linear-gradient(135deg,var(--primary),var(--primary2));color:#fff;border:none;border-radius:10px;font-size:16px;font-weight:700;cursor:pointer;font-family:'Tajawal',sans-serif;box-shadow:0 4px 20px rgba(108,99,255,.4);transition:opacity .2s;}
        .btn:hover{opacity:.9;}
        .error{background:rgba(239,68,68,.1);border:1px solid rgba(239,68,68,.3);color:#f87171;padding:10px 14px;border-radius:8px;font-size:13px;margin-bottom:16px;width:100%;}
        .demo{margin-top:24px;padding:16px;background:rgba(108,99,255,.05);border:1px solid rgba(108,99,255,.15);border-radius:10px;width:100%;}
        .demo p{font-size:12px;color:var(--muted);margin-bottom:8px;font-weight:600;}
        .demo-item{font-size:12px;color:var(--muted);margin-top:4px;display:flex;gap:6px;align-items:center;}
        .tag{background:rgba(108,99,255,.2);color:var(--primary2);padding:1px 6px;border-radius:4px;font-size:10px;}

        /* Animation عند التحميل */
        .left-side{animation:slideIn .6s ease;}
        @keyframes slideIn{from{transform:translateX(50px);opacity:0;}to{transform:translateX(0);opacity:1;}}

        @media(max-width:768px){.right-side{display:none;}.left-side{width:100%;}}
    </style>
</head>
<body>

{{-- فيديو الخلفية --}}
<div class="video-bg">
    <video autoplay muted loop playsinline>
        <source src="{{ asset('videos/bg.mp4') }}" type="video/mp4">
    </video>
    <div class="overlay"></div>
</div>

{{-- الجانب الأيمن --}}
<div class="right-side">
    <div class="text">
        <img src="{{ asset('images/logo.jpg') }}" style="width:160px;border-radius:16px;margin-bottom:24px;box-shadow:0 8px 32px rgba(0,0,0,.4)">
        <h2>مرحباً بك 👋</h2>
        <p>CEF AL KARAM<br>Centre d'Éducation de Formation</p>
    </div>
</div>

{{-- الجانب الأيسر — الفورم --}}
<div class="left-side">
    <img src="{{ asset('images/logo.jpg') }}" class="logo-img" alt="logo">
    <div class="header">
        <h1>تسجيل الدخول</h1>
        <p>أدخل بياناتك للوصول للنظام</p>
    </div>

    @if($errors->any())
        <div class="error">❌ {{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('login') }}" style="width:100%">
        @csrf
        <div class="form-group">
            <label>📧 البريد الإلكتروني</label>
            <input type="email" name="email" value="{{ old('email') }}" placeholder="example@school.ma" required>
        </div>
        <div class="form-group">
            <label>🔒 كلمة المرور</label>
            <input type="password" name="password" placeholder="••••••••" required>
        </div>
        <label class="remember">
            <input type="checkbox" name="remember"> تذكرني
        </label>
        <button type="submit" class="btn">تسجيل الدخول ←</button>
    </form>

    <div class="demo">
        <p>🔑 حسابات تجريبية:</p>
        <div class="demo-item"><span class="tag">مسؤول</span> admin@school.ma / admin123</div>
        <div class="demo-item"><span class="tag">طالب</span> youssef@school.ma / student123</div>
    </div>
</div>

</body>
</html>