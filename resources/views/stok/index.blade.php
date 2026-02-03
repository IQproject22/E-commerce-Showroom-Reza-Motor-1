@extends('second')

@section('content')
    <div class="container">
        <h1 class="mb-4">INFORMASI STOK</h1>

        {{-- FORM FILTER PENCARIAN --}}
        <div class="card mb-4">
            <div class="card-body">
                <form action="{{ route('stok.index') }}" method="GET">
                    <div class="row g-3 align-items-end">
                        <div class="col-md-3">
                            <label for="search" class="form-label">NAMA MOBIL</label>
                            <input type="text" id="search" name="search" class="form-control" placeholder="Cari Nama Mobil..." value="{{ request('search') }}">
                        </div>
                        <div class="col-md-2">
                            <label for="brandmobil_id" class="form-label">BRAND</label>
                            <select id="brandmobil_id" name="brandmobil_id" class="form-select">
                                <option value="">Semua Brand</option>
                                @foreach ($semuaBrand as $brand)
                                    <option value="{{ $brand->id }}" {{ request('brandmobil_id') == $brand->id ? 'selected' : '' }}>
                                        {{ $brand->nama }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label for="tahun" class="form-label">TAHUN</label>
                            <select id="tahun" name="tahun" class="form-select">
                                <option value="">Semua Tahun</option>
                                @foreach ($semuaTahun as $tahun)
                                    <option value="{{ $tahun }}" {{ request('tahun') == $tahun ? 'selected' : '' }}>
                                        {{ $tahun }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label for="transmisi" class="form-label">TRANMISI</label>
                            <select id="transmisi" name="transmisi" class="form-select">
                                <option value="">Semua Transmisi</option>
                                @foreach($semuaTransmisi as $transmisi_item)
                                    <option value="{{ $transmisi_item }}" {{ request('transmisi') == $transmisi_item ? 'selected' : '' }}>
                                        {{ $transmisi_item }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-primary w-100">Cari</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="row">
            @forelse ($stokMobil as $mobil)
                <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                    <div class="card h-100 position-relative">

                        {{-- ++ LABEL STATUS "TERSEDIA" / "TERJUAL" ++ --}}
                        <div style="position: absolute; top: 10px; right: 10px; z-index: 10;">
                            @if (in_array($mobil->id, $idMobilTerjual))
                                <span class="badge bg-danger fs-6 shadow-sm">Terjual</span>
                            @else
                                <span class="badge bg-success fs-6 shadow-sm">Tersedia</span>
                            @endif
                        </div>


                        @php
                            $fotos = json_decode($mobil->foto, true) ?? [];
                            $fotoUtama = $fotos[0] ?? null;
                        @endphp

                        @if ($fotoUtama)
                            <img src="{{ Storage::url($fotoUtama) }}" class="card-img-top" alt="{{ $mobil->nama }}" style="height: 180px; object-fit: cover;">
                        @else
                            <img src="https://via.placeholder.com/300x180.png?text=Tidak+Ada+Foto" class="card-img-top" alt="Tidak ada foto">
                        @endif

                        <div class="card-body pb-2">
                            <h5 class="card-title">{{ $mobil->brandmobil->nama }} {{ $mobil->nama }}</h5>
                            <p class="card-text fw-bold text-success">Rp {{ number_format($mobil->hargajual, 0, ',', '.') }}</p>
                            <hr class="my-2">
                            <small class="text-muted d-block">Tahun: {{ $mobil->tahun }}</small>
                            <small class="text-muted d-block"> {{ number_format($mobil->kilometer) }} KM  </small>
                            <small class="text-muted d-block">Transmisi: {{ $mobil->transmisi }}</small>
                            <small class="text-muted d-block">Plat: {{ $mobil->platnomor }}</small>
                            <small class="text-muted d-block">Warna: {{ $mobil->warna }}</small>
                            <small class="text-muted d-block">Posisi: {{ $mobil->posisi }}</small>
                        </div>

                        <div class="card-footer text-center">
                            <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#galleryModal-{{ $mobil->id }}">
                                Lihat Foto Lain ({{ count($fotos) }})
                            </button>
                        </div>
                    </div>
                </div>

                {{-- Kode Modal Gallery untuk setiap mobil--}}
                <div class="modal fade" id="galleryModal-{{ $mobil->id }}" tabindex="-1" aria-labelledby="galleryModalLabel-{{ $mobil->id }}" aria-hidden="true">
                    <div class="modal-dialog modal-lg modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="galleryModalLabel-{{ $mobil->id }}">{{ $mobil->brandmobil->nama }} {{ $mobil->nama }}</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <div id="carousel-{{ $mobil->id }}" class="carousel slide" data-bs-ride="carousel">
                                    <div class="carousel-inner">
                                        @forelse ($fotos as $index => $foto)
                                            <div class="carousel-item {{ $index == 0 ? 'active' : '' }}">
                                                <img src="{{ Storage::url($foto) }}" class="d-block w-100" alt="Foto {{ $index + 1 }}">
                                            </div>
                                        @empty
                                             <div class="carousel-item active">
                                                <img src="https://via.placeholder.com/800x600.png?text=Tidak+Ada+Foto" class="d-block w-100" alt="Tidak ada foto">
                                            </div>
                                        @endforelse
                                    </div>
                                    @if(count($fotos) > 1)
                                    <button class="carousel-control-prev" type="button" data-bs-target="#carousel-{{ $mobil->id }}" data-bs-slide="prev">
                                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                        <span class="visually-hidden">Previous</span>
                                    </button>
                                    <button class="carousel-control-next" type="button" data-bs-target="#carousel-{{ $mobil->id }}" data-bs-slide="next">
                                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                        <span class="visually-hidden">Next</span>
                                    </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-info text-center">
                        Tidak ada data mobil yang cocok dengan pencarian Anda.
                    </div>
                </div>
            @endforelse
        </div>

        {{-- Link Paginasi untuk navigasi halaman --}}
        <div class="d-flex justify-content-center mt-4">
            {{ $stokMobil->appends(request()->query())->links() }}
        </div>
    </div>
@endsection
