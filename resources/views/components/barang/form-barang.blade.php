<div>
    <!-- Button trigger modal -->
    <button type="button" class="btn btn-round {{ $id ? 'btn-primary btn-icon' : 'btn-dark' }}" data-bs-toggle="modal" data-bs-target="#formKategori{{ $id ?? '' }}">
    @if ($id)
        <i class="fas fa-edit"></i>
    @else
        <span>Barang Baru</span>
    @endif
    </button>

    <!-- Modal -->
    <div class="modal fade" id="formKategori{{ $id ?? '' }}" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ $action }}" method="POST">
                @csrf
                @if ($id)
                    @method('PUT')
                @endif
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="staticBackdropLabel">Form Barang</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="kategori_barang_id" class="form-label">Kategori Barang</label>
                        <select name="kategori_barang_id" id="kategori_barang_id" class="form-control">
                            <option value="">Pilih kategori</option>
                            @foreach ($kategori as $item)
                            <option value="{{ $item->id }}"
                                    {{ old('kategori_barang_id', $kategori_barang_id ?? '') == $item->id ? 'selected' : ''}}
                                >{{ $item->nama_kategori }}</option>
                            @endforeach
                        </select>
                        @error('kategori_barang_id')
                            <small class="text-danger">{{ $message }}   </small>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="nama_barang" class="form-label">Nama Barang</label>
                        <input type="text" name="nama_barang" id="nama_barang" class="form-control" value="{{ old('nama_barang', $nama_barang ?? '') }}">
                        @error('nama_barang')
                            <small class="text-danger">{{ $message }}   </small>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="deskripsi_barang" class="form-label">Deskripsi Barang</label>
                        <textarea name="deskripsi_barang" id="deskripsi_barang" cols="30" rows="5" class="form-control">
                            {{ old('deskripsi_barang', $deskripsi_barang ?? '') }}
                        </textarea>
                        @error('deskripsi_barang')
                            <small class="text-danger">{{ $message }}   </small>
                        @enderror
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-white" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
    </div>
</div>