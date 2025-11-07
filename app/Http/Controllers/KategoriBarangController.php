<?php

namespace App\Http\Controllers;

use App\Http\Requests\storeKategoriBarangRequest;
use App\Http\Requests\updateKategoriBarangRequest;
use App\Models\KategoriBarang;
use Illuminate\Http\Request;

class KategoriBarangController extends Controller
{
    public $pageTitle = 'Kategori Barang';

    public function index()
    {
        $pageTitle = $this->pageTitle;
        $perPage = request()->query('perPage', 10);
        $search = request()->query('search');
        $query = KategoriBarang::query();

        if ($search) {
            $query->where('nama_kategori', 'like', '%'.$search.'%');
        }

        $kategori = $query->paginate($perPage)->appends(request()->query());
        confirmDelete("Hapus Kategori Barang", "Apakah anda yakin menghapus kategori barang ini?");
        return view('kategori-barang.index', compact('pageTitle', 'kategori'));
    }

    public function store(storeKategoriBarangRequest $request){
        KategoriBarang::create([
            'nama_kategori' => $request->nama_kategori,
        ]);
        toast()->success('Kategori barang berhasil ditambahkan.');
        return redirect()->route('master-data.kategori-barang.index');
    }

    public function update(updateKategoriBarangRequest $request, KategoriBarang $kategoriBarang)
    {
        $kategoriBarang->nama_kategori = $request->nama_kategori;
        $kategoriBarang->save();
        toast()->success('Kategori barang berhasil diubah.');
        return redirect()->route('master-data.kategori-barang.index');
    }

    public function destroy(KategoriBarang $kategoriBarang)
    {
        $kategoriBarang->delete();
        toast()->success('Kategori barang berhasil dihapus.');
        return redirect()->route('master-data.kategori-barang.index');
    }
}
