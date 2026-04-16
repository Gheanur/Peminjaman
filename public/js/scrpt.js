
// ================= USER =================
document.querySelectorAll('.btn-edit-user').forEach(button => {
    button.addEventListener('click', function () {
        let id = this.dataset.id;

        document.getElementById('editName').value = this.dataset.name;
        document.getElementById('editEmail').value = this.dataset.email;
        document.getElementById('editRole').value = this.dataset.role;

        document.getElementById('editUserForm').action = `/admin/users/${id}`;

        let modal = new bootstrap.Modal(document.getElementById('editUserModal'));
        modal.show();
    });
});

// ================= KATEGORI =================
document.querySelectorAll('.btn-edit-kategori').forEach(button => {
    button.addEventListener('click', function () {
        let id = this.dataset.id;
        let nama = this.dataset.nama;

        document.getElementById('editKategori').value = nama;

        document.getElementById('editKategoriForm').action = `/admin/kategori/${id}`;

        let modal = new bootstrap.Modal(document.getElementById('editKategoriModal'));
        modal.show();
    });
});
// ================= ALAT =================
document.querySelectorAll('.btn-edit-alat').forEach(button => {
    button.addEventListener('click', function () {

        let id = this.dataset.id;

        document.getElementById('editNamaAlat').value = this.dataset.nama;
        document.getElementById('editKategoriAlat').value = this.dataset.kategori;
        document.getElementById('editStok').value = this.dataset.stok;

        document.getElementById('editAlatForm').action = `/admin/alat/${id}`;

        let modal = new bootstrap.Modal(document.getElementById('editAlatModal'));
        modal.show();
    });
});
