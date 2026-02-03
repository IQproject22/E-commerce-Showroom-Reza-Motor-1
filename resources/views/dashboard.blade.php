<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="description"
        content="Mantis is made using Bootstrap 5 design framework. Download the free admin template & use it for your project.">
    <meta name="keywords"
        content="Mantis, Dashboard UI Kit, Bootstrap 5, Admin Template, Admin Dashboard, CRM, CMS, Bootstrap Admin Template">
    <meta name="author" content="CodedThemes">

    <link rel="icon" href="/assets/images/favicon.svg" type="image/x-icon">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@300;400;500;600;700&display=swap"
        id="main-font-link">
    <link rel="stylesheet" href="/assets/fonts/tabler-icons.min.css">
    <link rel="stylesheet" href="/assets/fonts/feather.css">
    <link rel="stylesheet" href="/assets/fonts/fontawesome.css">
    <link rel="stylesheet" href="/assets/fonts/material.css">
    <link rel="stylesheet" href="/assets/css/style.css" id="main-style-link">
    <link rel="stylesheet" href="/assets/css/style-preset.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
    <script>
        function confirmDelete(id) {
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "Data akan dihapus permanen!",
                icon: 'error',
                showCancelButton: true,
                confirmButtonColor: 'rgba(200, 0, 0, 1)',
                cancelButtonColor: 'green',
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('deleteForm_' + id).submit();
                }
            });
        }
    </script>
</head>

