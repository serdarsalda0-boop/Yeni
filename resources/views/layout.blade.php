<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Soru-Cevap Platformu</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f5f5f5; color: #333; line-height: 1.6; }
        nav { background: #2c3e50; color: white; padding: 1rem 0; box-shadow: 0 2px 4px rgba(0,0,0,0.1); position: sticky; top: 0; z-index: 100; }
        .container { max-width: 1200px; margin: 0 auto; padding: 0 1rem; }
        nav .container { display: flex; justify-content: space-between; align-items: center; }
        nav h1 { font-size: 1.5rem; margin: 0; }
        nav a { color: white; text-decoration: none; margin: 0 1rem; transition: color 0.3s; }
        nav a:hover { color: #3498db; }
        .nav-links { display: flex; align-items: center; gap: 1rem; }
        .auth-links { display: flex; gap: 1rem; }
        main { min-height: calc(100vh - 60px); padding: 2rem 0; }
        .alert { padding: 1rem; margin-bottom: 1rem; border-radius: 4px; animation: slideDown 0.3s ease; }
        .alert-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .alert-error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        @keyframes slideDown { from { opacity: 0; transform: translateY(-10px); } to { opacity: 1; transform: translateY(0); } }
        .form-group { margin-bottom: 1.5rem; }
        label { display: block; margin-bottom: 0.5rem; font-weight: 500; }
        input[type="text"], input[type="email"], input[type="password"], select, textarea { width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 4px; font-family: inherit; font-size: 1rem; transition: border-color 0.3s; }
        input:focus, select:focus, textarea:focus { outline: none; border-color: #3498db; box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1); }
        button { padding: 0.75rem 1.5rem; background: #3498db; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 1rem; transition: background 0.3s; }
        button:hover { background: #2980b9; }
        button.btn-secondary { background: #95a5a6; }
        button.btn-secondary:hover { background: #7f8c8d; }
        button.btn-danger { background: #e74c3c; }
        button.btn-danger:hover { background: #c0392b; }
        .card { background: white; border-radius: 4px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); padding: 1.5rem; margin-bottom: 1.5rem; }
        .card-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem; padding-bottom: 1rem; border-bottom: 1px solid #eee; }
        .card-title { font-size: 1.25rem; font-weight: 600; }
        .btn-group { display: flex; gap: 0.5rem; flex-wrap: wrap; }
        .btn-group button { padding: 0.5rem 1rem; font-size: 0.9rem; }
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1.5rem; }
        footer { background: #2c3e50; color: white; text-align: center; padding: 2rem; margin-top: 3rem; }
        @media (max-width: 768px) { nav .container { flex-direction: column; gap: 1rem; } nav a { margin: 0.5rem; } .nav-links { width: 100%; justify-content: center; } .container { padding: 0 0.5rem; } .grid { grid-template-columns: 1fr; } .card-header { flex-direction: column; align-items: flex-start; gap: 1rem; } }
        .mt-1 { margin-top: 0.5rem; } .mt-2 { margin-top: 1rem; } .mt-3 { margin-top: 1.5rem; }
        .mb-1 { margin-bottom: 0.5rem; } .mb-2 { margin-bottom: 1rem; } .mb-3 { margin-bottom: 1.5rem; }
        .text-center { text-align: center; } .text-muted { color: #7f8c8d; } .text-danger { color: #e74c3c; } .text-success { color: #27ae60; }
        .badge { display: inline-block; padding: 0.25rem 0.75rem; background: #3498db; color: white; border-radius: 20px; font-size: 0.85rem; font-weight: 500; }
        .badge-expert { background: #f39c12; } .badge-master { background: #9b59b6; } .badge-advanced { background: #3498db; } .badge-contributor { background: #1abc9c; } .badge-beginner { background: #95a5a6; }
        .stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 1rem; text-align: center; }
        .stat { background: white; padding: 1rem; border-radius: 4px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .stat-number { font-size: 2rem; font-weight: bold; color: #3498db; }
        .stat-label { color: #7f8c8d; font-size: 0.9rem; }
    </style>
    @yield('extra-css')
</head>
<body>
    <nav>
        <div class="container">
            <h1>❓ Soru-Cevap Platformu</h1>
            <div class="nav-links">
                <a href="{{ route('home') }}">Ana Sayfa</a>
                <a href="{{ route('questions.index') }}">Sorular</a>
                @auth
                    <a href="{{ route('questions.create') }}" style="background: #27ae60; padding: 0.5rem 1rem; border-radius: 4px;">+ Soru Sor</a>
                @endauth
                <div class="auth-links">
                    @auth
                        <span>👤 {{ Auth::user()->username }}</span>
                        <a href="{{ route('profile.show', Auth::user()->username) }}">Profil</a>
                        <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                            @csrf
                            <button type="submit" class="btn-logout" style="padding: 0.25rem 0.75rem; font-size: 0.9rem; background: #e74c3c;">Çıkış</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}">Giriş Yap</a>
                        <a href="{{ route('register') }}" style="background: #27ae60; padding: 0.5rem 1rem; border-radius: 4px;">Kayıt Ol</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>
    <main>
        <div class="container">
            @if ($message = Session::get('success'))
                <div class="alert alert-success">{{ $message }}</div>
            @endif
            @if ($errors->any())
                <div class="alert alert-error">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif
            @yield('content')
        </div>
    </main>
    <footer>
        <p>&copy; 2026 Soru-Cevap Platformu. Tüm hakları saklıdır.</p>
    </footer>
    @yield('extra-js')
</body>
</html>