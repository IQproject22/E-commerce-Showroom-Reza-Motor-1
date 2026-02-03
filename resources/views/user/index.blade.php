@extends('second')

@section('title', 'Manajemen Pengguna')

@section('content')
    <div class="row">
        <div class="card">
            <div class="card-body">
                <h1 class="text-center mb-5">PENGGUNA</h1>

                @if (session('success'))
                    <div class="alert alert-success" role="alert"> {{ session('success') }} </div>
                @endif
                @if (session('error'))
                    <div class="alert alert-danger" role="alert"> {{ session('error') }} </div>
                @endif

                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="text-center">
                            <tr>
                                <th scope="col">ID</th>
                                <th scope="col">USERNAME</th>
                                <th scope="col">NO TELEPON</th>
                                <th scope="col">ALAMAT</th>
                                <th scope="col">PERAN (ROLE)</th>
                                <th scope="col">TANGGAL DAFTAR</th>
                                <th scope="col" style="width: 40%;">AKSI</th>
                            </tr>
                        </thead>
                        <tbody class="text-center">
                            @foreach ($users as $user)
                                <tr>
                                    <td>{{ $user->id }}</td>
                                    <td>{{ $user->username }}</td>
                                    <td>{{ $user->phone }}</td>
                                    <td>{{ $user->address }}</td>
                                    <td>
                                        <span
                                            class="badge bg-primary">{{ $roles[$user->role_id] ?? 'Tidak Diketahui' }}</span>
                                    </td>
                                    <td>{{ $user->created_at->format('d M Y') }}</td>
                                    <td>
                                        <div class="d-flex justify-content-center align-items-center gap-2">
                                            {{-- Form untuk UBAH ROLE --}}
                                            <form action="{{ route('users.updateRole', $user->id) }}" method="POST"
                                                class="d-flex gap-1">
                                                @csrf
                                                @method('PUT')
                                                <select name="role_id" class="form-select form-select-sm"
                                                    style="width: 150px;">
                                                    @foreach ($roles as $id => $nama)
                                                        <option value="{{ $id }}"
                                                            {{ $user->role_id == $id ? 'selected' : '' }}>
                                                            {{ $nama }}
                                                        </option>
                                                    @endforeach
                                                </select>

                                                <button type="submit" class="btn btn-sm btn-primary"
                                                    title="Simpan Perubahan Role">
                                                    <i class="bi bi-check-lg"></i>
                                                </button>
                                            </form>

                                            <form id="deleteForm_{{ $user->id }}"
                                                action="{{ route('users.destroy', $user->id) }}" method="POST">
                                                @csrf
                                                @method('DELETE')

                                                <button type="button" class="btn btn-sm btn-danger"
                                                    onclick="confirmDelete('{{ $user->id }}')" title="Hapus Pengguna">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
