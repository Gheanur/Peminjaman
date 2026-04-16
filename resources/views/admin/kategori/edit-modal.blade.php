<div class="modal fade" id="editKategoriModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">

      <form method="POST" id="editKategoriForm">
        @csrf
        @method('PUT')

        <!-- HEADER -->
        <div class="modal-header">
          <h5 class="modal-title">Edit Kategori</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <!-- BODY -->
        <div class="modal-body">

          <div class="form-group mb-2">
            <input type="text" name="nama_kategori" id="editKategori" class="form-control" required>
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
