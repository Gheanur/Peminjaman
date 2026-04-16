<!-- Modal -->
<div class="modal fade" id="createKategoriModal" tabindex="-1" aria-labelledby="createKategoriModalLabel"
    aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="createKategoriModalLabel">Tambah User</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form class="modal-body" action="{{ route('admin.kategori.store') }}" method="post">
                    @csrf
                    <div class="form-group mb-2">
                        <input type="text" name="nama_kategori" class="form-control" placeholder="Kategori" required>
                    </div>

            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary">
                    Create
                </button>
            </div>
            </form>
        </div>
    </div>
</div>
