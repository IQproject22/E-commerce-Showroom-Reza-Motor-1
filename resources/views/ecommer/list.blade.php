@extends('template')


@section('title', 'Daftar Stok Mobil - REZA MOTOR 1')

@section('styles')
<style>
    .pagination-container {
        margin-top: 40px;
        display: flex;
        justify-content: center;
    }
    .listing-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        flex-wrap: wrap;
        gap: 15px;
    }
    .listing-header .total-results {
        font-size: 1rem;
        color: #555;
    }
    .listing-header .sort-form {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .listing-header .sort-form select {
        padding: 8px 12px;
        border-radius: 5px;
        border: 1px solid #ced4da;
    }
</style>
@endsection

{{-- Memulai bagian konten yang akan diisi ke @yield('content') di layout utama --}}
@section('content')

    <section class="search-filter-section" style="padding-top: 50px;">
        <div class="container">
            <h2>Temukan Mobil Impian Anda</h2>
            {{-- Form ini akan mengirim data ke halaman ini juga --}}
            <form class="search-form" action="{{ route('cars.listing') }}" method="GET">
                <div class="form-group">
                    <label for="merek">Brand</label>
                    <select id="merek" name="merek">
                        <option value="">Semua Brand</option>
                        @foreach($brandmobil as $brand)
                            <option value="{{ $brand->id }}" {{ (request('merek') == $brand->id) ? 'selected' : '' }}>
                                {{ $brand->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="model">Model</label>
                    <input type="text" id="model" name="model"
                           list="model-suggestions"
                           placeholder="Ketik nama model..."
                           value="{{ request('model') ?? '' }}">
                    <datalist id="model-suggestions">
                        @foreach($modelList->unique('nama') as $mobil)
                            <option value="{{ $mobil->nama }}">
                        @endforeach
                    </datalist>
                </div>

                <div class="form-group">
                    <label for="tahun">Tahun</label>
                    <select id="tahun" name="tahun">
                        <option value="">Semua Tahun</option>
                        @foreach($tahunList as $tahun)
                            <option value="{{ $tahun }}" {{ (request('tahun') == $tahun) ? 'selected' : '' }}>
                                {{ $tahun }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="btn btn-primary">Cari Mobil</button>
                <a href="{{ route('cars.listing') }}" class="btn btn-secondary">Reset Filter</a>
            </form>
        </div>
    </section>

    <section class="featured-cars">
        <div class="container">
            <div class="listing-header">
                <div class="total-results">
                    Menampilkan <strong>{{ $modelmobil->firstItem() }} - {{ $modelmobil->lastItem() }}</strong> dari <strong>{{ $modelmobil->total() }}</strong> mobil
                </div>
                <form action="{{ route('cars.listing') }}" method="GET" class="sort-form">
                    {{-- Simpan filter yang aktif saat sorting --}}
                    <input type="hidden" name="merek" value="{{ request('merek') }}">
                    <input type="hidden" name="model" value="{{ request('model') }}">
                    <input type="hidden" name="tahun" value="{{ request('tahun') }}">

                    {{-- <label for="sort_by">Urutkan:</label>
                    <select name="sort_by" id="sort_by" onchange="this.form.submit()">
                        <option value="terbaru" {{ request('sort_by') == 'terbaru' ? 'selected' : '' }}>Terbaru</option>
                        <option value="harga_terendah" {{ request('sort_by') == 'harga_terendah' ? 'selected' : '' }}>Harga Terendah</option>
                        <option value="harga_tertinggi" {{ request('sort_by') == 'harga_tertinggi' ? 'selected' : '' }}>Harga Tertinggi</option>
                        <option value="tahun_terbaru" {{ request('sort_by') == 'tahun_terbaru' ? 'selected' : '' }}>Tahun Terbaru</option>
                        <option value="tahun_terlama" {{ request('sort_by') == 'tahun_terlama' ? 'selected' : '' }}>Tahun Terlama</option>
                    </select> --}}
                </form>
            </div>

            @if($modelmobil->count() > 0)
    <div class="car-grid">
        @foreach($modelmobil as $mobil)
            <div class="car-card">
                {{-- Cek apakah mobil sudah terjual --}}
                @if(in_array($mobil->id, $idMobilTerjual))
                    <div class="label-terjual">TERJUAL</div>
                @endif

                <a href="{{ route('detail', ['id' => $mobil->id]) }}">
                    {{-- Tambahkan class 'is-sold' jika mobil terjual --}}
                    <img src="{{ asset('storage/' . (json_decode($mobil->foto)[0] ?? 'placeholder.jpg')) }}" alt="{{ $mobil->nama }}" class="{{ in_array($mobil->id, $idMobilTerjual) ? 'is-sold' : '' }}">
                </a>
                <div class="car-card-content">
                    <h3><a href="{{ route('detail', ['id' => $mobil->id]) }}">{{ $mobil->nama }}</a></h3>
                    <p class="brand-name">{{ $mobil->brandmobil->nama ?? 'Unknown Brand' }}</p>
                    <p class="price">Rp {{ number_format($mobil->hargajual ?? 0, 0, ',', '.') }}</p>
                    <ul class="car-specs-summary">
                        <li><i class="fas fa-palette"></i> {{ $mobil->warna }}</li>
                        <li><i class="fas fa-gas-pump"></i> {{ $mobil->bahanbakar }}</li>
                        <li><i class="fas fa-cogs"></i> {{ ucfirst($mobil->transmisi) }}</li>
                        <li><i class="bi bi-calendar3"></i> {{ $mobil->tahun }}</li>
                    </ul>


                    @if(in_array($mobil->id, $idMobilTerjual))
                        <a href="#" class="btn btn-secondary disabled" aria-disabled="true">Tidak Tersedia</a>
                    @else
                        <a href="{{ route('detail', ['id' => $mobil->id]) }}" class="btn btn-primary">Lihat Detail</a>
                    @endif
                </div>
            </div>
        @endforeach
    </div>


                <div class="pagination-container">
                    {{-- link paginasi, dengan menjaga query string filter & sort --}}
                    {{ $modelmobil->withQueryString()->links() }}
                </div>

            @else
                <div class="no-results" style="text-align: center; padding: 50px;">
                    <h3>Oops! Mobil tidak ditemukan.</h3>
                    <p>Tidak ada mobil yang sesuai dengan kriteria pencarian Anda saat ini.</p>
                    <a href="{{ route('cars.listing') }}" class="btn btn-primary mt-3">Lihat Semua Mobil</a>
                </div>
            @endif
        </div>
    </section>

@endsection

@section('scripts')
@endsection
