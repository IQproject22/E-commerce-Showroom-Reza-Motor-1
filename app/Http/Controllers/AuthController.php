<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;


class AuthController extends Controller
{

    public function login()
    {
        return view('auth.login');
    }

    public function register()
    {
        return view('auth.register');
    }

   public function registerProcess(Request $request)
    {
        $request->validate([
            'username' => 'required|string|max:255|unique:users',
            'password' => 'required|string|min:1',
            'phone' => 'required',
            'address' => 'required'
        ]);

        $user = User::create([
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'phone' => $request->phone,
            'address' => $request->address,
            'role_id' => 3, // Default role_id untuk pengguna biasa (customer)
        ]);

        Auth::login($user);

        // Arahkan ke halaman stok setelah registrasi
        return redirect()->route('home')->with('success', 'Registrasi berhasil! Anda telah masuk.');
    }


   public function authenticating(Request $request)
    {
        $credentials = $request->validate([
            'username' => ['required'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
        $request->session()->regenerate();
        $user = Auth::user();

        if ($user->role_id == 1) { // Admin

            return redirect()->route('dashboard')->with('success', 'Login berhasil sebagai Admin!');
        }

        if ($user->role_id == 2) { // Marketing

            return redirect()->route('stok.index')->with('success', 'Login berhasil sebagai Marketing!');
        }

        if ($user->role_id == 3) { // Customer
            return redirect()->route('home')->with('success', 'Login berhasil!');
        }

        return redirect()->intended('/');
    }

        return back()->withErrors([
            'username' => 'Kombinasi username dan password tidak valid.',
        ])->onlyInput('username');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')->with('success', 'Anda telah berhasil keluar.');
    }
}
