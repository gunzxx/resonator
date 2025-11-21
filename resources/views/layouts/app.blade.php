<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    @vite('resources/css/app.css')
    <title>@yield('title', 'My Resonator List')</title>
    
    <style>
    .brand-link {
        color: #fff; /* Mengubah warna teks menjadi putih */
        text-decoration: none; /* Menghilangkan garis bawah pada tautan */
    }

    .brand-link:hover {
        color: #ddd; /* Memberikan sedikit efek warna saat di-hover */
    }
</style>
    <style>
        /* CSS Navigasi */
        nav {
            background: #2c3e50;
            color: white;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: relative;
            z-index: 10;
        }
        
        .menu {
            display: flex;
            gap: 1.5rem;
        }
        
        .menu a {
            color: white;
            text-decoration: none;
            font-weight: 500;
        }
        
        .menu a:hover {
            text-decoration: underline;
        }
        
        .brand {
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
            font-weight: bold;
            font-size: 20px;
            letter-spacing: 1px;
            color: #ecf0f1;
        }
        
        /* Modifikasi Tombol Tambah Resonator */
        .btn-add {
            background: #27ae60;
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 6px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            transition: background 0.3s ease, box-shadow 0.3s ease, transform 0.3s ease; /* Menambahkan transisi untuk animasi */
            border: none;
        }
        
        .btn-add:hover {
            background: #219150;
            box-shadow: 0 4px 15px rgba(40, 167, 69, 0.4); /* Efek shadow saat hover */
            transform: translateY(-2px); /* Efek terangkat saat hover */
        }
        
        .container {
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
            padding-top: 20px;
        }
        
        
        .wuthering-wave-bg {
            position: relative;
            background-color: #1a1a1a;
        }

        .wuthering-wave-bg::before {
            content: "";
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: url('{{ asset('images/5.png') }}');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
            opacity: 0.15;
            z-index: -1;
        }

        
        .wuthering-wave-bg .resonator-card {
            background-color: rgba(255, 255, 255, 0.9);
        }

        nav.wuthering-wave-bg-nav {
            background: rgba(44, 62, 80, 0.7);
        }
    </style>
</head>
<body class="@yield('body_class')">
    <nav class="@yield('nav_class')">
        <div class="menu">
            <a href="{{ route('world') }}">World</a>
            <a href="{{ route('weapons') }}">Weapons</a>
            <a href="https://wutheringwaves.fandom.com/wiki/Echoes" target="_blank">Echoes</a>
            <a href="{{ route('lore') }}">Lore</a>
        </div>
    
        <div class="brand">
    <a href="{{ route('resonators.index') }}" class="brand-link">My Resonator List</a>
</div>
    
        <div>
            <a href="{{ route('resonators.create') }}" class="btn-add">+ Tambah Resonator</a>
        </div>
    </nav>
    
    <div class="container">
        @yield('content')
    </div>
    @yield('script')
</body>
</html>