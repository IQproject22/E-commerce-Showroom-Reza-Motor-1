@extends('template')


@section('title', 'Beranda - Reza Motor 1')


@section('styles')
@endsection

{{-- Memulai bagian konten yang akan diisi ke @yield('content') --}}
@section('content')
<section class="hero-section-with-bg">
    <div class="container">
        <h1>Temukan Mobil Berkualitas</h1>
        <p>Pilihan terbaik dengan harga bersaing dan kondisi terjamin.</p>

        {{-- Form pencarian tidak perlu diubah --}}
        <form class="hero-search-form" action="{{ route('cars.listing') }}" method="GET">
            <input type="text" id="model-hero-search" name="model" list="model-suggestions-hero"
                placeholder="Cari Mobil..." value="">
            <datalist id="model-suggestions-hero">
                @foreach($modelList->unique('nama') as $mobil)
                    <option value="{{ $mobil->nama }}">
                @endforeach
            </datalist>
            <button type="submit"><i class="fas fa-search"></i></button>
        </form>
    </div>
</section>


    <section class="featured-cars">
        <div class="container">
            <h2>
                Mobil Pilihan Untuk Anda
            </h2>

            @if($modelmobil->count() > 0)
    <div class="car-grid">
        @foreach($modelmobil as $mobil)
            <div class="car-card">

                <img src="{{ asset('storage/' . (json_decode($mobil->foto)[0] ?? 'placeholder.jpg')) }}" alt="{{ $mobil->nama }}">

                <div class="car-card-content">
                    <h3>{{ $mobil->nama }}</h3>
                    <p class="brand-name">{{ $mobil->brandmobil->nama ?? 'Unknown Brand' }}</p>
                    <p class="price">Rp {{ number_format($mobil->hargajual ?? 0, 0, ',', '.') }}</p>
                    <ul class="car-specs-summary">
                        <li><i class="fas fa-palette"></i> {{ $mobil->warna }}</li>
                        <li><i class="fas fa-gas-pump"></i> {{ $mobil->bahanbakar }}</li>
                        <li><i class="fas fa-cogs"></i> {{ ucfirst($mobil->transmisi) }}</li>
                        <li><i class="bi bi-calendar3"></i> {{ $mobil->tahun }}</li>
                    </ul>

                    {{-- Tombol "Lihat Detail" akan selalu tampil karena mobil di halaman ini pasti tersedia --}}
                    <a href="{{ route('detail', ['id' => $mobil->id]) }}" class="btn btn-primary">Lihat Detail</a>
                </div>
            </div>
        @endforeach
    </div>
@else
                <div class="no-results">
                    <p>Tidak ada mobil pilihan yang tersedia saat ini.</p>
                </div>
            @endif

            <div class="text-center" style="margin-top: 30px;">
                {{-- Logika untuk memeriksa status login pengguna --}}
                @auth
                    {{-- JIKA PENGGUNA SUDAH LOGIN: Tautan mengarah langsung ke daftar mobil --}}
                    <a href="{{ route('cars.listing') }}" class="btn btn-primary">Lihat Semua Mobil</a>
                @else
                    {{-- JIKA PENGGUNA BELUM LOGIN: Tautan mengarah ke halaman login --}}
                    <a href="{{ route('login') }}" class="btn btn-primary">Lihat Semua Mobil</a>
                @endauth
            </div>
        </div>
    </section>

    <section class="why-choose-us">
        <div class="container">
            <h2>Mengapa Memilih Kami?</h2>
            <div class="features-grid">
                <div class="feature-item">
                    <i class="fas fa-check-circle fa-3x"></i>
                    <h3>Kualitas Terjamin</h3>
                    <p>Semua mobil telah melalui inspeksi ketat.</p>
                </div>
                <div class="feature-item">
                    <i class="fas fa-tags fa-3x"></i>
                    <h3>Harga Kompetitif</h3>
                    <p>Penawaran harga terbaik untuk mobil berkualitas.</p>
                </div>
                <div class="feature-item">
                    <i class="fas fa-shield-alt fa-3x"></i>
                    <h3>Garansi Mesin</h3>
                    <p>Garansi untuk ketenangan pikiran Anda.</p>
                </div>
                <div class="feature-item">
                    <i class="fas fa-handshake fa-3x"></i>
                    <h3>Proses Mudah & Cepat</h3>
                    <p>Kami bantu proses pembelian hingga selesai.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="testimonials">
        <div class="container">
            <h2>Apa Kata Pelanggan Kami?</h2>
            <div class="testimonial-slider">
                <div class="testimonial-item active">
                    <p>"Pelayanan sangat memuaskan, mobilnya juga sesuai ekspektasi. Recommended!"</p>
                    <h4>- Budi Santoso, Jakarta</h4>
                </div>
                <div class="testimonial-item">
                    <p>"Proses kredit dibantu sampai tuntas, stafnya ramah dan informatif."</p>
                    <h4>- Siti Aminah, Bandung</h4>
                </div>
                <div class="testimonial-item">
                    <p>"Akhirnya dapat mobil impian dengan harga pas. Terima kasih!"</p>
                    <h4>- Agus Wijaya, Surabaya</h4>
                </div>
                <button class="slider-btn prev" onclick="changeTestimonial(-1)"><i
                        class="fas fa-chevron-left"></i></button>
                <button class="slider-btn next" onclick="changeTestimonial(1)"><i
                        class="fas fa-chevron-right"></i></button>
            </div>
        </div>
    </section>

@endsection

@section('scripts')
<script>
    // Reset model ketika brand berubah
    function resetModel() {
        document.getElementById('model').value = '';
    }

    // Testimonial slider sederhana
    let currentTestimonial = 0;
    const testimonials = document.querySelectorAll('.testimonial-item');

    function changeTestimonial(direction) {
        if (testimonials.length === 0) return;
        testimonials[currentTestimonial].classList.remove('active');
        currentTestimonial = (currentTestimonial + direction + testimonials.length) % testimonials.length;
        testimonials[currentTestimonial].classList.add('active');
    }
</script>
@endsection
