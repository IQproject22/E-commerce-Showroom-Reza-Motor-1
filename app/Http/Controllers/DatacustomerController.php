<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\customer;
use App\Models\brandmobil;
use App\Models\modelmobil;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DatacustomerController extends Controller
{

    public function index()
    {
        $customers = customer::with('brandmobil', 'modelmobil', 'marketing')->latest()->paginate(15);
        $brandmobil = brandmobil::orderBy('nama')->get();

        // Ambil semua user yang role_id nya adalah 2 (Marketing)
        $marketingUsers = User::where('role_id', 2)->orderBy('username')->get();

        return view('customer.index', [
            'customers' => $customers,
            'brandmobil' => $brandmobil,
            'marketingUsers' => $marketingUsers, // <-- KIRIM DATA BARU INI
        ]);
    }


     public function create()
    {
        $brandmobil = brandmobil::all();
        $modelmobil = modelmobil::all();
        $customers = customer::all();


        return view('customer.index', ['brandmobil' => $brandmobil, 'modelmobil' => $modelmobil, 'customers' => $customers]);
    }

    public function getModelMobilByBrand($brandmobilId)
{
    $usedModelMobilIds = Customer::pluck('modelmobil_id')->toArray();

    $models = Modelmobil::where('brandmobil_id', $brandmobilId)
                ->whereNotIn('id', $usedModelMobilIds)
                ->get();

    return response()->json($models);
}

    /**
     * Store a newly created resource in storage.
     */
    // public function store(Request $request)
    // {
    //     $request->validate([
    //         'nama' => 'required',
    //         'brandmobil_id' => 'required',
    //         'modelmobil_id' => 'required',
    //         'transmisi' => 'required',
    //         'tahun' => 'required',
    //         'warna' => 'required',
    //         'platnomor' => 'required',
    //         'status' => 'required',
    //         'nohp' => 'nullable',
    //         'foto.*' => 'nullable|file|mimes:jpeg,png,jpg,gif',
    //     ]);

    //     $customer = new customer;
    //     $customer->nama = $request->nama;
    //     $customer->brandmobil_id = $request->brandmobil_id;
    //     $customer->modelmobil_id = $request->modelmobil_id;
    //     $customer->transmisi = $request->transmisi;
    //     $customer->tahun = $request->tahun;
    //     $customer->warna = $request->warna;
    //     $customer->platnomor = $request->platnomor;
    //     $customer->status = $request->status;
    //     $customer->nohp = $request->nohp;

    //     $fotos = [];
    //     if ($request->hasFile('foto')) {
    //         foreach ($request->file('foto') as $file) {
    //             $fotoName = time() . '_' . $file->getClientOriginalName();
    //             $file->storeAs('public/foto', $fotoName); // Changed directory from dokumen to foto
    //             $fotos[] = 'foto/' . $fotoName;
    //         }
    //         $customer->foto = json_encode($fotos);
    //     }

    //     $customer->save();

    //     return to_route('customer.index')->with('success','Data Customer Berhasil Ditambah.');
    // }




public function store(Request $request)
{

    $request->validate([
        'nama' => 'required|string|max:255',
        'marketing_id' => 'required|exists:users,id',

        // DIUBAH: dari 'exists:modelmobils,id' menjadi 'exists:modelmobil,id'
        'modelmobil_id' => 'required|exists:modelmobil,id',

        'status' => 'required',
        'nohp' => 'nullable|string',
        'foto.*' => 'nullable|image|mimes:jpeg,png,jpg,gif',
    ]);

    $mobilTerjual = modelmobil::findOrFail($request->modelmobil_id);

    $customer = new customer;
    $customer->nama = $request->nama;
    $customer->status = $request->status;
    $customer->nohp = $request->nohp;
    $customer->marketing_id = $request->marketing_id;
    $customer->modelmobil_id = $mobilTerjual->id;
    $customer->brandmobil_id = $mobilTerjual->brandmobil_id;
    $customer->transmisi = $mobilTerjual->transmisi;
    $customer->tahun = $mobilTerjual->tahun;
    $customer->warna = $mobilTerjual->warna;
    $customer->platnomor = $mobilTerjual->platnomor;

    $fotos = [];
    if ($request->hasFile('foto')) {
        foreach ($request->file('foto') as $file) {
            $fotoName = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('public/foto', $fotoName);
            $fotos[] = 'foto/' . $fotoName;
        }
        $customer->foto = json_encode($fotos);
    }

    $customer->save();

    return to_route('customer.index')->with('success', 'Data Customer dan Penjualan Berhasil Ditambah.');
}


    public function show(string $id)
    {
        $customer = customer::find($id);
        return view('customer.show', compact('customer'));
    }


    public function edit(string $id)
    {
        return view('customer.edit')->with([
            'customer' => customer::find($id),
            'brandmobil' => brandmobil::all(),
            //'modelmobil' => modelmobil::all(),
        ]);
    }


    public function update(Request $request, string $id)
    {
        $request->validate([
            'nama' => 'required',
            'brandmobil_id' => 'required',
            'modelmobil_id' => 'required',
            'transmisi' => 'required',
            'tahun' => 'required',
            'warna' => 'required',
            'platnomor' => 'required',
            'status' => 'required',
            'nohp' => 'nullable',
            'foto.*' => 'nullable|file|mimes:jpeg,png,jpg,gif',
            'hapus_foto' => 'nullable|array',
        ]);

        $customer = customer::find($id);
        $customer->nama = $request->nama;
        $customer->brandmobil_id = $request->brandmobil_id;
        $customer->modelmobil_id = $request->modelmobil_id;
        $customer->transmisi = $request->transmisi;
        $customer->tahun = $request->tahun;
        $customer->warna = $request->warna;
        $customer->platnomor = $request->platnomor;
        $customer->status = $request->status;
        $customer->nohp = $request->nohp;


        $existingFotos = [];
        if ($customer->foto) {
            $existingFotos = json_decode($customer->foto, true) ?: [];
        }

        // Remove selected fotos
        if ($request->has('hapus_foto')) { // Changed from hapus_dokumen to hapus_foto
            foreach ($request->hapus_foto as $index) { // Changed from hapus_dokumen to hapus_foto
                if (isset($existingFotos[$index])) {
                    Storage::delete('public/' . $existingFotos[$index]);
                    unset($existingFotos[$index]);
                }
            }
            $existingFotos = array_values($existingFotos); // Reindex array
        }

        // Add new fotos
        if ($request->hasFile('foto')) {
            foreach ($request->file('foto') as $file) {
                $fotoName = time() . '_' . $file->getClientOriginalName();
                $file->storeAs('public/foto', $fotoName); // Changed directory from dokumen to foto
                $existingFotos[] = 'foto/' . $fotoName;
            }
        }

        $customer->foto = json_encode($existingFotos);
        $customer->save();

        return to_route('customer.index')->with('success','Data Customer Berhasil Diedit.');
    }

    public function destroy(string $id)
    {
        $customer = customer::find($id);

        /*
         * Saat data hanya di-soft delete, kita ingin menyimpan fotonya
         * jika suatu saat data tersebut perlu dikembalikan (restored).
        */
        // if ($customer->foto) {
        //     $fotos = json_decode($customer->foto, true) ?: [];
        //     foreach ($fotos as $foto) {
        //         Storage::delete('public/' . $foto);
        //     }
        // }

        $customer->delete(); // Ini sekarang akan melakukan SOFT DELETE

        return back()->with('success','Data Customer Berhasil Diarsipkan.'); // Ubah pesannya
    }



// public function getModels($brandId)
// {
//     $models = Modelmobil::where('brandmobil_id', $brandId)->get();
//     return response()->json($models);
// }

// public function getModelDetails($modelId)
// {
//     $model = Modelmobil::find($modelId);
//     return response()->json($model);
// }


// public function getModels($brandId)
//     {
//         // Ambil semua modelmobil_id yang sudah digunakan oleh customer
//         $usedModelIds = Customer::pluck('modelmobil_id')->toArray();

//         // Ambil semua model untuk brand ini, kecuali yang sudah digunakan oleh customer
//         $models = Modelmobil::where('brandmobil_id', $brandId)
//                     ->whereNotIn('id', $usedModelIds)
//                     ->get();

//         return response()->json($models);
//     }

public function getAvailableModelsByBrand($brandId)
{
    // 1. Ambil semua ID mobil yang sudah tercatat di tabel customer (dianggap terjual)
    $soldModelIds = Customer::pluck('modelmobil_id')->filter()->toArray();

    // 2. Ambil semua model mobil berdasarkan brandId yang dipilih,
    $availableModels = Modelmobil::where('brandmobil_id', $brandId)
                                 ->whereNotIn('id', $soldModelIds)
                                 ->get(['id', 'nama']);

    // 3. Kembalikan hasilnya dalam format JSON
    return response()->json($availableModels);
}

public function getModels($brandId)
    {
        // Ambil semua model yang berelasi dengan brandId yang dipilih
        $models = Modelmobil::where('brandmobil_id', $brandId)->get();
        return response()->json($models);
    }

    public function getModelDetails($modelId)
    {
        $model = Modelmobil::find($modelId);
        return response()->json($model);
    }



}
