<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>SIPKA - Login</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: url('{{ asset('image/bgkids.jpg') }}') center/cover no-repeat fixed;
            position: relative;
        }

        /* Overlay agar teks tetap terbaca */
        .overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(222, 240, 232, 0.65);
            backdrop-filter: blur(4px);
            z-index: 0;
        }

        .login-wrapper {
            position: relative;
            z-index: 2;
        }

        .login-card {
            border-radius: 30px;
            padding: 30px 30px; /*ngatur kecil besarnya*/
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.12);
            animation: fadeIn 0.8s ease;
            max-height: 85vh;     /* biar nggak kepanjangan */
            display: flex;
            flex-direction: column;
            justify-content: center;
        
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .form-control {
            border-radius: 14px;
            border: 2px solid #aac7bd;
        }

        .form-control:focus {
            border-color: #7ea79a;
            box-shadow: 0 0 0 .2rem rgba(126, 167, 154, 0.25);
        }

        .input-group-text {
            border-radius: 14px 0 0 14px;
            border: 2px solid #aac7bd;
        }

        .btn-login {
            background: #7ea79a;
            color: white;
            border-radius: 18px;
            font-size: 16px;
            padding: 12px;
            transition: 0.25s;
        }

        .btn-login:hover {
            background: #6e9489;
            transform: scale(1.04);
        }

        /* Ilustrasi anak di pojok */
        .kid-illus {
            width: 150px;
            position: fixed;
            bottom: 20px;
            right: 20px;
            opacity: 0.9;
            z-index: 1;
        }

        /* Blob dekorasi */
        .blob {
            position: absolute;
            width: 350px;
            height: 350px;
            background: #d6cfe8ff;
            border-radius: 50% 40% 60% 50%;
            filter: blur(60px);
            z-index: 0;
        }

        .blob-left { top: 10%; left: -10%; }
        .blob-right { bottom: 5%; right: -8%; }
.kid-wrapper {
    position: fixed;     /* ⬅️ PENTING */
    bottom: 5px;
    right: 30px;
    z-index: 50;
}
.emergency-overlay {
    position: absolute;
    bottom: 110px;      /* ⬅️ INI KUNCINYA */
    right:40px;

    background: rgba(20, 174, 97, 0.95);
    padding: 6px 10px;
    border-radius: 10px;

    font-size: 12px;
    line-height: 1.3;
    color: #333;

    box-shadow: 0 6px 16px rgba(0,0,0,0.15);
    white-space: nowrap;
    z-index: 10000;
}
    </style>
</head>
<body>

<div class="overlay"></div>
<div class="kid-wrapper">
    <img src="{{ asset('image/kid.png') }}" class="kid-illus">

    <div class="emergency-overlay">
        HUBUNGI:<br>
        <strong>0812 331 xxx</strong>
    </div>
</div>

<div class="blob blob-left"></div>
<div class="blob blob-right"></div>

<div class="container d-flex justify-content-center align-items-center vh-100">
    <div class="col-md-4">
        <div class="login-card">
            <div class="text-center mb-3">
                <img src="{{ asset('image/logo.png') }}" alt="Logo SIPKA" style="width:120px;">
            </div>

            <h3 class="text-center fw-bold">Selamat Datang</h3>
            <p class="text-center text-muted mb-4">Sistem Informasi Pelaporan Kekerasan Anak</p>

            @if(session()->has('error'))
            <div class="alert alert-danger text-center">{{ session('error') }}</div>
            @endif

            <form action="{{ route('backend.login.process') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="fw-semibold mb-1">Email</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white text-black"><i class="bi bi-person-fill"></i></span>
                        <input type="text" name="email" class="form-control @error('email') is-invalid @enderror" placeholder=" email" value="{{ old('email') }}">
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

            <div class="mb-3">
                <label class="fw-semibold mb-1">Password</label>
                <div class="input-group">
                    <span class="input-group-text bg-white text-black">
                        <i class="bi bi-lock-fill"></i>
                    </span>

                    <input type="password" id="passwordField" 
                        name="password" 
                        class="form-control @error('password') is-invalid @enderror" 
                        placeholder="password">

                    <!-- Ikon mata -->
                    <span class="input-group-text bg-white" style="cursor:pointer;" onclick="togglePassword()">
                        <i id="eyeIcon" class="bi bi-eye-fill"></i>
                    </span>

                    @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>


                <button type="submit" class="btn btn-login w-100 mt-2">Login</button>

                <div class="mt-3 text-center">
<a href="{{ url('/backend/forgot-password') }}">Lupa Password?</a>


                    
                </div>
            </form>
        </div>
    </div>
</div>


            <script>
            function togglePassword() {
                const password = document.getElementById("passwordField");
                const icon = document.getElementById("eyeIcon");

                if (password.type === "password") {
                    password.type = "text";
                    icon.classList.remove("bi-eye-slash-fill");
                    icon.classList.add("bi-eye-fill");
                } else {
                    password.type = "password";
                    icon.classList.remove("bi-eye-fill");
                    icon.classList.add("bi-eye-slash-fill");
                }
            }
            </script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>