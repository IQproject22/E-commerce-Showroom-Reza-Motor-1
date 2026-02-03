<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{

   public function index()
{
    // Ambil semua data user dari database
    $users = User::all();


    $roles = [
        1 => 'Admin',
        2 => 'Marketing',
        3 => 'Customer',
    ];

    // Kirim data ke view menggunakan method with()
    return view('user.index')
        ->with('users', $users)
        ->with('roles', $roles);
}

    /**
     * Mengupdate peran (role) seorang pengguna.
     */
    public function updateRole(Request $request, string $id)
    {
        // Validasi input, pastikan role_id yang dikirim ada di antara 1, 2, 3
        $request->validate([
            'role_id' => 'required|integer|in:1,2,3',
        ]);

        // Cari user berdasarkan ID
        $user = User::findOrFail($id);

        // Update role_id
        $user->role_id = $request->role_id;
        $user->save();

        // Redirect  ke halaman index dengan pesan sukses
        return redirect()->route('users.index')->with('success', 'Role pengguna berhasil diperbarui.');
    }

        public function destroy(string $id)
    {
        // Cari user berdasarkan ID, jika tidak ketemu akan error 404
        $user = User::findOrFail($id);

        // PENTING: Tambahkan pengecekan keamanan
        // 1. Mencegah admin menghapus akunnya sendiri
        if (Auth::id() == $user->id) {
            return redirect()->route('users.index')->with('error', 'Anda tidak dapat menghapus akun Anda sendiri!');
        }

        if ($user->id == 1) {
            return redirect()->route('users.index')->with('error', 'Akun Super Admin (ID:1) tidak dapat dihapus.');
        }


        $user->delete();

        // Redirect kembali dengan pesan sukses
        return redirect()->route('users.index')->with('success', 'Pengguna berhasil dihapus.');
    }
}
