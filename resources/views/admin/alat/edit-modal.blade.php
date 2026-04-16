<div class="modal fade" id="editAlatModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">

      <form method="POST" id="editAlatForm">
        @csrf
        @method('PUT')

        <!-- HEADER -->
        <div class="modal-header">
          <h5 class="modal-title">Edit Alat</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <!-- BODY -->
        <div class="modal-body">

          <div class="mb-2">
            <input type="text" id="editNamaAlat" name="nama_alat" class="form-control" placeholder="Nama alat">
          </div>

          <div class="mb-2">
            <select id="editKategoriAlat" name="kategori_id" class="form-control">
              @foreach ($kategoris as $kategori)
                <option value="{{ $kategori->id }}">
                  {{ $kategori->nama_kategori }}
                </option>
              @endforeach
            </select>
          </div>

          <div class="mb-2">
            <input type="number" id="editStok" name="stok" class="form-control" placeholder="Stok">
          </div>

        </div>

        <!-- FOOTER -->
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">
            Update
          </button>
        </div>

      </form>

    </div>
  </div>
</div>
