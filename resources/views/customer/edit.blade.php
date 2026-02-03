@extends('second')

@section('title', 'Edit Customer')

@section('content')
    <div class="row">
        <div class="card">
            <div class="card-body">
                <h1 class="text-center mb-5">Edit Data Customer</h1>

                @if (session('success'))
                    <div class="alert alert-success" role="alert"> {{ session('success') }} </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('customer.update', $customer->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="nama" class="form-label">NAMA CUSTOMER</label>
                        <input type="text" class="form-control" name="nama" id="nama"
                            value="{{ $customer->nama }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="brandmobil_id" class="form-label">BRAND</label>
                        <select class="form-select" name="brandmobil_id" id="brand" required>
                            <option value="">-- Pilih Brand --</option>
                            @foreach ($brandmobil as $brand)
                                <option value="{{ $brand->id }}"
                                    {{ $customer->brandmobil_id == $brand->id ? 'selected' : '' }}>
                                    {{ $brand->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="modelmobil_id" class="form-label">MODEL</label>
                        <select class="form-select" name="modelmobil_id" id="model" required>
                            <option value="">-- Pilih Brand Terlebih Dahulu --</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="transmisi" class="form-label">TRANSMISI</label>
                        <input type="text" class="form-control" name="transmisi" id="transmisi"
                            value="{{ $customer->transmisi }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="tahun" class="form-label">TAHUN</label>
                        <input type="text" class="form-control" name="tahun" id="tahun"
                            value="{{ $customer->tahun }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="warna" class="form-label">WARNA</label>
                        <input type="text" class="form-control" name="warna" id="warna"
                            value="{{ $customer->warna }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="platnomor" class="form-label">PLAT NOMOR</label>
                        <input type="text" class="form-control" name="platnomor" id="platnomor"
                            value="{{ $customer->platnomor }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="status" class="form-label">PEMBELIAN</label>
                        <select class="form-select" name="status" id="status" required>
                            <option value="">Pilih Status Pembelian</option>
                            <option value="Cash" {{ $customer->status == 'Cash' ? 'selected' : '' }}>Cash</option>
                            <option value="Kredit" {{ $customer->status == 'Kredit' ? 'selected' : '' }}>Kredit</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="nohp" class="form-label">NO HP</label>
                        <input type="text" class="form-control" name="nohp" id="nohp"
                            value="{{ $customer->nohp }}">
                    </div>

                    <div class="mb-3">
                        <label for="foto" class="form-label">FOTO</label>
                        <input type="file" class="form-control" name="foto[]" id="foto" multiple accept="image/*"
                            onchange="previewImages()">
                        <small class="form-text text-muted">Format: JPG, JPEG, PNG, GIF</small>
                    </div>

                    <div id="preview" class="d-flex flex-wrap mt-2"></div>

                    @if ($customer->foto)
                        <div class="mb-3">
                            <label class="form-label">Foto Saat Ini</label>
                            <div class="row">
                                @php
                                    $fotos = json_decode($customer->foto, true) ?: [];
                                @endphp

                                @foreach ($fotos as $index => $foto)
                                    <div class="col-md-4 mb-3">
                                        <div class="card">
                                            <div class="card-body">
                                                @php
                                                    $extension = pathinfo($foto, PATHINFO_EXTENSION);
                                                    $isImage = in_array(strtolower($extension), [
                                                        'jpg',
                                                        'jpeg',
                                                        'png',
                                                        'gif',
                                                    ]);
                                                @endphp

                                                @if ($isImage)
                                                    <img src="{{ asset('storage/' . $foto) }}" class="img-fluid mb-2"
                                                        style="max-height: 150px;">
                                                @else
                                                    <div class="document-icon mb-2">
                                                        <i class="bi bi-file-earmark-text" style="font-size: 3rem;"></i>
                                                        <p>{{ pathinfo($foto, PATHINFO_FILENAME) }}.{{ $extension }}
                                                        </p>
                                                    </div>
                                                @endif

                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="hapus_foto[]"
                                                        value="{{ $index }}" id="hapus_foto_{{ $index }}">
                                                    <label class="form-check-label" for="hapus_foto_{{ $index }}">
                                                        Hapus
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <div class="d-flex justify-content-end mt-4">
                        <a href="{{ route('customer.index') }}" class="btn btn-secondary me-2">Batal</a>
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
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
                } else {
                    // For non-image files
                    const fileDiv = document.createElement('div');
                    fileDiv.classList.add('m-2', 'p-2', 'border', 'rounded');
                    fileDiv.innerHTML = `
                        <i class="bi bi-file-earmark"></i>
                        <span>${file.name}</span>
                    `;
                    preview.appendChild(fileDiv);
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
                updateModels(brandId);
            });

            // Ketika model dipilih
            $('#model').on('change', function() {
                updateModelDetails();
            });

            let initialBrandId = $('#brand').val();
            if (initialBrandId) {
                updateModels(initialBrandId, {{ $customer->modelmobil_id }});
            }

            function updateModels(brandId, selectedModelId = null) {
                if (brandId) {
                    $('#model').html('<option value="">Loading...</option>');

                    $.ajax({
                        url: '/brandmobil/' + brandId + '/models',
                        type: 'GET',
                        dataType: 'json',
                        success: function(data) {
                            let options = '<option value="">-- Pilih Model --</option>';
                            data.forEach(function(model) {
                                const selected = (selectedModelId && model.id ==
                                    selectedModelId) ? 'selected' : '';
                                options +=
                                    `<option value="${model.id}" ${selected}>${model.nama}</option>`;
                            });
                            $('#model').html(options);

                            if (selectedModelId) {
                                updateModelDetails();
                            } else {

                            }
                        },
                        error: function(xhr, status, error) {
                            console.error('Error loading models:', error);
                            $('#model').html('<option value="">-- Error loading models --</option>');
                        }
                    });
                } else {
                    $('#model').html('<option value="">-- Pilih Model --</option>');

                }
            }

            function updateModelDetails() {
                let modelId = $('#model').val();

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
                }
            }
        });
    </script>
@endsection
