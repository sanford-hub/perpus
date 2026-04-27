<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Perpustakaan Digital' }}</title>
    <style>
        :root {
            color-scheme: dark;
            --bg: #0f1419;
            --bg-secondary: #1a1f2e;
            --surface: #242a38;
            --text: #e2e2e2;
            --text-secondary: #9ca3af;
            --brand: #3b82f6;
            --danger: #ef4444;
            --success: #10b981;
        }
        * { 
            margin: 0;
            padding: 0;
            box-sizing: border-box; 
        }
        html { scroll-behavior: smooth; }
        body { 
            min-height: 100vh; 
            background: var(--bg);
            color: var(--text);
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            line-height: 1.5;
        }
        a { color: inherit; text-decoration: none; }
        header { 
            position: sticky; 
            top: 0; 
            z-index: 100; 
            background: var(--bg-secondary);
            border-bottom: 1px solid var(--surface);
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }
        .topbar { 
            max-width: 1280px; 
            margin: 0 auto; 
            padding: 1rem 1.5rem; 
            display: flex; 
            align-items: center; 
            justify-content: space-between;
            gap: 2rem;
        }
        .brand { 
            font-weight: 700; 
            font-size: 1.25rem;
            color: var(--text);
        }
        .nav { 
            display: flex; 
            gap: 0.5rem; 
            align-items: center; 
            flex-wrap: wrap;
            margin-left: auto;
        }
        .nav a, .nav button { 
            color: var(--text-secondary); 
            padding: 0.5rem 1rem; 
            border-radius: 6px;
            transition: all 0.2s;
            font-size: 0.9rem;
            border: none;
            background: transparent;
            cursor: pointer;
        }
        .nav a:hover, .nav button:hover { 
            color: var(--text);
            background: rgba(59, 130, 246, 0.1);
        }
        .nav .accent { 
            background: var(--brand);
            color: #fff;
        }
        .nav .accent:hover { 
            background: #2563eb;
        }
        .container { 
            max-width: 1280px; 
            margin: 0 auto; 
            padding: 2rem 1.5rem;
        }
        h1 { 
            font-size: 2rem; 
            line-height: 1.2;
            color: var(--text);
            font-weight: 700;
            margin-bottom: 1rem;
        }
        h2 { 
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
        }
        .subtitle {
            color: var(--text-secondary);
            font-size: 0.95rem;
            margin-bottom: 2rem;
        }
        .cards { 
            display: grid; 
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); 
            gap: 1rem;
            margin-bottom: 2rem;
        }
        .card { 
            background: var(--surface);
            border: 1px solid rgba(59, 130, 246, 0.1);
            border-radius: 8px; 
            padding: 1.25rem;
            transition: all 0.2s;
        }
        .card:hover {
            border-color: rgba(59, 130, 246, 0.3);
            background: rgba(59, 130, 246, 0.05);
        }
        .card-label { 
            font-size: 0.8rem;
            color: var(--text-secondary);
            text-transform: uppercase;
            letter-spacing: 0.05em;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }
        .card-value { 
            font-size: 1.75rem;
            font-weight: 700;
            color: var(--text);
        }
        .grid { 
            display: grid; 
            grid-template-columns: repeat(auto-fill, minmax(180px, 1fr)); 
            gap: 1.5rem;
        }
        .btn { 
            display: inline-flex; 
            align-items: center; 
            justify-content: center; 
            gap: 0.5rem; 
            background: var(--brand);
            color: #fff; 
            border: none; 
            border-radius: 6px; 
            padding: 0.75rem 1.25rem; 
            cursor: pointer; 
            transition: all 0.2s;
            font-weight: 500;
            font-size: 0.9rem;
        }
        .btn:hover { 
            background: #2563eb;
        }
        .btn-secondary { 
            background: var(--surface);
            color: var(--text-secondary);
            border: 1px solid rgba(59, 130, 246, 0.2);
        }
        .btn-secondary:hover {
            background: rgba(59, 130, 246, 0.1);
            color: var(--text);
        }
        .input, .textarea { 
            width: 100%; 
            border: 1px solid var(--surface);
            border-radius: 6px; 
            background: var(--surface);
            color: var(--text);
            padding: 0.75rem;
            outline: none; 
            transition: all 0.2s;
            font-size: 0.95rem;
            font-family: inherit;
        }
        .input::placeholder, .textarea::placeholder {
            color: #6b7280;
        }
        .input:focus, .textarea:focus { 
            border-color: var(--brand);
            box-shadow: 0 0 0 2px rgba(59, 130, 246, 0.1);
        }
        .form-group { 
            margin-bottom: 1.25rem;
        }
        .form-label { 
            display: block; 
            margin-bottom: 0.5rem; 
            color: var(--text); 
            font-size: 0.9rem;
            font-weight: 500;
        }
        .alert { 
            border-radius: 8px; 
            padding: 1rem;
            background: var(--surface);
            border: 1px solid rgba(59, 130, 246, 0.2);
            color: var(--text);
            margin-bottom: 1.5rem;
        }
        .alert-success { 
            border-color: rgba(16, 185, 129, 0.3);
            background: rgba(16, 185, 129, 0.1);
            color: var(--success);
        }
        .alert-error { 
            border-color: rgba(239, 68, 68, 0.3);
            background: rgba(239, 68, 68, 0.1);
            color: var(--danger);
        }
        .footer { 
            text-align: center; 
            color: var(--text-secondary); 
            margin-top: 3rem; 
            padding: 2rem 1.5rem;
            font-size: 0.85rem;
            border-top: 1px solid var(--surface);
        }
        @media (max-width: 640px) {
            .topbar { 
                flex-direction: column; 
                align-items: stretch; 
                gap: 1rem;
            }
            .nav {
                margin-left: 0;
                justify-content: space-around;
            }
            h1 { font-size: 1.5rem; }
            .container {
                padding: 1.5rem 1rem;
            }
        }
    </style>
</head>
<body>
    <header>
        <div class="topbar">
            <a class="brand" href="{{ auth()->check() ? route('books.index') : route('login') }}">
                Perpus Digital
            </a>
            <nav class="nav">
                @guest
                    <a href="{{ route('login') }}">Masuk</a>
                    <a href="{{ route('register') }}" class="accent">Daftar</a>
                @endguest

                @auth
                    <span style="font-size: 0.85rem; color: var(--text-secondary);">{{ auth()->user()->role === 'admin' ? 'Admin' : 'Member' }}</span>
                    <a href="{{ route('books.index') }}">Koleksi</a>
                    @if(!auth()->user()->isAdmin())
                        <a href="{{ route('loans.index') }}">Peminjaman</a>
                    @endif
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('books.create') }}">Tambah Buku</a>
                        <a href="{{ route('admin.loan-history.index') }}">Histori Peminjaman</a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                        @csrf
                        <button type="submit">Keluar</button>
                    </form>
                @endauth
            </nav>
        </div>
    </header>

    <div class="container">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if($errors->any())
            <div class="alert alert-error">
                <strong>Terjadi kesalahan:</strong>
                <ul style="margin: 0.75rem 0 0 1.25rem;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </div>

    <footer class="footer">Perpustakaan Digital</footer>
</body>
</html>
