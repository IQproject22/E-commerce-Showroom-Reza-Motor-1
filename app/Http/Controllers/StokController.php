<?php

namespace App\Http\Controllers;
use App\Models\brandmobil;
use App\Models\customer;
use App\Models\modelmobil;
use Illuminate\Http\Request;

class StokController extends Controller
{

    public function index(Request $request)
    {
        // 1. Ambil ID mobil yang sudah terjual. Data ini akan kita gunakan untuk memberi label.
        $idMobilTerjual = customer::pluck('modelmobil_id')->filter()->toArray();

        // 2. Buat query ke model 'modelmobil' TANPA memfilter mobil yang terjual.
        $query = modelmobil::query()->with('brandmobil');

        if ($request->filled('search')) {
            $query->where('nama', 'like', '%' . $request->search . '%');
        }
        if ($request->filled('brandmobil_id')) {
            $query->where('brandmobil_id', $request->brandmobil_id);
        }
        if ($request->filled('tahun')) {
            $query->where('tahun', $request->tahun);
        }
        if ($request->filled('transmisi')) {
            $query->where('transmisi', $request->transmisi);
        }

        // 3. Ambil data dengan paginasi untuk performa yang lebih baik
        $stokMobil = $query->latest()->paginate(12); // Menampilkan 12 mobil per halaman

        // 4. Siapkan data untuk mengisi dropdown filter
        $semuaBrand = brandmobil::orderBy('nama')->get();
        $dataUntukFilter = modelmobil::select('tahun', 'transmisi')->get();
        $semuaTahun = $dataUntukFilter->pluck('tahun')->unique()->sortDesc()->values();
        $semuaTransmisi = $dataUntukFilter->pluck('transmisi')->whereNotNull()->unique()->values();

        // 5. Kirim semua data yang dibutuhkan ke view, TERMASUK ID MOBIL TERJUAL
        return view('stok.index', [
            'stokMobil' => $stokMobil,
            'idMobilTerjual' => $idMobilTerjual,
            'semuaBrand' => $semuaBrand,
            'semuaTahun' => $semuaTahun,
            'semuaTransmisi' => $semuaTransmisi,
        ]);
    }
}
