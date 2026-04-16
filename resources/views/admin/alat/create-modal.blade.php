<!-- Modal -->
<div class="modal fade" id="createAlatModal" tabindex="-1" aria-labelledby="createAlatModalLabel"
    aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="createAlatModalLabel">Tambah Alat</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="{{ route('admin.alat.store') }}" method="POST">
                    @csrf

                    <input type="text" name="nama_alat" placeholder="Nama alat" class="form-control">

                    <select name="kategori_id" class="form-control">
                        @foreach ($kategoris as $kategori)
                            <option value="{{ $kategori->id }}">
                                {{ $kategori->nama_kategori }}
                            </option>
                        @endforeach
                    </select>

                    <input type="number" name="stok" class="form-control" placeholder="Stok">

                    <button class="btn btn-primary mt-2">Simpan</button>
                </form>
            </div>
        </div>
    </div>
