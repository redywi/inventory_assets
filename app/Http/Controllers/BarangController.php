<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    public $pageTitle = 'Data Barang';

    public function index(){
        $query  = Barang::query();
        $perPage = request()->query('perPage') ?? 10;
        $search = request()->query('search');
        $pageTitle = $this->pageTitle;

        $query->with('kategori:id,nama_kategori');

        if($search){
            $query->where('nama_barang', 'like', '%'.$search.'%');
        }

        $barang = $query->orderBy('created_at', 'DESC')->paginate($perPage)->appends(request()->query());
        confirmDelete("Hapus Data Barang", "Hapus data barang akan menghapus varian, apakah anda yakin?");

        return view('barang.index', compact('pageTitle', 'barang'));

    }
};
