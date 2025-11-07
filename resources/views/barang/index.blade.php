@extends('layouts.kai')
@section('page_title', $pageTitle)
@section('content')
    <div class="card">
        <div class="card-body py-5">
            <div class="row align-items-center">
                {{-- filter --}}
                <div class="row col-10"></div>
                {{-- end filter --}}
                {{-- form --}}
                <div class="row col-2 d-flex justify-content-end">
                    <x-barang.form-barang />
                </div>
                {{-- end form --}}
            </div>
            <table class="table mt-5">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 50px">No</th>
                        <th>Barang</th>
                        <th>Kategori</th>
                        <th class="text-center" style="width: 100px">Opsi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($barang as $index => $item)
                        <tr>
                            <td class="text-center">{{ $index + 1 }}</td>
                            <td>{{ $item->nama_barang }}</td>
                            <td>{{ $item->kategori->nama_kategori ?? 'Tidak ada kategori' }}</td>
                            <td class="text-center">
                                <div class="d-flex align-items-center gap-1">
                                    <x-confirm-delete id="{{ $item->id }}" route="master-data.barang.destroy" />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center">Data Barang Kosong</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            {{ $barang->links() }}
        </div>
    </div>
@endsection