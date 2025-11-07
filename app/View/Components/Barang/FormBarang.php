<?php

namespace App\View\Components\Barang;

use App\Models\KategoriBarang;
use App\Models\Barang;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class FormBarang extends Component
{
    /**
     * Create a new component instance.
     */
    public $id, $nama_barang, $deskripsi_barang, $kategori_barang_id, $kategori, $action;

    public function __construct($id = null)
    {
        $this->kategori = KategoriBarang::all();
        if($id){
            $barang = Barang::findOrFail($id);
            $this->id = $barang->id;
            $this->nama_barang = $barang->nama_barang;
            $this->deskripsi_barang = $barang->deskripsi_barang;
            $this->kategori_barang_id = $barang->kategori_barang_id;
            $this->action = route('master-data.barang.update', $barang->id);
        } else{
            $this->action = route('master-data.barang.store');
        }
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.barang.form-barang');
    }
}
