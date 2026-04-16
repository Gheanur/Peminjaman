
<!-- Modal -->
<div class="modal fade" id="createUserModal" tabindex="-1" aria-labelledby="createUserModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="createUserModalLabel">Tambah User</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
                  <form class="modal-body" action="{{ route('admin.users.store') }}" method="post">
                @csrf
                <div class="form-group">
                    <i class="bi bi-person"></i>
                    <input class="input-form" type="text" name="name" placeholder="Nama" required>
                </div>
                <div class="form-group">
                    <i class="bi bi-envelope"></i>
                    <input class="input-form" type="email" name="email" placeholder="Email" required>
                </div>
                <div class="form-group">
                    <i class="bi bi-lock"></i>
                    <input class="input-form" type="password" name="password" placeholder="Password" required>
                </div>
                <div class="form-group">
                    <i class="bi bi-people"></i>
                    <select name="role" required>
                        <option value="">Pilih Role</option>
                        <option value="petugas">Petugas</option>
                        <option value="peminjam">Peminjam</option>
                    </select>
                </div>

            </div>
            <div class="modal-footer">
                <button type="submit" class="btn-primary full">
                    <i class="bi bi-save"></i>
                    Simpan
                </button>

            </div>
        </form>
    </div>
  </div>
</div>
