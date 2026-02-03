@extends('second')

@section('content')
<div class="container mt-4">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            {{-- Menggunakan relasi untuk menampilkan nama customer --}}
            <h4 class="mb-0">Detail Customer: {{ $customer->nama }}</h4>
            {{-- Tombol untuk kembali ke halaman sebelumnya (daftar mobil) --}}
            <a href="{{ url()->previous() }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>
        <div class="card-body">
            <div class="row">

                <div class="col-md-5">
                    <h5>Dokumen / Foto Customer</h5>
                    <hr>
                    @php
                        // Decode JSON foto dari data customer
                        $fotos = json_decode($customer->foto, true);
                    @endphp
                    @if (is_array($fotos) && count($fotos) > 0)
                        <div id="carouselCustomer" class="carousel slide" data-bs-ride="carousel">
                            <div class="carousel-inner">
                                @foreach ($fotos as $index => $foto)
                                    <div class="carousel-item {{ $index == 0 ? 'active' : '' }}">
                                        {{-- Mengambil foto dari storage --}}
                                        <img src="{{ asset('storage/' . $foto) }}" class="d-block w-100 rounded" alt="Foto Customer {{ $index + 1 }}" style="max-height: 400px; object-fit: cover;">
                                    </div>
                                @endforeach
                            </div>
                            @if (count($fotos) > 1)
                                <button class="carousel-control-prev" type="button" data-bs-target="#carouselCustomer" data-bs-slide="prev">
                                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                    <span class="visually-hidden">Previous</span>
                                </button>
                                <button class="carousel-control-next" type="button" data-bs-target="#carouselCustomer" data-bs-slide="next">
                                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                    <span class="visually-hidden">Next</span>
                                </button>
                            @endif
                        </div>
                    @else
                        <div class="text-center p-5 border rounded">
                            <p class="text-muted mb-0">Tidak ada foto yang diunggah.</p>
                        </div>
                    @endif
                </div>

                {{-- Kolom Kanan: Detail Informasi --}}
                <div class="col-md-7">
                    <h5>Informasi Pembelian</h5>
                    <hr>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between">
                            <strong>Nama Customer:</strong>
                            <span>{{ $customer->nama }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <strong>No. HP:</strong>
                            <span>{{ $customer->nohp ?: '-' }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <strong>Status:</strong>
                            {{-- Menampilkan status dengan badge --}}
                            <span class="badge bg-primary">{{ $customer->status }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <strong>Tanggal Transaksi:</strong>
                             {{-- Format tanggal agar lebih mudah dibaca --}}
                            <span>{{ $customer->created_at->format('d F Y') }}</span>
                        </li>
                    </ul>

                    <h5 class="mt-4">Detail Mobil yang Dibeli</h5>
                    <hr>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between">
                            <strong>Merek:</strong>
                            {{-- Menggunakan relasi ke brandmobil --}}
                            <span>{{ $customer->brandmobil->nama }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <strong>Model:</strong>
                             {{-- Menggunakan relasi ke modelmobil --}}
                            <span>{{ $customer->modelmobil->nama }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <strong>Plat Nomor:</strong>
                            <span>{{ $customer->platnomor }}</span>
                        </li>
                         <li class="list-group-item d-flex justify-content-between">
                            <strong>Tahun:</strong>
                            <span>{{ $customer->tahun }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <strong>Warna:</strong>
                            <span>{{ $customer->warna }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <strong>Transmisi:</strong>
                            <span>{{ $customer->transmisi }}</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
