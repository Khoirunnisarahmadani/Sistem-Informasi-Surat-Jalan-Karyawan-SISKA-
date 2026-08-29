<div class="row justify-content-center">
    <div class="col-lg-6 col-md-8 col-sm-10">
        <div class="dashboard-card" style="border: 2px solid var(--border-color); margin-top: 20px;">
            <div class="card-header-premium bg-light text-dark">
                <h4><i class="fas fa-key text-primary"></i> Ganti Password Mandiri</h4>
            </div>
            
            <div class="card-body-premium" style="background-color: #FFFFFF; padding: 30px;">
                <?php if ($this->session->flashdata('success')): ?>
                    <script>
                        Swal.fire({
                            icon: 'success',
                            title: 'BERHASIL!',
                            text: '<?= $this->session->flashdata("success") ?>',
                            confirmButtonColor: '#000080'
                        });
                    </script>
                <?php endif; ?>

                <?php if ($this->session->flashdata('error')): ?>
                    <script>
                        Swal.fire({
                            icon: 'error',
                            title: 'GAGAL',
                            text: '<?= $this->session->flashdata("error") ?>',
                            confirmButtonColor: '#3A2525'
                        });
                    </script>
                <?php endif; ?>

                <?php if (validation_errors()): ?>
                    <div class="alert alert-danger" style="font-size: 13.5px;">
                        <?= validation_errors() ?>
                    </div>
                <?php endif; ?>

                <form action="<?= base_url('auth/change_password') ?>" method="POST">
                    <div class="form-group mb-4">
                        <label class="form-label font-weight-bold" for="old_password">Password Lama</label>
                        <input type="password" name="old_password" id="old_password" class="form-control" placeholder="Masukkan password lama Anda..." required style="height: 45px; border-radius: 8px;">
                    </div>

                    <div class="form-group mb-4">
                        <label class="form-label font-weight-bold" for="new_password">Password Baru</label>
                        <input type="password" name="new_password" id="new_password" class="form-control" placeholder="Minimal 5 karakter..." required style="height: 45px; border-radius: 8px;">
                        <small class="text-muted">Buat password yang kuat dan mudah Anda ingat.</small>
                    </div>

                    <div class="form-group mb-4">
                        <label class="form-label font-weight-bold" for="confirm_password">Konfirmasi Password Baru</label>
                        <input type="password" name="confirm_password" id="confirm_password" class="form-control" placeholder="Ulangi password baru..." required style="height: 45px; border-radius: 8px;">
                    </div>

                    <hr class="my-4">

                    <button type="submit" class="btn-premium w-100 py-3 font-weight-bold" style="font-size: 15px; border-radius: 8px;">
                        <i class="fas fa-save mr-2"></i> UPDATE PASSWORD
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
