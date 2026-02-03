<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\User;
use App\Models\Customer;
use App\Models\Brandmobil;
use App\Models\modelmobil;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function penjualan(Request $request)
{
    //semua relasi yang dibutuhkan, termasuk 'marketing'
    $query = Customer::with(['modelmobil', 'brandmobil', 'marketing']);

    // Filter berdasarkan rentang tanggal (tidak berubah)
    if ($request->filled('tanggal_mulai') && $request->filled('tanggal_akhir')) {
        $tanggalMulai = Carbon::parse($request->tanggal_mulai)->startOfDay();
        $tanggalAkhir = Carbon::parse($request->tanggal_akhir)->endOfDay();
        $query->whereBetween('created_at', [$tanggalMulai, $tanggalAkhir]);
    }

    // Filter berdasarkan brand mobil
    if ($request->filled('brandmobil_id')) {
        $query->where('brandmobil_id', $request->brandmobil_id);
    }

   // Filter berdasarkan marketing
    if ($request->filled('marketing_id')) {
        $query->where('marketing_id', $request->marketing_id);
    }

    $laporanPenjualan = $query->latest()->get();

    // Perhitungan total tidak berubah
    $totalPendapatan = $laporanPenjualan->sum(fn($p) => $p->modelmobil->hargajual ?? 0);
    $totalKeuntungan = $laporanPenjualan->sum(fn($p) => ($p->modelmobil->hargajual ?? 0) - ($p->modelmobil->hargamodal ?? 0));
    $totalUnitTerjual = $laporanPenjualan->count();

    // Ambil data untuk dropdown filter
    $brands = Brandmobil::orderBy('nama')->get();
    $marketingUsers = User::where('role_id', 2)->orderBy('username')->get();

    // Kirim semua data yang dibutuhkan ke view
    return view('laporan.penjualan', [
        'laporan' => $laporanPenjualan,
        'totalUnit' => $totalUnitTerjual,
        'totalPendapatan' => $totalPendapatan,
        'totalKeuntungan' => $totalKeuntungan,
        'brands' => $brands,
        'marketingUsers' => $marketingUsers, // <-- Kirim daftar marketing
        'request' => $request
    ]);
}

    public function dashboard()
    {
    //     // Bagian query ini sudah benar
    //     $penjualanBulanIni = Customer::with('modelmobil')
    //                             ->whereBetween('created_at', [
    //                                 Carbon::now()->startOfMonth(),
    //                                 Carbon::now()->endOfMonth()
    //                             ])
    //                             ->get();

    //     // =========================================================
    //     //           PERBAIKAN ADA DI BLOK DI BAWAH INI
    //     // =========================================================

    //     $omzetBulanIni = $penjualanBulanIni->sum(function($penjualan) {
    //         // DIUBAH: dari harga_jual menjadi hargajual
    //         return $penjualan->modelmobil->hargajual ?? 0;
    //     });

    //     $profitBulanIni = $penjualanBulanIni->sum(function($penjualan) {
    //         // DIUBAH: dari modal -> hargamodal dan harga_jual -> hargajual
    //         $modal = $penjualan->modelmobil->hargamodal ?? 0;
    //         $hargaJual = $penjualan->modelmobil->hargajual ?? 0;
    //         return $hargaJual - $modal;
    //     });

    //     $unitTerjualBulanIni = $penjualanBulanIni->count();

    //     $idMobilTerjual = Customer::pluck('modelmobil_id')->filter()->toArray();
    //     $stokTersedia = Modelmobil::whereNotIn('id', $idMobilTerjual)->count();

    //     return view('dashboard', [
    //         'omzetBulanIni' => $omzetBulanIni,
    //         'profitBulanIni' => $profitBulanIni,
    //         'unitTerjualBulanIni' => $unitTerjualBulanIni,
    //         'stokTersedia' => $stokTersedia,
    //     ]);
    // }
    $penjualanBulanIni = Customer::with('modelmobil')
                            ->whereBetween('created_at', [
                                Carbon::now()->startOfMonth(),
                                Carbon::now()->endOfMonth()
                            ])
                            ->get();

    $omzetBulanIni = $penjualanBulanIni->sum(function($penjualan) {
        return $penjualan->modelmobil->hargajual ?? 0;
    });

    $profitBulanIni = $penjualanBulanIni->sum(function($penjualan) {
        $modal = $penjualan->modelmobil->hargamodal ?? 0;
        $hargaJual = $penjualan->modelmobil->hargajual ?? 0;
        return $hargaJual - $modal;
    });

    $unitTerjualBulanIni = $penjualanBulanIni->count();
    $idMobilTerjual = Customer::pluck('modelmobil_id')->filter()->toArray();
    $stokTersedia = Modelmobil::whereNotIn('id', $idMobilTerjual)->count();



    // 1. Ambil data penjualan, kelompokkan berdasarkan marketing_id
    $performaSales = Customer::selectRaw('marketing_id, count(*) as total_jual')
                        ->whereNotNull('marketing_id') // Pastikan ada marketingnya
                        ->groupBy('marketing_id')
                        ->with('marketing')
                        ->get();

    // 2. array untuk Grafik (ApexCharts butuh array biasa)
    $grafikNamaSales = [];
    $grafikTotalJual = [];

    foreach($performaSales as $data) {
        // Ambil nama marketing, jika null (misal user dihapus) maka akan tampil 'Unknown'
        $nama = $data->marketing->username ?? 'Unknown';
        $grafikNamaSales[] = $nama;
        $grafikTotalJual[] = $data->total_jual;
    }

    return view('dashboard', [
        'omzetBulanIni' => $omzetBulanIni,
        'profitBulanIni' => $profitBulanIni,
        'unitTerjualBulanIni' => $unitTerjualBulanIni,
        'stokTersedia' => $stokTersedia,
        // Kirim data grafik ke view
        'grafikNamaSales' => $grafikNamaSales,
        'grafikTotalJual' => $grafikTotalJual,
    ]);
}



}
