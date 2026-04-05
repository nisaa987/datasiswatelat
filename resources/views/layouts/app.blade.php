<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Admin')</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    @yield('css')

    <style>
        *{
            font-family:'Poppins',sans-serif;
            box-sizing:border-box;
        }

        body{
            margin:0;
            background:#F2F4F8;
            color:#0A1A2F;
        }

        /* ===== SIDEBAR ===== */
        .sidebar{
            width:260px;
            height:100vh;
            background:#0A1A2F;
            color:#fff;
            padding:25px 20px;
            position:fixed;
            left:0;
            top:0;
            transition:.3s;
            overflow:hidden;
            z-index:1000;
        }

        .sidebar.closed{
            width:80px;
        }

        .school{
            display:flex;
            align-items:center;
            gap:12px;
            margin-bottom:40px;
        }

        .school img{
            width:40px;
            height:40px;
            object-fit:contain;
        }

        .school span{
            font-size:15px;
            font-weight:600;
            white-space:nowrap;
        }

        .sidebar.closed .school span{
            display:none;
        }

        .menu a{
            display:flex;
            align-items:center;
            gap:14px;
            padding:13px 14px;
            color:#d6dbe4;
            text-decoration:none;
            border-radius:10px;
            margin-bottom:8px;
            font-size:14px;
            transition:.2s;
        }

        .menu a i{
            min-width:20px;
            text-align:center;
        }

        .menu a:hover,
        .menu a.active{
            background:#132B4A;
            color:#fff;
        }

        .sidebar.closed .menu span{
            display:none;
        }

        /* ===== CONTENT ===== */
        .content{
            margin-left:260px;
            padding:30px;
            min-height:100vh;
            transition:.3s;
        }

        .sidebar.closed ~ .content{
            margin-left:80px;
        }

        /* ===== TOPBAR ===== */
        .topbar{
            display:flex;
            align-items:center;
            margin-bottom:25px;
        }

        .toggle-btn{
            background:#fff;
            border:none;
            font-size:18px;
            padding:8px 12px;
            border-radius:8px;
            cursor:pointer;
            box-shadow:0 4px 10px rgba(0,0,0,.1);
        }
    </style>
</head>
<body>

    {{-- SIDEBAR --}}
    <aside class="sidebar" id="sidebar">
        <div class="school">
            <img src="{{ asset('images/logo.png') }}">
            <span>SMK PUSDIKHUBAD</span>
        </div>

        <div class="menu">
            <a href="/admin/dashboard">
                <i class="fas fa-chart-line"></i>
                <span>Dashboard</span>
            </a>
            <a href="/admin/data-siswa">
                <i class="fas fa-user-graduate"></i>
                <span>Data Siswa</span>
            </a>
            <a href="/admin/petugas">
                <i class="fas fa-users"></i>
                <span>Data Petugas</span>
            </a>
            <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                @csrf
                <button type="submit"
                    style="background:none;border:none;color:inherit;cursor:pointer;">
                    Logout
                </button>
            </form>
        </div>
    </aside>

    <main class="content">

        <div class="topbar">
            <button class="toggle-btn" onclick="toggleSidebar()">
                <i class="fas fa-bars"></i>
            </button>
        </div>

        @yield('content')
    </main>

    <script>
        function toggleSidebar(){
            document.getElementById('sidebar')
                .classList.toggle('closed');
        }
    </script>

    @yield('js')
</body>
</html>
