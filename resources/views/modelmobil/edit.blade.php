@extends('second')

@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4>Edit Model Mobil</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('modelmobil.update', $modelmobil->id) }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="brandmobil_id" class="form-label">BRAND</label>
                            <select class="form-select" name="brandmobil_id" id="brandmobil_id" required>
                                <option value="">Pilih Brand</option>
                                @foreach ($brandmobil as $brand)
                                    <option value="{{ $brand->id }}"
                                        {{ $modelmobil->brandmobil_id == $brand->id ? 'selected' : '' }}>
                                        {{ $brand->nama }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="nama" class="form-label">NAMA MODEL</label>
                            <input type="text" class="form-control" name="nama" id="nama"
                                value="{{ $modelmobil->nama }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="transmisi" class="form-label">TRANSMISI</label>
                            <select class="form-select" name="transmisi" id="transmisi" required>
                                <option value="">Pilih Transmisi</option>
                                <option value="Manual" {{ $modelmobil->transmisi == 'Manual' ? 'selected' : '' }}>Manual
                                </option>
                                <option value="Automatic" {{ $modelmobil->transmisi == 'Automatic' ? 'selected' : '' }}>
                                    Automatic</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="kilometer" class="form-label">KILOMETER</label>
                            <input type="text" class="form-control" name="kilometer" id="kilometer"
                                value="{{ $modelmobil->kilometer }}" required>
                        </div>



                        <div class="mb-3">
                            <label for="tahun" class="form-label">TAHUN</label>
                            <input type="text" class="form-control" name="tahun" id="tahun"
                                value="{{ $modelmobil->tahun }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="warna" class="form-label">WARNA</label>
                            <input type="text" class="form-control" name="warna" id="warna"
                                value="{{ $modelmobil->warna }}" required>
                        </div>


                        <div class="mb-3">
                            <label for="platnomor" class="form-label">PLAT NOMOR</label>
                            <input type="text" class="form-control" name="platnomor" id="platnomor"
                                value="{{ $modelmobil->platnomor }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="hargamodal" class="form-label">HARGA MODAL</label>
                            <input type="text" class="form-control" name="hargamodal" id="hargamodal"
                                value="{{ $modelmobil->hargamodal }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="hargajual" class="form-label">HARGA JUAL</label>
                            <input type="text" class="form-control" name="hargajual" id="hargajual"
                                value="{{ $modelmobil->hargajual }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="bahanbakar" class="form-label">BAHAN BAKAR</label>
                            <input type="text" class="form-control" name="bahanbakar" id="bahanbakar"
                                value="{{ $modelmobil->bahanbakar }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="deskripsi" class="form-label">Deskripsi</label>
                            <textarea class="form-control" name="deskripsi" id="deskripsi" rows="5">{{ $modelmobil->deskripsi }}</textarea>
                        </div>


                        {{-- <div class="mb-3">
                            <label for="posisi" class="form-label">POSISI</label>
                            <select class="form-select" name="posisi" id="posisi" required>
                                <option value="">Pilih posisi</option>
                                <option value="Reza Motor 1" {{ $modelmobil->posisi == 'Reza Motor 1' ? 'selected' : '' }}>
                                    REZA
                                    MOTOR 1</option>
                                <option value="Reza Motor 2" {{ $modelmobil->posisi == 'Reza Motor 2' ? 'selected' : '' }}>
                                    REZA
                                    MOTOR 2</option>
                                <option value="Reza Motor 3" {{ $modelmobil->posisi == 'Reza Motor 3' ? 'selected' : '' }}>
                                    REZA
                                    MOTOR 3</option>
                                <option value="Luar Kota" {{ $modelmobil->posisi == 'LUAR KOTA' ? 'selected' : '' }}>LUAR
                                    KOTA
                                </option>
                            </select>
                        </div> --}}

                        <div class="mb-3">
                            <label for="foto" class="form-label">TAMBAH FOTO MOBIL (BISA PILIH LEBIH DARI
                                SATU)</label>
                            <input type="file" class="form-control" name="foto[]" id="foto" accept="image/*"
                                multiple>
                            <small class="form-text text-muted">Format: JPG, JPEG, PNG, GIF (max: 2MB per foto)</small>
                        </div>

                        @if ($modelmobil->foto)
                            @php
                                $fotos = json_decode($modelmobil->foto, true) ?: [];
                            @endphp

                            @if (count($fotos) > 0)
                                <div class="mb-4">
                                    <label class="form-label">Foto Saat Ini:</label>
                                    <div class="row">
                                        @foreach ($fotos as $index => $foto)
                                            <div class="col-md-3 mb-3">
                                                <div class="card">
                                                    <img src="{{ asset('storage/' . $foto) }}"
                                                        alt="{{ $modelmobil->nama }}" class="card-img-top"
                                                        style="height: 150px; object-fit: cover;">
                                                    <div class="card-body p-2 text-center">
                                                        <div class="form-check">
                                                            <input class="form-check-input" type="checkbox"
                                                                name="hapus_foto[]" value="{{ $index }}"
                                                                id="hapus_foto_{{ $index }}">
                                                            <label class="form-check-label"
                                                                for="hapus_foto_{{ $index }}">
                                                                Hapus foto ini
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        @endif
                        <div class="mb-3">
                            <a href="{{ route('modelmobil.index') }}" class="btn btn-secondary">Kembali</a>
                            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
