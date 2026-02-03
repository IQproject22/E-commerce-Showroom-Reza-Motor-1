@extends('second')

@section('title', 'Dashboard')

@section('content')
   <div class="row">
        <div class="card">
            <div class="card-body">
                 <h1 class="text-center mb-5">BRAND</h1>

                {{-- TAMBAHKAN BLOK INI UNTUK MENAMPILKAN ERROR --}}
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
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
                                <th>ID</th>
                                <th>NAMA</th>
                                <th>AKSI</th>
                            </tr>
                        </thead>
                        <tbody class="text-center">
                            @foreach ($brandmobil as $no => $hasil)
                                <tr>
                                    <th>{{ $no + 1 }}</td>
                                    <td>{{ $hasil->nama }}</td>
                                    <td>
                                        <form id="deleteForm_{{ $hasil->id }}"
                                            action="{{ route('brandmobil.destroy', $hasil->id) }}" method="post">
                                            @csrf
                                            @method('delete')
                                            <a href="{{ url('/brandmobil/' . $hasil->id . '/edit') }}"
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
    <div class="modal fade" id="tambahModal" tabindex="-1" aria-labelledby="tambahModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <!-- Form tambah data -->
                <form action="{{ route('brandmobil.store') }}" method="POST">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="tambahModalLabel">Tambah Data Brand</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="nama" class="form-label">NAMA</label>
                            <input type="text" class="form-control" name="nama" id="nama">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Tambah</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
