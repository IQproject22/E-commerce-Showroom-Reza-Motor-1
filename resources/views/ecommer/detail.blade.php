@extends('template')

@section('title', $modelmobil->nama . ' - Detail Mobil')

{{-- Menambahkan style untuk badge terjual, bisa juga dipindah ke file CSS utama --}}
@section('styles')
    <style>
        .badge-terjual {
            background-color: #d9534f;
            /* Merah */
            color: white;
            padding: 0.5rem 1rem;
            font-size: 1.1rem;
            font-weight: bold;
            border-radius: 5px;
        }

        .car-detail-header .d-flex {
            gap: 20px;
        }
    </style>
@endsection


@section('content')
    <main class="car-detail-page">
        <div class="container">

            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('cars.listing') }}">Daftar Mobil</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ $modelmobil->nama }}</li>
                </ol>
            </nav>


            <div class="car-detail-header">
                <h1>{{ $modelmobil->brandmobil->nama }} {{ $modelmobil->nama }}</h1>

                <div class="d-flex align-items-center">
                    <p class="car-price-detail mb-0">
                        Rp {{ number_format($modelmobil->hargajual ?? 0, 0, ',', '.') }}
                    </p>
                    @if (in_array($modelmobil->id, $idMobilTerjual))
                        <span class="badge-terjual">TERJUAL</span>
                    @endif
                </div>
            </div>

            {{-- Main Layout --}}
            <div class="car-detail-layout">
                {{-- Main Content Area --}}
                <div class="car-detail-main">
                    {{-- Car Gallery --}}
                    <div class="car-gallery">
                        <div class="main-image">
                            @php
                                $fotosArray = json_decode($modelmobil->foto, true) ?? [];
                                $mainFoto = $fotosArray[0] ?? 'placeholder-car.png';
                            @endphp
                            <img src="{{ Storage::url($mainFoto) }}" alt="Foto utama {{ $modelmobil->nama }}"
                                id="mainCarImage" class="{{ in_array($modelmobil->id, $idMobilTerjual) ? 'is-sold' : '' }}">
                        </div>

                        @if (count($fotosArray) > 1)
                            <div class="thumbnail-images">
                                @foreach ($fotosArray as $foto)
                                    @if (!empty($foto))
                                        <img src="{{ Storage::url($foto) }}" alt="Thumbnail {{ $modelmobil->nama }}"
                                            onclick="changeMainImage('{{ Storage::url($foto) }}', this)">
                                    @endif
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <div class="card description-card">
                        <div class="card-header">
                            <h4>Deskripsi Mobil</h4>
                        </div>
                        <div class="card-body">
                            @if (!empty($modelmobil->deskripsi))
                                {!! nl2br(e($modelmobil->deskripsi)) !!}
                            @else
                                <p class="text-muted"><em>Belum ada deskripsi untuk mobil ini.</em></p>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Sidebar --}}
                <div class="car-detail-sidebar">

                    <div class="card spec-card">
                        <div class="card-header">
                            <h3>Spesifikasi</h3>
                        </div>
                        <div class="card-body">
                            <ul class="spec-list">
                                <li><strong>Merek:</strong> <span
                                        class="value">{{ $modelmobil->brandmobil->nama ?? 'N/A' }}</span></li>
                                <li><strong>Warna:</strong> <span class="value">{{ $modelmobil->warna ?? 'N/A' }}</span>
                                </li>
                                <li><strong>Bahan Bakar:</strong> <span
                                        class="value">{{ $modelmobil->bahanbakar ?? 'N/A' }}</span></li>
                                <li><strong>Transmisi:</strong> <span
                                        class="value">{{ ucfirst($modelmobil->transmisi ?? 'N/A') }}</span></li>
                                <li><strong>Tahun:</strong> <span class="value">{{ $modelmobil->tahun ?? 'N/A' }}</span>
                                </li>
                                <li><strong>Kilometer:</strong> <span
                                        class="value">{{ isset($modelmobil->kilometer) ? number_format($modelmobil->kilometer, 0, ',', '.') . ' km' : 'N/A' }}</span>
                                </li>
                                <li><strong>Plat Nomor:</strong> <span
                                        class="value">{{ $modelmobil->platnomor ?? 'N/A' }}</span></li>
                            </ul>
                        </div>
                    </div>

                    <div class="card cta-card">
                        <div class="card-body">
                            @if (in_array($modelmobil->id, $idMobilTerjual))
                                {{-- TAMPILAN JIKA MOBIL SUDAH TERJUAL --}}
                                <h5 class="card-title">Mobil Ini Sudah Terjual</h5>
                                <p class="card-text">Namun, kami bisa bantu carikan unit yang serupa untuk Anda.</p>
                                <a href="https://wa.me/6281234567890?text=Halo, saya melihat mobil {{ urlencode($modelmobil->brandmobil->nama . ' ' . $modelmobil->nama) }} yang sudah terjual di website Anda. Mohon info jika ada unit yang serupa."
                                    target="_blank" class="btn btn-primary w-100">
                                    <i class="fab fa-whatsapp"></i>
                                    Cari Unit Serupa via WhatsApp
                                </a>
                            @else
                                {{-- TAMPILAN JIKA MOBIL TERSEDIA --}}
                                <h5 class="card-title">Tertarik dengan mobil ini?</h5>
                                <p class="card-text">Mulai percakapan langsung dengan tim marketing kami.</p>

                                @auth
                                    {{-- Tampilkan tombol chat hanya jika user yang login adalah customer --}}
                                    @if (Auth::user()->role_id == 3)
                                        <form action="{{ route('chat.start') }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="modelmobil_id" value="{{ $modelmobil->id }}">
                                            <button type="submit" class="btn btn-primary w-100">
                                                <i class="bi bi-chat-dots-fill"></i> Chat dengan Marketing
                                            </button>
                                        </form>
                                    @else
                                        {{-- Jika yang login bukan customer (misal: admin), tombol tidak aktif --}}
                                        <button class="btn btn-secondary w-100" disabled>Hanya Customer yang bisa Chat</button>
                                    @endif
                                @else
                                    {{-- Jika user belum login, arahkan ke halaman login --}}
                                    <a href="{{ route('login') }}" class="btn btn-primary w-100">
                                        <i class="bi bi-box-arrow-in-right"></i> Login untuk Memulai Chat
                                    </a>
                                @endauth
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection

@section('scripts')
    <script>
        function changeMainImage(src, clickedThumbnail) {
            const mainImageElement = document.getElementById('mainCarImage');
            if (mainImageElement) {
                mainImageElement.src = src;
            }

            const thumbnails = document.querySelectorAll('.thumbnail-images img');
            thumbnails.forEach(thumb => thumb.classList.remove('active-thumbnail'));
            if (clickedThumbnail) {
                clickedThumbnail.classList.add('active-thumbnail');
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            const firstThumbnail = document.querySelector('.thumbnail-images img');
            if (firstThumbnail) {
                firstThumbnail.classList.add('active-thumbnail');
            }
        });
    </script>
@endsection
