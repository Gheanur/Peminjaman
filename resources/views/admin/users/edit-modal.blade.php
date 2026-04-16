<div class="modal fade" id="editUserModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">

      <form method="POST" id="editUserForm">
        @csrf
        @method('PUT')

        <!-- HEADER -->
        <div class="modal-header">
          <h5 class="modal-title">Edit User</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <!-- BODY -->
        <div class="modal-body">

          <div class="form-group mb-2">
            <input type="text" name="name" id="editName" class="form-control" required>
          </div>

          <div class="form-group mb-2">
            <input type="email" name="email" id="editEmail" class="form-control" required>
          </div>

          <div class="form-group mb-2">
            <input type="password" name="password" class="form-control" placeholder="Password (opsional)">
          </div>

          <div class="form-group mb-2">
            <select name="role" id="editRole" class="form-control" required>
              <option value="admin">Admin</option>
              <option value="petugas">Petugas</option>
              <option value="owner">Owner</option>
            </select>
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
