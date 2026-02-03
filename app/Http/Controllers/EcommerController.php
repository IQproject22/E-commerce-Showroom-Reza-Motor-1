<?php

namespace App\Http\Controllers;

use App\Models\brandmobil;
use App\Models\modelmobil;
use App\Models\customer;
use Illuminate\Http\Request;

class EcommerController extends Controller
{

    public function index()
    {
        // Variabel ini tetap dibutuhkan untuk dikirim ke view
        $idMobilTerjual = customer::pluck('modelmobil_id')->filter()->toArray();

        $modelmobil = modelmobil::latest()
                                ->take(6)
                                ->get();

        $brandmobil = brandmobil::orderBy('nama')->get();
        $modelList = modelmobil::select('nama')->distinct()->get();

        // View 'home.blade.php' akan menggunakan $idMobilTerjual untuk memberi label.
        return view('ecommer.home', [
            'modelmobil' => $modelmobil,
            'brandmobil' => $brandmobil,
            'modelList' => $modelList,
            'idMobilTerjual' => $idMobilTerjual,
        ]);
    }


    public function daftarMobil(Request $request)
    {
        // 1. Ambil ID semua mobil yang sudah terjual. Data ini akan kita gunakan di view.
        $idMobilTerjual = customer::pluck('modelmobil_id')->filter()->toArray();

        // 2. Mulai query dasar TANPA memfilter mobil terjual.
        $query = modelmobil::query()->with('brandmobil');


        // Filter berdasarkan Merek
        if ($request->filled('merek')) {
            $query->where('brandmobil_id', $request->merek);
        }

        // Filter berdasarkan Model (Pencarian Teks)
        if ($request->filled('model')) {
            $query->where('nama', 'LIKE', '%' . $request->model . '%');
        }

        // Filter berdasarkan Tahun
        if ($request->filled('tahun')) {
            $query->where('tahun', $request->tahun);
        }

        // 4. Ambil hasil query yang sudah difilter dengan paginasi
        $modelmobil = $query->latest()->paginate(9);


        $brandmobil = brandmobil::orderBy('nama')->get();

        // Daftar tahun untuk dropdown bisa diambil dari semua mobil (termasuk yang terjual)
        $tahunList = modelmobil::select('tahun')
                               ->distinct()
                               ->orderBy('tahun', 'desc')
                               ->pluck('tahun');

        $modelList = modelmobil::select('nama')->distinct()->get();

        // 5. Kirim semua data yang dibutuhkan ke view.
        //    View 'list.blade.php' akan menggunakan $idMobilTerjual untuk menampilkan label.
        return view('ecommer.list', [
            'modelmobil'      => $modelmobil,
            'brandmobil'      => $brandmobil,
            'tahunList'       => $tahunList,
            'modelList'       => $modelList,
            'idMobilTerjual'  => $idMobilTerjual,
        ]);
    }


    public function detail($id)
    {
        $idMobilTerjual = customer::pluck('modelmobil_id')->filter()->toArray();
        $modelmobil = modelmobil::findOrFail($id);

        return view('ecommer.detail', [
            'modelmobil' => $modelmobil,
            'idMobilTerjual' => $idMobilTerjual,
        ]);
    }
}
