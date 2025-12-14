<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>{{ $judul ?? 'Dashboard' }} - SIPKA</title>

    <link rel="icon" type="image/png" href="{{ asset('image/icon1.png') }}">
    <link href="{{ asset('softui/assets/css/soft-ui-dashboard.css') }}" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

    <style>
        :root { --sidebar-w: 230px; --sidebar-gap: 1px; }
        html, body { height: 100%; margin: 0; font-family: 'Poppins', sans-serif; }

        /* Background */
        .app-bg {
            background-image: url("{{ asset('image/banner1.jpg') }}");
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
        }

        /* Sidebar */
        .sidenav {
            width: var(--sidebar-w);
            position: fixed;
            left: 10px;
            top: 10px;
            bottom: 10px;
            background: rgba(255,255,255,0.98);
            border-radius: 10px;
            padding: 12px 10px;
            box-shadow: 0 8px 30px rgba(0,0,0,0.12);
            transition: transform .28s ease, opacity .28s ease;
            z-index: 1200;
            overflow-y: auto;
        }

        .sidenav.closed { transform: translateX(-320px); opacity: 0; pointer-events: none; }
        .sidenav.open { transform: translateX(0); opacity: 1; pointer-events: auto; }

        /* Tambahkan style untuk Sidenav Header agar memiliki padding atas/bawah yang cukup */
        .sidenav-header {
            /* Meningkatkan padding vertikal agar logo tidak terlalu merosot dan terlihat di tengah vertikal */
            padding: 25px 10px 25px 10px !important; 
            /* Memastikan konten di header berada di tengah */
            display: flex;
            align-items: center; 
            justify-content: center;
        }

        .navbar-brand { display:flex; align-items:center; gap:8px; padding:8px 4px; }
        .navbar-brand-img { width:48px; height:auto; border-radius:8px; }
        

        .navbar-nav { list-style: none; padding: 8px; margin: 0; }
        .nav-item { margin-bottom: 6px; }
        .nav-link {
            display:flex; align-items:center; gap:10px; text-decoration:none;
            color:#344055; padding:10px; border-radius:10px;
            font-weight:600; background:rgba(255,255,255,0.6);
            box-shadow:0 2px 6px rgba(0,0,0,0.06);
        }
        .nav-link i { width:22px; text-align:center; }
        .nav-link:hover { transform:translateY(-3px); box-shadow:0 8px 18px rgba(0,0,0,0.12); }
        .nav-link.active { background:linear-gradient(135deg,#5e72e4,#825ee4); color:#fff!important; }

        .main-content {
            margin-left: calc(var(--sidebar-w) + var(--sidebar-gap));
            transition: margin-left .28s ease;
            min-height: 100vh;
            padding-bottom:40px;
            position:relative;
            z-index:100;
        }

        .main-content.full { margin-left: 20px; }

        .navbar-main { position:sticky; top:10px; z-index:1150; background:transparent; }
        .navbar-main .avatar { width:34px; height:34px; object-fit:cover; border-radius:50%; }

        footer.footer { text-align:center; padding:12px 0; color:#495057; }

        /* Overlay for mobile only */
        #overlay {
            display:none;
            position:fixed; inset:0;
            background:rgba(0,0,0,0.45);
            z-index:1100; opacity:0;
            transition:opacity .25s ease;
            pointer-events:none;
        }
        #overlay.show { opacity:1; pointer-events:auto; }

        @media (max-width: 991px) {
            .sidenav { left:0; top:0; bottom:0; margin:0; border-radius:0; width:280px; }
            .sidenav.closed { transform:translateX(-100%); }
            .main-content { margin-left:0; }

            #overlay { display:block; }
        }

        /* FIX OVERLAY MENUTUP FORM — DESKTOP ONLY */
        /* Desktop: jangan tampilkan overlay/backdrop */
        @media (min-width: 992px) {
            #overlay,
            .modal-backdrop,
            .offcanvas-backdrop {
                display: none !important;
                pointer-events: none !important;
            }
        }
        
    </style>
</head>


<body class="app-bg">

    <!-- SIDEBAR -->
    <aside class="sidenav closed" id="sidenav-main">
        <div class="sidenav-header">
            <button id="sidenav-close" class="d-xl-none" style="background:none;border:none;font-size:18px;float:right;">
                <i class="fas fa-times text-secondary"></i>
            </button>

        <a class="navbar-brand m-0" href="{{ route('backend.beranda') }}">
            <img src="{{ asset('image/icon1.jpg') }}" class="navbar-brand-img" alt="logo">
            <img src="{{ asset('image/logo_text2.png') }}" alt="logo-text" style="width:90px;">
        </a>

        </div>

        <hr class="horizontal dark mt-2">

        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link {{ Request::is('backend/beranda') ? 'active' : '' }}"
                   href="{{ route('backend.beranda') }}">
                    <i class="fa fa-home text-primary"></i> Beranda
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ Request::is('backend/user*') ? 'active' : '' }}"
                   href="{{ route('backend.user.index') }}">
                    <i class="fa fa-users text-warning"></i> User
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ Request::is('backend/laporan*') ? 'active' : '' }}"
                   href="{{ route('backend.laporan.index') }}">
                    <i class="fa fa-file text-success"></i> Laporan Kekerasan
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ Request::is('backend/edukasi*') ? 'active' : '' }}"
                href="{{ route('backend.edukasi.index') }}">
                    <i class="fa fa-file text-danger"></i> Edukasi
                </a>
            </li>

        </ul>
    </aside>

    <!-- OVERLAY MOBILE -->
    <div id="overlay"></div>

    <!-- MAIN CONTENT -->
    <main class="main-content" id="main-content">
        <nav class="navbar navbar-main navbar-expand-lg px-4 shadow-none">
            <div class="container-fluid py-2 d-flex justify-content-between align-items-center">

                <div class="d-flex align-items-center gap-3">
                    <button id="sidebar-toggle" style="background:none;border:none;font-size:18px;">
                        <i class="fas fa-bars"></i>
                    </button>

                    <div>
                        <h6 class="font-weight-bolder mb-0">{{ $judul ?? 'Dashboard' }}</h6>
                        <span class="text-sm text-muted">{{ $subjudul ?? '' }}</span>
                    </div>
                </div>

                <ul class="navbar-nav ms-auto me-3 d-flex align-items-center" style="list-style:none;">
                    <li class="nav-item dropdown">

                        <a class="nav-link dropdown-toggle d-flex align-items-center" data-bs-toggle="dropdown">
                            <img src="{{ asset('image/' . (auth()->user()->foto ?? 'pibi.png')) }}"
                                 class="avatar">
                            <span class="ms-2">{{ auth()->user()->nama }}</span>
                        </a>

                        <ul class="dropdown-menu dropdown-menu-end px-2 py-2">
                        <li>
                            <a class="dropdown-item" href="{{ route('backend.profile') }}">
                                Profile
                            </a>
                        </li>


                            <li>
                                <form action="{{ route('backend.logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="dropdown-item">Logout</button>
                                </form>
                            </li>
                        </ul>

                    </li>
                </ul>
            </div>
        </nav>

        <hr class="horizontal dark my-1">

        <body>
    <div id="content-wrapper" style="margin-left: 20px; transition: margin-left 0.3s;">
        @yield('content')
    </div>

    </body>

        <footer class="footer">
            © <script>document.write(new Date().getFullYear())</script> SIPKA | "No Cap, Protect The Future"
        </footer>
    </main>

    <script src="{{ asset('softui/assets/js/core/popper.min.js') }}"></script>
    <script src="{{ asset('softui/assets/js/core/bootstrap.min.js') }}"></script>

    @yield('script')

    <script>
        const sidebar = document.getElementById('sidenav-main');
        const main = document.getElementById('main-content');
        const toggleBtn = document.getElementById('sidebar-toggle');
        const closeBtn = document.getElementById('sidenav-close');
        const overlay = document.getElementById('overlay');

        function openSidebar() {
            sidebar.classList.add('open');
            sidebar.classList.remove('closed');
            if (window.matchMedia('(max-width: 991px)').matches) overlay.classList.add('show');
        }
        function closeSidebar() {
            sidebar.classList.remove('open');
            sidebar.classList.add('closed');
            overlay.classList.remove('show');
        }

        toggleBtn.addEventListener('click', () => {
            const mobile = window.matchMedia('(max-width: 991px)').matches;
            if (mobile) sidebar.classList.contains('open') ? closeSidebar() : openSidebar();
            else { sidebar.classList.toggle('closed'); sidebar.classList.toggle('open'); main.classList.toggle('full'); }
        });

        if (closeBtn) closeBtn.addEventListener('click', closeSidebar);
        overlay.addEventListener('click', closeSidebar);

        // Initial load
        if (window.matchMedia('(max-width: 991px)').matches) closeSidebar();
        else openSidebar();
    </script>

</body>
</html>