<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ $judul ?? 'SIPKA' }}</title>

  <link href="{{ asset('softui/assets/css/soft-ui-dashboard.css') }}" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    body{ font-family: "Poppins", sans-serif; background: #f6faf6; }
    .login-card{ max-width:900px; margin:40px auto; padding:20px; }
    /* overlay background */
.overlay {
    position: fixed;
    inset: 0;
    background: rgba(255,255,255,0.4);
    z-index: 1;
}

/* WRAPPER ANAK */
.anak-wrapper {
    position: fixed;
    right: 30px;
    bottom: 20px;
    z-index: 9999; /* 🔥 WAJIB lebih besar dari overlay */
    pointer-events: none;
}

/* GAMBAR ANAK */
.anak-img {
    width: 130px;
    display: block;
}

/* TEKS NO DARURAT */
.emergency-overlay {
    position: absolute;
    bottom: 100%;
    right: 0;
    margin-bottom: 6px;

    background: rgba(255,255,255,0.95);
    padding: 6px 10px;
    border-radius: 10px;

    font-size: 12px;
    color: #333;
    box-shadow: 0 6px 16px rgba(0,0,0,0.15);
    white-space: nowrap;
}

  </style>
</head>
<body>
  <div class="login-card">
    @yield('content')
  </div>

  <script src="{{ asset('softui/assets/js/core/popper.min.js') }}"></script>
  <script src="{{ asset('softui/assets/js/core/bootstrap.min.js') }}"></script>
  @yield('script')
</body>
</html>
