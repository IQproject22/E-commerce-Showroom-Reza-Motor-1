@extends('second')

@section('content')
    <div class="container-fluid">

        <h1 class="h3 mb-4 text-gray-800">Laporan Penjualan</h1>

        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Filter Laporan</h6>
            </div>
            <div class="card-body">
                <form method="GET" action="{{ route('laporan.penjualan') }}">
                    <div class="row align-items-end">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="tanggal_mulai">Tanggal Mulai</label>
                                <input type="date" id="tanggal_mulai" name="tanggal_mulai" class="form-control"
                                    value="{{ $request->tanggal_mulai }}">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="tanggal_akhir">Tanggal Akhir</label>
                                <input type="date" id="tanggal_akhir" name="tanggal_akhir" class="form-control"
                                    value="{{ $request->tanggal_akhir }}">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="brandmobil_id">Brand Mobil</label>
                                <select id="brandmobil_id" name="brandmobil_id" class="form-control">
                                    <option value="">-- Semua Brand --</option>
                                    @foreach ($brands as $brand)
                                        <option value="{{ $brand->id }}"
                                            {{ $request->brandmobil_id == $brand->id ? 'selected' : '' }}>
                                            {{ $brand->nama }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>


                        {{--  DROPDOWN BARU UNTUK FILTER MARKETING  --}}

                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="marketing_id">Marketing</label>
                                <select id="marketing_id" name="marketing_id" class="form-control">
                                    <option value="">-- Semua Marketing --</option>
                                    @foreach ($marketingUsers as $marketing)
                                        <option value="{{ $marketing->id }}"
                                            {{ $request->marketing_id == $marketing->id ? 'selected' : '' }}>
                                            {{ $marketing->username }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="col-md-1">
                            <div class="form-group">
                                <button type="submit" class="btn btn-primary"><i class="bi bi-search"></i></button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>


        <div class="row">

        </div>

        {{-- Tabel Data Rinci --}}
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Data Rinci Penjualan</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    {{-- <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0"> --}}
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>TANGGAL</th>
                                <th>NAMA CUSTOMER</th>
                                <th>SALES</th> {{-- <-- Judul Kolom --}}
                                <th>MOBIL</th>
                                <th>HARGA TERJUAL</th>
                                <th>KEUNTUNGAN</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($laporan as $item)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $item->created_at->format('d F Y') }}</td>
                                    <td>{{ $item->nama }}</td>

                                    {{--  TAMPILKAN NAMA MARKETING DI SINI  --}}
                                    <td>{{ $item->marketing->username ?? 'N/A' }}</td>

                                    <td>{{ $item->modelmobil->nama ?? 'Data Mobil Dihapus' }}</td>
                                    <td>Rp {{ number_format($item->modelmobil->hargajual ?? 0, 0, ',', '.') }}</td>
                                    <td>Rp
                                        {{ number_format(($item->modelmobil->hargajual ?? 0) - ($item->modelmobil->hargamodal ?? 0), 0, ',', '.') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center">Tidak ada data ditemukan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
