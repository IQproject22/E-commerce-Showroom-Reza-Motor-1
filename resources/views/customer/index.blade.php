@extends('second')

@section('title', 'Dashboard')

@section('content')
    <div class="row">
        <div class="card">
            <div class="card-body">
                <h1 class="text-center mb-5">DATA PENJUALAN</h1>
                <button type="button" class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#tambahModal">
                    Tambah Data
                </button>
                @if (session('success'))
                    <div class="alert alert-success" role="alert"> {{ session('success') }} </div>
                @endif
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="text-center">
                            <tr>
                                <th scope="col">ID</th>
                                <th scope="col">NAMA CUSTOMER</th>
                                <th scope="col">SALES</th>
                                <th scope="col">BRAND</th>
                                <th scope="col">TIPE</th>
                                <th scope="col">TRANSMISI</th>
                                <th scope="col">TAHUN</th>
                                <th scope="col">WARNA</th>
                                <th scope="col">PLAT NOMOR</th>
                                <th scope="col">STATUS</th>
                                <th scope="col">NO HP</th>
                                <th scope="col">DOKUMEN</th>
                                <th scope="col">TANGGAL</th>
                                <th scope="col">AKSI</th>
                            </tr>
                        </thead>
                        <tbody class="text-center">
                            @foreach ($customers as $no => $hasil)
                                <tr>
                                    <td>{{ $no + 1 }}</td>
                                    <td>{{ $hasil->nama }}</td>
                                    <td>{{ $hasil->marketing->username ?? 'N/A' }}</td>
                                    <td>{{ $hasil->brandmobil->nama }}</td>
                                    <td>{{ $hasil->modelmobil->nama }}</td>
                                    <td>{{ $hasil->transmisi }}</td>
                                    <td>{{ $hasil->tahun }}</td>
                                    <td>{{ $hasil->warna }}</td>
                                    <td>{{ $hasil->platnomor }}</td>
                                    <td>{{ $hasil->status }}</td>
                                    <td>{{ $hasil->nohp }}</td>
                                    <td>
                                        @if ($hasil->foto)
                                            @php
                                                $fotos = json_decode($hasil->foto, true);
                                            @endphp

                                            @if (is_array($fotos) && count($fotos) > 0)
                                                <div class="d-flex gap-2 justify-content-center">
                                                    @foreach ($fotos as $index => $foto)
                                                        <img src="{{ asset('storage/' . $foto) }}" alt="{{ $hasil->nama }}"
                                                            class="img-thumbnail" style="max-height: 50px;"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#gambarModal{{ $hasil->id }}_{{ $index }}"
                                                            style="cursor: pointer;">
                                                    @endforeach
                                                </div>
                                                @foreach ($fotos as $index => $foto)
                                                    <div class="modal fade"
                                                        id="gambarModal{{ $hasil->id }}_{{ $index }}"
                                                        tabindex="-1" aria-hidden="true">
                                                        <div class="modal-dialog modal-lg">
                                                            <div class="modal-content">
                                                                <div class="modal-header">
                                                                    <h5 class="modal-title">{{ $hasil->nama }} - Foto
                                                                        {{ $index + 1 }}</h5>
                                                                    <button type="button" class="btn-close"
                                                                        data-bs-dismiss="modal" aria-label="Close"></button>
                                                                </div>
                                                                <div class="modal-body text-center">
                                                                    <img src="{{ asset('storage/' . $foto) }}"
                                                                        class="img-fluid" alt="{{ $hasil->nama }}">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            @else
                                                <span class="text-muted">Tidak ada foto</span>
                                            @endif
                                        @else
                                            <span class="text-muted">Tidak ada foto</span>
                                        @endif
                                    </td>
                                    <td>{{ $hasil->created_at }}</td>
                                  <td>
                                        <form id="deleteForm_{{ $hasil->id }}"
                                            action="{{ route('customer.destroy', $hasil->id) }}" method="post">
                                            @csrf
                                            @method('delete')
                                            <a href="{{ url('/customer/' . $hasil->id . '/edit') }}"
                                                class="btn btn-success"><i class="bi bi-pencil-square"></i></a>
                                            <button type="button" class="btn btn-danger"
                                                onclick="confirmDelete('{{ $hasil->id }}')"><i
                                                    class="bi bi-trash"></i></button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Tambah Data -->
    <div class="modal fade" id="tambahModal" tabindex="-1" aria-labelledby="tambahModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{ route('customer.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="tambahModalLabel">TAMBAH DATA CUSTOMER</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="nama" class="form-label">NAMA CUSTOMER</label>
                            <input type="text" class="form-control" name="nama" id="nama" required>
                        </div>

                        <div class="mb-3">
                            <label for="marketing_id" class="form-label">SALES</label>
                            <select class="form-select" name="marketing_id" id="marketing_id" required>
                                <option value="">-- Pilih Marketing --</option>
                                @foreach($marketingUsers as $marketing)
                                    <option value="{{ $marketing->id }}">{{ $marketing->username }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="brandmobil_id" class="form-label">BRAND</label>
                            <select class="form-select" name="brandmobil_id" id="brand" required>
                                <option value="">-- Pilih Brand --</option>
                                @foreach($brandmobil as $brand)
                                    <option value="{{ $brand->id }}">{{ $brand->nama }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="modelmobil_id" class="form-label">MODEL</label>
                            <select class="form-select" name="modelmobil_id" id="model" required>
                                <option value="">-- Pilih Model --</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="transmisi" class="form-label">TRANSMISI</label>
                            <input type="text" class="form-control" name="transmisi" id="transmisi" readonly>
                        </div>

                        <div class="mb-3">
                            <label for="tahun" class="form-label">TAHUN</label>
                            <input type="text" class="form-control" name="tahun" id="tahun" readonly>
                        </div>

                        <div class="mb-3">
                            <label for="warna" class="form-label">WARNA</label>
                            <input type="text" class="form-control" name="warna" id="warna" readonly>
                        </div>

                        <div class="mb-3">
                            <label for="platnomor" class="form-label">PLAT NOMOR</label>
                            <input type="text" class="form-control" name="platnomor" id="platnomor" readonly>
                        </div>

                        <div class="mb-3">
                            <label for="status" class="form-label">PEMBELIAN</label>
                            <select class="form-select" name="status" id="status" required>
                                <option value="">Pilih Jenis Pembelian</option>
                                <option value="Cash">Cash</option>
                                <option value="Kredit">Kredit</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="nohp" class="form-label">NO HP</label>
                            <input type="text" class="form-control" name="nohp" id="nohp">
                        </div>

                        <div class="mb-3">
                            <label for="foto" class="form-label">FOTO</label>
                            <input type="file" class="form-control" name="foto[]" id="foto" multiple accept="image/*" onchange="previewImages()">
                            <small class="form-text text-muted">Format: JPG, JPEG, PNG, GIF</small>
                        </div>

                        <div id="preview" class="d-flex flex-wrap mt-2"></div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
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
    </script>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            // Ketika brand dipilih
            $('#brand').on('change', function() {
                let brandId = $(this).val();

                if (brandId) {
                    $('#model').html('<option value="">Loading...</option>');

                    $.ajax({
                        url: '/brandmobil/' + brandId + '/models',
                        type: 'GET',
                        dataType: 'json',
                        success: function(data) {
                            let options = '<option value="">-- Pilih Model --</option>';
                            data.forEach(function(model) {
                                options += `<option value="${model.id}">${model.nama}</option>`;
                            });
                            $('#model').html(options);
                        },
                        error: function(xhr, status, error) {
                            console.error('Error loading models:', error);
                            $('#model').html('<option value="">-- Error loading models --</option>');
                        }
                    });
                } else {
                    $('#model').html('<option value="">-- Pilih Model --</option>');
                }

                // Reset fields
                $('#transmisi, #tahun, #warna, #platnomor').val('');
            });

            // Ketika model dipilih
            $('#model').on('change', function() {
                let modelId = $(this).val();

                if (modelId) {
                    $.ajax({
                        url: '/modelmobil/' + modelId + '/details',
                        type: 'GET',
                        dataType: 'json',
                        success: function(data) {
                            $('#transmisi').val(data.transmisi);
                            $('#tahun').val(data.tahun);
                            $('#warna').val(data.warna);
                            $('#platnomor').val(data.platnomor);
                        },
                        error: function(xhr, status, error) {
                            console.error('Error loading model details:', error);
                        }
                    });
                } else {
                    $('#transmisi, #tahun, #warna, #platnomor').val('');
                }
            });
        });
    </script>
@endsection
