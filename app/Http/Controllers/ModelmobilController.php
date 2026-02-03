<?php

namespace App\Http\Controllers;

use App\Models\customer;
use App\Models\brandmobil;
use App\Models\modelmobil;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ModelmobilController extends Controller
{
    public function index(Request $request)
    {
        $brandmobil = brandmobil::all();

        $query = modelmobil::query();

        // Cek apakah ada input pencarian
        if ($request->has('search') && $request->search != '') {
            $query->where('nama', 'like', '%' . $request->search . '%');
        }

        $modelmobil = $query->get();


        // Ambil data customer yang relevan.

        // gunakan withTrashed() agar mobil tetap berstatus "Terjual" meskipun data customernya di-soft-delete.
        $soldCarsData = customer::withTrashed()->pluck('id', 'modelmobil_id');

        return view('modelmobil.index', [
            'brandmobil' => $brandmobil,
            'modelmobil' => $modelmobil,
            'soldCarsData' => $soldCarsData, // <-- Kirim data baru ini ke view
        ]);
    }



    public function create()
    {
        $brandmobil = brandmobil::all();
        $modelmobil = modelmobil::all();
        return view('modelmobil.index', ['brandmobil' => $brandmobil, 'modelmobil' => $modelmobil]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'brandmobil_id' => 'required',
            'nama' => 'required',
            'transmisi' => 'required',
            'kilometer' => 'required',
            'tahun' => 'required',
            'warna' => 'required',
            'platnomor' => 'required',
            'hargamodal' => 'required',
            'hargajual' => 'required',
            'bahanbakar' => 'required',
            'deskripsi' => 'nullable',
            'posisi' => 'nullable',
            'foto.*' => 'nullable|image|mimes:jpeg,png,jpg,gif',
        ]);

        $modelmobil = new modelmobil;
        $modelmobil->brandmobil_id = $request->brandmobil_id;
        $modelmobil->nama = $request->nama;
        $modelmobil->transmisi = $request->transmisi;
        $modelmobil->kilometer = $request->kilometer;
        $modelmobil->tahun = $request->tahun;
        $modelmobil->warna = $request->warna;
        $modelmobil->platnomor = $request->platnomor;
        $modelmobil->hargamodal = $request->hargamodal;
        $modelmobil->hargajual = $request->hargajual;
        $modelmobil->bahanbakar = $request->bahanbakar;
        $modelmobil->deskripsi = $request->deskripsi;
        // $modelmobil->posisi = $request->posisi;

        $fotos = [];
        if ($request->hasFile('foto')) {
            foreach ($request->file('foto') as $file) {
                $fotoName = time() . '_' . $file->getClientOriginalName();
                $file->storeAs('public/modelmobil', $fotoName);
                $fotos[] = 'modelmobil/' . $fotoName;
            }
            $modelmobil->foto = json_encode($fotos);
        }

        $modelmobil->save();

        return to_route('modelmobil.index')->with('success','Data Berhasil Ditambah.');
    }


    public function show(string $id)
    {

    }


    public function edit(string $id)
    {
        return view('modelmobil.edit')->with([
            'modelmobil' => modelmobil::find($id),
            'brandmobil' => brandmobil::all(),
        ]);
    }


    public function update(Request $request, string $id)
    {
        $request->validate([
           'brandmobil_id' => 'required',
            'nama' => 'required',
            'transmisi' => 'required',
            'kilometer' => 'required',
            'tahun' => 'required',
            'tahun' => 'required',
            'warna' => 'required',
            'platnomor' => 'required',
            'hargamodal' => 'required',
            'hargajual' => 'required',
            'bahanbakar' => 'required',
            'deskripsi' => 'nullable',
            'posisi' => 'nullable',
            'foto.*' => 'nullable|image|mimes:jpeg,png,jpg,gif',
            'hapus_foto' => 'nullable|array',
        ]);

        $modelmobil = modelmobil::find($id);
        $modelmobil->brandmobil_id = $request->brandmobil_id;
        $modelmobil->nama = $request->nama;
        $modelmobil->transmisi = $request->transmisi;
        $modelmobil->kilometer = $request->kilometer;
        $modelmobil->tahun = $request->tahun;
        $modelmobil->warna = $request->warna;
        $modelmobil->platnomor = $request->platnomor;
$modelmobil->hargamodal = $request->hargamodal;
        $modelmobil->hargajual = $request->hargajual;
        $modelmobil->bahanbakar = $request->bahanbakar;
        $modelmobil->deskripsi = $request->deskripsi;
        // $modelmobil->posisi = $request->posisi;


        $existingFotos = [];
        if ($modelmobil->foto) {
            $existingFotos = json_decode($modelmobil->foto, true) ?: [];
        }

        if ($request->has('hapus_foto')) {
            foreach ($request->hapus_foto as $index) {
                if (isset($existingFotos[$index])) {
                    Storage::delete('public/' . $existingFotos[$index]);
                    unset($existingFotos[$index]);
                }
            }
            $existingFotos = array_values($existingFotos);
        }

        if ($request->hasFile('foto')) {
            foreach ($request->file('foto') as $file) {
                $fotoName = time() . '_' . $file->getClientOriginalName();
                $file->storeAs('public/modelmobil', $fotoName);
                $existingFotos[] = 'modelmobil/' . $fotoName;
            }
        }

        $modelmobil->foto = json_encode($existingFotos);
        $modelmobil->save();

        return to_route('modelmobil.index')->with('success','Data Berhasil Diedit.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $modelmobil = modelmobil::find($id);

        if ($modelmobil->foto) {
            $fotos = json_decode($modelmobil->foto, true) ?: [];
            foreach ($fotos as $foto) {
                Storage::delete('public/' . $foto);
            }
        }

        $modelmobil->delete();

        return back()->with('success','Data Berhasil Dihapus.');
    }
}