<body data-pc-preset="preset-1" data-pc-direction="ltr" data-pc-theme="light">
    <div class="loader-bg">
        <div class="loader-track">
            <div class="loader-fill"></div>
        </div>
    </div>
    <nav class="pc-sidebar">
        <div class="navbar-wrapper">
            <div class="m-header">
                <h3> Reza Motor 1</h3>
                {{-- <img src="/assets/images/logo-dark.svg" class="img-fluid logo-lg" alt="logo"> --}}

            </div>
            <div class="navbar-content">
                <ul class="pc-navbar">

                    <li class="pc-item pc-caption">
                        <label>Utama</label>
                        <i class="ti ti-brand-chrome"></i>
                    </li>
                    @if (Auth::user()->role_id == 1)
                        <li class="pc-item"><a href="{{ route('dashboard') }}" class="pc-link"><span class="pc-micon"><i
                                        class="ti ti-dashboard"></i></span><span class="pc-mtext">Dashboard</span></a>
                        </li>
                    @elseif(Auth::user()->role_id == 2)
                        <li class="pc-item"><a href="{{ route('stok.index') }}" class="pc-link"><span
                                    class="pc-micon"><i class="ti ti-dashboard"></i></span><span
                                    class="pc-mtext">Dashboard</span></a></li>
                    @endif

                    @if (Auth::user()->role_id == 1)
                        <li class="pc-item pc-caption"><label>Menu Admin</label><i class="ti ti-brand-chrome"></i></li>
                        <li class="pc-item"><a href="{{ route('brandmobil.index') }}" class="pc-link"><span
                                    class="pc-micon"><i class="bi bi-award"></i></span><span class="pc-mtext">Brand
                                    Mobil</span></a></li>
                        <li class="pc-item"><a href="{{ route('modelmobil.index') }}" class="pc-link"><span
                                    class="pc-micon"><i class="bi bi-car-front-fill"></i></span><span
                                    class="pc-mtext">Model Mobil</span></a></li>
                        <li class="pc-item"><a href="{{ route('customer.index') }}" class="pc-link"><span
                                    class="pc-micon"> <i class="bi bi-people"></i></span><span class="pc-mtext">Data
                                    Penjualan </span>
                        <li class="pc-item"><a href="{{ route('users.index') }}" class="pc-link"><span
                                    class="pc-micon"><i class="bi bi-person-gear"></i></span><span
                                    class="pc-mtext">Kelola User</span></a></li>
                        <li class="pc-item"><a href="{{ route('laporan.penjualan') }}" class="pc-link"><span
                                    class="pc-micon"><i class="bi bi-file-earmark-text"></i></span><span
                                    class="pc-mtext">Laporan Penjualan</span></a></li>
                    @elseif(Auth::user()->role_id == 2)
                        <li class="pc-item pc-caption"><label>Menu Marketing</label><i class="ti ti-brand-chrome"></i>
                        </li>
                        <li class="pc-item"><a href="{{ route('stok.index') }}" class="pc-link"><span
                                    class="pc-micon"><i class="bi bi-car-front-fill"></i></span><span
                                    class="pc-mtext">Stok Mobil</span></a></li>
                    @endif

                    <li class="pc-item pc-caption"><label>Other</label><i class="ti ti-brand-chrome"></i></li>
                    <li class="pc-item">
                        <a href="{{ route('logout') }}" class="pc-link"
                            onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            <span class="pc-micon"><i class="bi bi-power"></i></span>
                            <span class="pc-mtext">Logout</span>
                        </a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                            @csrf</form>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <header class="pc-header">
        <div class="header-wrapper">
            <div class="me-auto pc-mob-drp">
                <ul class="list-unstyled">
                    <li class="pc-h-item pc-sidebar-collapse"><a href="#" class="pc-head-link ms-0"
                            id="sidebar-hide"><i class="ti ti-menu-2"></i></a></li>
                    <li class="pc-h-item pc-sidebar-popup"><a href="#" class="pc-head-link ms-0"
                            id="mobile-collapse"><i class="ti ti-menu-2"></i></a></li>
                </ul>
            </div>
            <div class="ms-auto">
                <ul class="list-unstyled">
                    <li class="dropdown pc-h-item header-user-profile">
                        <a class="pc-head-link dropdown-toggle arrow-none me-0" data-bs-toggle="dropdown"
                            href="#" role="button" aria-haspopup="false" data-bs-auto-close="outside"
                            aria-expanded="false">
                            {{-- <img src="/assets/images/user/avatar-2.jpg" alt="user-image" class="user-avtar"> --}}<span> <i class="bi bi-person-circle"></i> </span>
                            <span>Halo, {{ Auth::user()->username }}</span>
                        </a>
                        <div class="dropdown-menu dropdown-user-profile dropdown-menu-end pc-h-dropdown">
                            <div class="dropdown-header">
                                <div class="d-flex mb-1">
                                    <div class="flex-shrink-0"><img src="/assets/images/user/avatar-2.jpg"
                                            alt="user-image" class="user-avtar wid-35"></div>
                                    <div class="flex-grow-1 ms-3">
                                        <h6 class="mb-1">{{ Auth::user()->username }}</h6>
                                        <span>
                                            @if (Auth::user()->role_id == 1)
                                                Admin
                                            @elseif(Auth::user()->role_id == 2)
                                                Marketing
                                            @else
                                                Customer
                                            @endif
                                        </span>
                                    </div>
                                    <a href="#" class="pc-head-link bg-transparent"
                                        onclick="event.preventDefault(); document.getElementById('logout-form').submit();"><i
                                            class="ti ti-power text-danger"></i></a>
                                </div>
                            </div>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </header>
    <div class="pc-container">
        <div class="pc-content">
            <div class="page-header">
                <div class="page-block">
                    <div class="row align-items-center">
                        {{-- <div class="col-md-12">
                            <div class="page-header-title">
                                <h5 class="m-b-10">Dashboard</h5>
                            </div>
                            <ul class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                                <li class="breadcrumb-item" aria-current="page">Dashboard</li>
                            </ul>
                        </div> --}}
                    </div>
                </div>
            </div>
            <div class="row">

                <div class="col-md-6 col-xl-3">
                    <div class="card">
                        <div class="card-body">
                            <h6 class="mb-2 f-w-400 text-muted">OMZET BULAN INI</h6>
                            <h4 class="mb-3 text-success">Rp {{ number_format($omzetBulanIni, 0, ',', '.') }}</h4>
                            <p class="mb-0 text-muted text-sm">Total pendapatan kotor (omzet) yang diterima bulan ini.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-xl-3">
                    <div class="card">
                        <div class="card-body">
                            <h6 class="mb-2 f-w-400 text-muted">PROFIT BULAN INI</h6>
                            <h4 class="mb-3 text-warning">Rp {{ number_format($profitBulanIni, 0, ',', '.') }}</h4>
                            <p class="mb-0 text-muted text-sm">Keuntungan bersih yang didapat bulan ini.</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-xl-3">
                    <div class="card">
                        <div class="card-body">
                            <h6 class="mb-2 f-w-400 text-muted">UNIT TERJUAL BULAN INI</h6>
                            <h4 class="mb-3 text-primary">{{ $unitTerjualBulanIni }} <span
                                    style="font-size: 1rem;">Unit</span></h4>
                            <p class="mb-0 text-muted text-sm">Jumlah mobil yang berhasil terjual pada bulan ini.</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-xl-3">
                    <div class="card">
                        <div class="card-body">
                            <h6 class="mb-2 f-w-400 text-muted">STOK TERSEDIA</h6>
                            <h4 class="mb-3 text-info">{{ $stokTersedia }} <span style="font-size: 1rem;">Unit</span>
                            </h4>
                            <p class="mb-0 text-muted text-sm">Jumlah mobil yang siap untuk dijual saat ini.</p>
                        </div>
                    </div>
                </div>

                <div class="row mt-4">
                    {{-- Grafik Performa Sales --}}
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <h5>Grafik Performa Penjualan per Sales</h5>
                            </div>
                            <div class="card-body">
                                <div id="salesChart"></div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- <div class="col-md-12 col-xl-8">
                    <div class="card">
                        <div class="card-header">
                          <h5>Unique Visitor</h5>
                        </div>
                        <div class="card-body">
                            <div id="visitor-chart"></div>
                        </div>
                    </div>
                </div>
                <div class="col-md-12 col-xl-4">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-3">Income Overview</h5>
                        </div>
                        <div class="card-body">
                            <h6 class="mb-2 f-w-400 text-muted">This Week Statistics</h6>
                            <h3 class="mb-3">$7,650</h3>
                            <div id="income-overview-chart"></div>
                        </div>
                    </div>
                </div> --}}

            </div>
        </div>
    </div>
    <footer class="pc-footer">
        <div class="footer-wrapper container-fluid">
            <div class="row">
                <div class="col-sm my-1">
                    <p class="m-0">Mantis &#9829; crafted by Team <a
                            href="https://themeforest.net/user/codedthemes" target="_blank">Codedthemes</a></p>
                </div>
            </div>
        </div>
    </footer>

    <script src="/assets/js/plugins/apexcharts.min.js"></script>
    <script src="/assets/js/pages/dashboard-default.js"></script>
    <script src="/assets/js/plugins/popper.min.js"></script>
    <script src="/assets/js/plugins/simplebar.min.js"></script>
    <script src="/assets/js/plugins/bootstrap.min.js"></script>
    <script src="/assets/js/fonts/custom-font.js"></script>
    <script src="/assets/js/pcoded.js"></script>
    <script src="/assets/js/plugins/feather.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Ambil data dari Controller
            var namaSales = @json($grafikNamaSales);
            var totalJual = @json($grafikTotalJual); // Pastikan ini array angka, contoh: [5, 2, 8]

            var options = {
                // 1. Masukkan Data Angka Penjualan
                series: totalJual,

                // 2. Tentukan Tipe Grafik: 'pie' (Bulat Penuh) atau 'donut' (Bulat Bolong Tengah)
                chart: {
                    type: 'pie',
                    height: 380
                },

                // 3. Masukkan Nama Sales sebagai Label
                labels: namaSales,

                // 4. Kustomisasi Tampilan Angka di Dalam Grafik
                dataLabels: {
                    enabled: true,
                    formatter: function(val, opts) {
                        return opts.w.config.series[opts.seriesIndex]
                    },
                    style: {
                        fontSize: '14px',
                        fontFamily: 'Helvetica, Arial, sans-serif',
                        fontWeight: 'bold',
                    },
                    dropShadow: {
                        enabled: true,
                    }
                },

                // 5. Tooltip (Saat mouse diarahkan ke grafik)
                tooltip: {
                    y: {
                        formatter: function(val) {
                            return val + " Unit Mobil";
                        }
                    }
                },

                // 6. Legenda (Daftar nama di bawah/samping)
                legend: {
                    position: 'bottom'
                },

                // 7. Warna-warni Grafik (Opsional, ApexCharts akan pilih otomatis jika dihapus)
                colors: ['#0d6efd', '#6610f2', '#6f42c1', '#d63384', '#dc3545', '#fd7e14', '#ffc107', '#198754']
            };

            var chart = new ApexCharts(document.querySelector("#salesChart"), options);
            chart.render();
        });
    </script>

</body>

</html>
