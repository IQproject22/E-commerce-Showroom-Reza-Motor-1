<?php

namespace App\Http\Controllers;

use App\Models\brandmobil;
use Illuminate\Http\Request;

class BrandmobilController extends Controller
{
    public function index()
    {
        return view('brandmobil.index')->with([
            'brandmobil' => brandmobil::all(),
        ]);
    }

     public function create()
    {
        return view('brandmobil.create');
    }


    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|unique:brandmobils,nama'
        ]);


        $brandmobil = new brandmobil;
        $brandmobil->nama = $request->nama;
        $brandmobil->save();

        return to_route('brandmobil.index')->with('success','Data Berhasil Ditambah.');
    }


    public function show(string $id)
    {

    }


    public function edit(string $id)
    {
        return view('brandmobil.edit')->with([
            'brandmobil' => brandmobil::find($id),
        ]);
    }


    public function update(Request $request, string $id)
    {
          $request->validate([
            'nama'
        ]);

        $brandmobil = brandmobil::find($id);

        $brandmobil->nama = $request->nama;
        $brandmobil->save();

        return to_route('brandmobil.index')->with('success','Data Berhasil Diedit.');;
    }


    public function destroy(string $id)
    {
        $brandmobil = brandmobil::find($id);
        $brandmobil->delete();

        return back()->with('success','Data Berhasil Dihapus.');
    }
}
