<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Reza Motor 1 - Showroom Mobil Bekas')</title>

    {{-- CSS ASLI ANDA (Tidak ada Bootstrap CSS agar Navbar tidak rusak) --}}
    <link href="{{ asset('assets2/css/style.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- Style Tambahan Khusus Pop-up (CSS Manual) --}}
    <style>
        /* Style Autocomplete Bawaan */
        .autocomplete-container { position: relative; }
        .autocomplete-suggestions { position: absolute; top: 100%; left: 0; right: 0; background: white; border: 1px solid #ddd; border-top: none; max-height: 200px; overflow-y: auto; z-index: 1000; display: none; }
        .autocomplete-suggestion { padding: 10px; cursor: pointer; border-bottom: 1px solid #eee; }
        .autocomplete-suggestion:hover, .autocomplete-suggestion.active { background-color: #f5f5f5; }
        .price-range-inputs { display: flex; gap: 10px; align-items: center; }
        .price-range-inputs input { flex: 1; }

        /* --- STYLE CUSTOM POP-UP (MODAL) --- */
        /* Ini membuat layar gelap di belakang pop-up */
        .custom-modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.7); /* Hitam Transparan */
            z-index: 9999; /* Pastikan di paling atas */
            display: none; /* Default sembunyi, muncul lewat JS */
            justify-content: center;
            align-items: center;
            animation: fadeIn 0.4s;
        }

        /* Ini kotaknya */
        .custom-modal-box {
            background: white;
            padding: 40px 30px;
            border-radius: 12px;
            width: 90%;
            max-width: 450px;
            text-align: center;
            position: relative;
            box-shadow: 0 10px 25px rgba(0,0,0,0.3);
            border-top: 6px solid #007bff; /* Garis Biru */
        }

        /* Tombol Close (X) */
        .custom-modal-close {
            position: absolute;
            top: 10px;
            right: 15px;
            font-size: 28px;
            font-weight: bold;
            color: #999;
            cursor: pointer;
            background: none;
            border: none;
        }
        .custom-modal-close:hover { color: #333; }

        /* Icon Mobil */
        .custom-icon-area { margin-bottom: 20px; color: #ffc107; font-size: 3rem; }

        /* Teks Judul & Isi */
        .custom-modal-box h3 { margin-bottom: 10px; color: #333; font-size: 1.5rem; }
        .custom-modal-box p { color: #666; margin-bottom: 25px; line-height: 1.5; font-size: 0.95rem; }

        /* Tombol Aksi */
        .btn-custom-login {
            display: block;
            width: 100%;
            background-color: #007bff; /* Biru */
            color: white;
            padding: 12px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            margin-bottom: 10px;
            transition: 0.3s;
            border: none;
        }
        .btn-custom-login:hover { background-color: #0056b3; transform: translateY(-2px); }

        .btn-custom-register {
            display: block;
            width: 100%;
            background-color: white;
            color: #007bff;
            padding: 12px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            border: 2px solid #007bff;
            transition: 0.3s;
        }
        .btn-custom-register:hover { background-color: #f0f8ff; }

        /* Animasi Muncul */
        @keyframes fadeIn {
            from { opacity: 0; transform: scale(0.9); }
            to { opacity: 1; transform: scale(1); }
        }
    </style>

    @yield('styles')
</head>

<body>
    {{-- Header / Navbar --}}
    {{-- KEMBALI KE STRUKTUR ASLI (Class 'navbar', 'nav-links', 'nav-auth') --}}
    <header>
        <nav class="navbar">
            <div class="container">
                <a href="{{ url('/home') }}" class="logo">
                    <img src="{{ asset('assets2/images/logoo.png') }}" alt="Reza Motor 1 Logo">
                </a>
                <ul class="nav-links">
                    <li><a href="/home" class="{{ Request::is('home') ? 'active' : '' }}">Beranda</a></li>
                    <li>
                        @auth
                            <a href="{{ route('cars.listing') }}" class="{{ request()->routeIs('cars.*') ? 'active' : '' }}">Daftar Mobil</a>
                        @else
                            <a href="{{ route('login') }}">Daftar Mobil</a>
                        @endauth
                    </li>
                    <li><a href="{{ url('/home#footer-kami') }}">Tentang Kami</a></li>
                    @php
                        $nomor_wa = '6285837117842';
                        $pesan_template = 'Halo, saya %s tertarik dengan mobil yang ada di website Reza Motor 1. Bisa minta informasinya?';
                        if (Auth::check()) {
                            $nama_pengguna = Auth::user()->username;
                            $pesan_final = sprintf($pesan_template, $nama_pengguna);
                        } else {
                            $pesan_final = sprintf($pesan_template, '');
                        }
                        $pesan_wa = urlencode(trim($pesan_final));
                    @endphp
                    <li><a href="https://wa.me/{{ $nomor_wa }}?text={{ $pesan_wa }}" target="_blank">Kontak</a></li>
                    <li><a href="/blog" class="{{ Request::is('blog*') ? 'active' : '' }}">Blog</a></li>
                </ul>
                <div class="nav-auth">
                    @guest
                        {{-- Tombol Login/Register Asli --}}
                        <a href="{{ route('login') }}" class="btn btn-outline">Login</a>
                        <a href="{{ route('register') }}" class="btn btn-primary">Daftar</a>
                    @endguest

                    @auth
                        @if (Auth::user()->role_id == 1)
                            <a href="{{ route('dashboard') }}" class="btn btn-primary">Dashboard</a>
                        @elseif(Auth::user()->role_id == 2)
                            <a href="{{ route('stok.index') }}" class="btn btn-primary">Dashboard</a>
                        @endif
                        <form method="POST" action="{{ route('logout') }}" style="display: inline-block;">
                            @csrf
                            <button type="submit" class="btn btn-outline">Logout</button>
                        </form>
                    @endauth
                </div>
                <button class="menu-toggle" aria-label="Toggle navigation">
                    <i class="fas fa-bars"></i>
                </button>
            </div>
        </nav>
    </header>

    {{-- Konten Utama --}}
    <main>
        @yield('content')
    </main>


    {{-- ================================================================= --}}
    {{--  POP-UP OTOMATIS (CUSTOM MODAL)                                   --}}
    {{--  Hanya muncul jika Guest (Belum Login)                            --}}
    {{-- ================================================================= --}}
    @guest
    <div id="guestPopup" class="custom-modal-overlay">
        <div class="custom-modal-box">
            {{-- Tombol Close --}}
            <button class="custom-modal-close" onclick="closePopup()">&times;</button>

            <div class="custom-icon-area">
                <i class="fas fa-car-side"></i>
            </div>

            <h3>Selamat Datang!</h3>
            <p>
                Halo! Untuk melihat <strong>koleksi lengkap</strong>, harga spesial, dan fitur <strong>chat marketing</strong>, silakan masuk ke akun Anda.
            </p>

            <a href="{{ route('login') }}" class="btn-custom-login">
                <i class="fas fa-sign-in-alt"></i> Masuk Sekarang
            </a>
            <a href="{{ route('register') }}" class="btn-custom-register">
                <i class="fas fa-user-plus"></i> Daftar Akun
            </a>

            <div style="margin-top: 15px;">
                <a href="#" onclick="closePopup()" style="color: #999; font-size: 13px; text-decoration: underline;">Nanti saja, saya ingin lihat-lihat dulu</a>
            </div>
        </div>
    </div>
    @endguest
    {{-- ================================================================= --}}


    {{-- Footer --}}
    {{-- KEMBALI KE STRUKTUR ASLI --}}
    <footer id="footer-kami">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section about">
                    <h4>Tentang Kami</h4>
                    <p>Showroom mobil bekas terpercaya dengan koleksi mobil berkualitas dan pelayanan prima.</p>
                    <p><i class="fas fa-map-marker-alt"></i> Jl. Soekarno Hatta</p>
                    <p><i class="fas fa-phone"></i> (021) 123-4567</p>
                    <p><i class="fas fa-envelope"></i> info@rezamotor1.com</p>
                </div>
                <div class="footer-section links">
                    <h4>Link Cepat</h4>
                    <ul>
                        <li><a href="#">Syarat & Ketentuan</a></li>
                        <li><a href="#">Kebijakan Privasi</a></li>
                        <li><a href="#">FAQ</a></li>
                        <li><a href="blog.html">Blog</a></li>
                    </ul>
                </div>
                <div class="footer-section social">
                    <h4>Ikuti Kami</h4>
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-youtube"></i></a>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; <span id="currentYear"></span> Reza Motor 1. All Rights Reserved.</p>
            </div>
        </div>
    </footer>

    {{-- Script Umum --}}
    <script>
        // Toggle Menu Mobile (Script Asli)
        document.querySelector('.menu-toggle')?.addEventListener('click', function() {
            document.querySelector('.nav-links').classList.toggle('active');
            document.querySelector('.nav-auth').classList.toggle('active');
        });

        // Set Tahun Footer
        document.getElementById('currentYear').textContent = new Date().getFullYear();

        // Smooth Scroll
        document.querySelectorAll('a[href^="{{ url('/home') }}#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                if (window.location.pathname === '/home' || window.location.pathname === '/') {
                    e.preventDefault();
                    const targetId = this.getAttribute('href').split('#')[1];
                    const targetElement = document.getElementById(targetId);
                    if (targetElement) {
                        targetElement.scrollIntoView({ behavior: 'smooth' });
                    }
                }
            });
        });

        // --- SCRIPT POP-UP MANUAL ---
        // Muncul otomatis saat halaman dimuat
        document.addEventListener("DOMContentLoaded", function() {
            var popup = document.getElementById('guestPopup');
            if (popup) {
                // Tampilkan popup (ubah display jadi flex agar di tengah)
                popup.style.display = 'flex';
            }
        });

        // Fungsi Tutup Popup
        function closePopup() {
            document.getElementById('guestPopup').style.display = 'none';
        }
    </script>

    @yield('scripts')
</body>
</html>
