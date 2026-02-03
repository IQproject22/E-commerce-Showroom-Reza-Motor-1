@extends('second')

@section('content')
    @php
        use Illuminate\Support\Str;
    @endphp

    <div class="row">
        <div class="card">
            <div class="card-body">
                <h1 class="text-center mb-5">Data Mobil</h1>

                <div class="d-flex justify-content-between mb-3">
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#tambahModal">
                        Tambah Data
                    </button>

                    <form action="{{ route('modelmobil.index') }}" method="GET" class="d-flex">
                        <input type="text" class="form-control me-2" name="search" placeholder="Cari Mobil..."
                            value="{{ request('search') }}">
                        <button type="submit" class="btn btn-info">Cari</button>
                    </form>
                </div>
                @if (session('success'))
                    <div class="alert alert-success" role="alert"> {{ session('success') }} </div>
                @endif
                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle">
                        <thead class="text-center">
                            <tr>
                                <th>NO</th>
                                <th>BRAND</th>
                                <th>NAMA</th>
                                <th>TRANSMISI</th>
                                <th>PLAT NOMOR</th>
                                <th>HARGA MODAL</th>
                                <th>HARGA JUAL</th>
                                <th>FOTO</th>
                                <th>STATUS</th>
                                <th>AKSI</th>
                            </tr>
                        </thead>
                        <tbody class="text-center">
                            @foreach ($modelmobil as $no => $hasil)
                                <tr>
                                    <td>{{ $no + 1 }}</td>
                                    <td>{{ $hasil->brandmobil->nama }}</td>
                                    <td>{{ $hasil->nama }}</td>
                                    <td>{{ $hasil->transmisi }}</td>
                                    <td>{{ $hasil->platnomor }}</td>
                                    <td>{{ 'Rp ' . number_format((int) $hasil->hargamodal, 0, ',', '.') }}</td>
                                    <td>{{ 'Rp ' . number_format((int) $hasil->hargajual, 0, ',', '.') }}</td>
                                    <td>
                                        @php
                                            $fotos = json_decode($hasil->foto, true);
                                        @endphp
                                        @if (is_array($fotos) && count($fotos) > 0)
                                            <img src="{{ asset('storage/' . $fotos[0]) }}" alt="{{ $hasil->nama }}" class="img-thumbnail" style="max-height: 50px; cursor: pointer;" data-bs-toggle="modal" data-bs-target="#detailModal{{ $hasil->id }}">
                                            @if (count($fotos) > 1)
                                                <span class="badge bg-secondary">+{{ count($fotos) - 1 }}</span>
                                            @endif
                                        @else
                                            <span class="text-muted">Tidak ada foto</span>
                                        @endif
                                    </td>

                                    <td>
                                        @if (isset($soldCarsData[$hasil->id]))
                                            @php
                                                // Ambil ID customer dari data yang sudah siapkan di controller
                                                $customerId = $soldCarsData[$hasil->id];
                                            @endphp
                                            {{-- Arahkan link ke route 'customer.show' (detail customer) --}}
                                            <a href="{{ route('customer.show', $customerId) }}" class="badge bg-danger text-decoration-none" title="Lihat Detail Customer">
                                                Terjual
                                            </a>
                                        @else
                                            <span class="badge bg-success">Tersedia</span>
                                        @endif
                                    </td>

                                    <td>
                                        <div class="d-flex justify-content-center align-items-center gap-1">
                                            <button type="button" class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#detailModal{{ $hasil->id }}" title="Lihat Detail Mobil">
                                                <i class="bi bi-info-circle"></i>
                                            </button>

                                            <a href="{{ url('/modelmobil/' . $hasil->id . '/edit') }}" class="btn btn-success btn-sm" title="Edit Mobil">
                                                <i class="bi bi-pencil-square"></i>
                                            </a>

                                            <form id="deleteForm_{{ $hasil->id }}"
                                                action="{{ route('modelmobil.destroy', $hasil->id) }}" method="post">
                                                @csrf
                                                @method('delete')
                                                <button type="button" class="btn btn-danger btn-sm"
                                                        data-bs-toggle="modal" data-bs-target="#deleteModal"
                                                        onclick="confirmDelete('{{ $hasil->id }}')" title="Hapus Mobil">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>


                                <div class="modal fade" id="detailModal{{ $hasil->id }}" tabindex="-1" aria-labelledby="detailModalLabel{{ $hasil->id }}" aria-hidden="true">
                                    <div class="modal-dialog modal-lg modal-dialog-centered">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="detailModalLabel{{ $hasil->id }}">Detail Mobil: {{ $hasil->brandmobil->nama }} {{ $hasil->nama }}</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        @if (is_array($fotos) && count($fotos) > 0)
                                                            <div id="carouselDetail{{ $hasil->id }}" class="carousel slide" data-bs-ride="carousel">
                                                                <div class="carousel-inner">
                                                                    @foreach ($fotos as $index => $foto)
                                                                        <div class="carousel-item {{ $index == 0 ? 'active' : '' }}">
                                                                            <img src="{{ asset('storage/' . $foto) }}" class="d-block w-100 rounded" alt="Foto {{ $index + 1 }}">
                                                                        </div>
                                                                    @endforeach
                                                                </div>
                                                                <button class="carousel-control-prev" type="button" data-bs-target="#carouselDetail{{ $hasil->id }}" data-bs-slide="prev">
                                                                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                                                    <span class="visually-hidden">Previous</span>
                                                                </button>
                                                                <button class="carousel-control-next" type="button" data-bs-target="#carouselDetail{{ $hasil->id }}" data-bs-slide="next">
                                                                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                                                    <span class="visually-hidden">Next</span>
                                                                </button>
                                                            </div>
                                                        @else
                                                            <p class="text-center text-muted">Tidak ada foto tersedia.</p>
                                                        @endif
                                                    </div>

                                                    <div class="col-md-6">
                                                        <h4 class="mb-3">Deskripsi</h4>
                                                        <p class="text-start">{{ $hasil->deskripsi ?: 'Tidak ada deskripsi.' }}</p>
                                                        <hr>
                                                        <ul class="list-group list-group-flush text-start">
                                                            <li class="list-group-item d-flex justify-content-between"><strong>Harga Jual:</strong> <span>{{ 'Rp ' . number_format((int) $hasil->hargajual, 0, ',', '.') }}</span></li>
                                                            <li class="list-group-item d-flex justify-content-between"><strong>Tahun:</strong> <span>{{ $hasil->tahun }}</span></li>
                                                            <li class="list-group-item d-flex justify-content-between"><strong>Kilometer:</strong> <span>{{ number_format($hasil->kilometer, 0, ',', '.') }} km</span></li>
                                                            <li class="list-group-item d-flex justify-content-between"><strong>Transmisi:</strong> <span>{{ $hasil->transmisi }}</span></li>
                                                            <li class="list-group-item d-flex justify-content-between"><strong>Bahan Bakar:</strong> <span>{{ $hasil->bahanbakar }}</span></li>
                                                            <li class="list-group-item d-flex justify-content-between"><strong>Plat Nomor:</strong> <span>{{ $hasil->platnomor }}</span></li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>


    <div class="modal fade" id="tambahModal" tabindex="-1" aria-labelledby="tambahModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{ route('modelmobil.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="tambahModalLabel">Tambah Data Model Mobil</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="brandmobil_id" class="form-label">BRAND</label>
                            <select class="form-select" name="brandmobil_id" id="brandmobil_id" required>
                                <option value="">Pilih Brand</option>
                                @foreach ($brandmobil as $brand)
                                    <option value="{{ $brand->id }}">{{ $brand->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="nama" class="form-label">NAMA MODEL</label>
                            <input type="text" class="form-control" name="nama" id="nama" required>
                        </div>
                        <div class="mb-3">
                            <label for="transmisi" class="form-label">TRANSMISI</label>
                            <select class="form-select" name="transmisi" id="transmisi" required>
                                <option value="">Pilih Transmisi</option>
                                <option value="Manual">Manual</option>
                                <option value="Automatic">Automatic</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="kilometer" class="form-label">KILOMETER</label>
                            <input type="text" class="form-control" name="kilometer" id="kilometer" required>
                        </div>
                        <div class="mb-3">
                            <label for="tahun" class="form-label">TAHUN</label>
                            <input type="text" class="form-control" name="tahun" id="tahun" required>
                        </div>
                        <div class="mb-3">
                            <label for="warna" class="form-label">WARNA</label>
                            <input type="text" class="form-control" name="warna" id="warna" required>
                        </div>
                        <div class="mb-3">
                            <label for="platnomor" class="form-label">PLAT NOMOR</label>
                            <input type="text" class="form-control" name="platnomor" id="platnomor" required>
                        </div>
                        <div class="mb-3">
                            <label for="hargamodal" class="form-label">HARGA MODAL</label>
                            <input type="number" class="form-control" name="hargamodal" id="hargamodal" required>
                        </div>
                         <div class="mb-3">
                            <label for="hargajual" class="form-label">HARGA JUAL</label>
                            <input type="number" class="form-control" name="hargajual" id="hargajual" required>
                        </div>
                        <div class="mb-3">
                            <label for="bahanbakar" class="form-label">BAHAN BAKAR</label>
                            <input type="text" class="form-control" name="bahanbakar" id="bahanbakar" required>
                        </div>
                        <div class="mb-3">
                            <label for="deskripsi" class="form-label">DESKRIPSI</label>
                            <input type="text" class="form-control" name="deskripsi" id="deskripsi">
                        </div>
                        {{-- <div class="mb-3">
                            <label for="posisi" class="form-label">POSISI</label>
                            <select class="form-select" name="posisi" id="posisi" required>
                                <option value="">Pilih Posisi</option>
                                <option value="REZA MOTOR 1">REZA MOTOR 1</option>
                                <option value="REZA MOTOR 2">REZA MOTOR 2</option>
                                <option value="REZA MOTOR 3">REZA MOTOR 3</option>
                                <option value="LUAR KOTA">LUAR KOTA</option>
                            </select>
                        </div> --}}
                        <div class="mb-3">
                            <label for="foto" class="form-label">FOTO MOBIL (BISA PILIH LEBIH DARI SATU)</label>
                            <input type="file" class="form-control" name="foto[]" id="foto" multiple
                                accept="image/*" onchange="previewImages()">
                        </div>
                        <div id="preview" class="row"></div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Tambah</button>
                    </div>
                </form>
            </div>
        </div>
    </div>


    <script>
        function previewImages() {
            const preview = document.getElementById('preview');
            preview.innerHTML = ''; // Clear existing previews
            const files = document.getElementById('foto').files;

            Array.from(files).forEach(file => {
                if (file.type.startsWith('image/')) {
                    const img = document.createElement('img');
                    img.classList.add('img-fluid', 'm-2');
                    img.style.maxHeight = '150px';
                    img.style.maxWidth = '150px';
                    img.src = URL.createObjectURL(file);
                    preview.appendChild(img);
                }
            });
        }
        // Pastikan punya script untuk confirmDelete jika menggunakan modal konfirmasi
        // function confirmDelete(id) {
        //     // Contoh sederhana:
        //     // document.getElementById('deleteFormToSubmit').action = '/modelmobil/' + id;
        // }
    </script>
@endsection
