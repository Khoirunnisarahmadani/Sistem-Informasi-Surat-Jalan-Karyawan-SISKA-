<div class="row">
    <div class="col-12 mb-4">
        <ul class="nav nav-tabs nav-tabs-premium" id="userTabs" role="tablist">
            <li class="nav-item">
                <a class="nav-link active font-weight-bold" id="karyawan-tab" data-toggle="tab" href="#karyawan-list" role="tab" aria-controls="karyawan-list" aria-selected="true">
                    <i class="fas fa-user-friends text-primary mr-2"></i> Daftar Karyawan Mess
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link font-weight-bold" id="admin-tab" data-toggle="tab" href="#admin-list" role="tab" aria-controls="admin-list" aria-selected="false">
                    <i class="fas fa-user-shield text-danger mr-2"></i> Daftar Pengelola & Admin
                </a>
            </li>
        </ul>
    </div>
</div>

<div class="tab-content" id="userTabsContent">
    <!-- Tab 1: Karyawan Mess -->
    <div class="tab-pane fade show active" id="karyawan-list" role="tabpanel" aria-labelledby="karyawan-tab">
        <div class="dashboard-card">
            <div class="card-header-premium">
                <h4><i class="fas fa-users text-primary"></i> Manajemen Master Data Karyawan Mess (SISKA)</h4>
                <div style="display: flex; gap: 10px;">
                    <button class="btn-premium secondary" data-toggle="modal" data-target="#uploadCsvModal"><i class="fas fa-file-upload"></i> Upload CSV Karyawan</button>
                    <button class="btn-premium" data-toggle="modal" data-target="#addUserModal"><i class="fas fa-user-plus"></i> Tambah Pengguna Baru</button>
                </div>
            </div>
            
            <div class="card-body-premium">
                <?php if ($this->session->flashdata('success')): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <?= $this->session->flashdata('success') ?>
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                <?php endif; ?>
                <?php if ($this->session->flashdata('error')): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <?= $this->session->flashdata('error') ?>
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                <?php endif; ?>

                <div class="table-responsive">
                    <table class="table table-striped table-hover datatable-premium">
                        <thead>
                            <tr>
                                <th style="width: 50px;">No</th>
                                <th>Register</th>
                                <th>Nama</th>
                                <th>Dept</th>
                                <th>Div</th>
                                <th>Mess</th>
                                <th>Kamar</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; foreach ($users as $u): ?>
                                <?php if ($u->role_id == 3): ?>
                                    <tr style="font-size: 13.5px;">
                                        <td><?= $no++ ?></td>
                                        <td><strong><?= $u->employee_id ?></strong></td>
                                        <td class="font-weight-bold text-primary"><?= htmlspecialchars($u->full_name) ?></td>
                                        <td><?= htmlspecialchars($u->departement_name ? $u->departement_name : '-') ?></td>
                                        <td><?= htmlspecialchars($u->division ? $u->division : '-') ?></td>
                                        <td><?= htmlspecialchars($u->mess ? $u->mess : '-') ?></td>
                                        <td><?= htmlspecialchars($u->room ? $u->room : '-') ?></td>
                                        <td>
                                            <button class="btn btn-sm btn-outline-primary btn-edit-user" 
                                                data-id="<?= $u->id ?>" 
                                                data-fullname="<?= htmlspecialchars($u->full_name) ?>"
                                                data-username="<?= htmlspecialchars($u->user_name) ?>"
                                                data-empid="<?= htmlspecialchars($u->employee_id) ?>"
                                                data-division="<?= htmlspecialchars($u->division) ?>"
                                                data-mess="<?= htmlspecialchars($u->mess) ?>"
                                                data-room="<?= htmlspecialchars($u->room) ?>"
                                                data-dept="<?= $u->departement_id ?>"
                                                data-role="<?= $u->role_id ?>">
                                                <i class="fas fa-edit"></i> Edit
                                            </button>
                                            <a href="<?= base_url('master/user_delete/'.$u->id) ?>" class="btn btn-sm btn-outline-danger btn-delete-alert"><i class="fas fa-trash-alt"></i> Hapus</a>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Tab 2: Pengelola & Admin -->
    <div class="tab-pane fade" id="admin-list" role="tabpanel" aria-labelledby="admin-tab">
        <div class="dashboard-card">
            <div class="card-header-premium">
                <h4><i class="fas fa-user-shield text-danger"></i> Manajemen Master Data Pengelola & Admin (SISKA)</h4>
                <button class="btn-premium" data-toggle="modal" data-target="#addUserModal"><i class="fas fa-user-plus"></i> Tambah Pengguna Baru</button>
            </div>
            
            <div class="card-body-premium">
                <div class="table-responsive">
                    <table class="table table-striped table-hover datatable-premium">
                        <thead>
                            <tr>
                                <th style="width: 50px;">No</th>
                                <th>Nama</th>
                                <th>Dept</th>
                                <th>Role</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; foreach ($users as $u): ?>
                                <?php if ($u->role_id == 1 || $u->role_id == 2): ?>
                                    <tr style="font-size: 13.5px;">
                                        <td><?= $no++ ?></td>
                                        <td class="font-weight-bold text-dark"><?= htmlspecialchars($u->full_name) ?></td>
                                        <td><?= htmlspecialchars($u->departement_name ? $u->departement_name : 'HRD & GA') ?></td>
                                        <td>
                                            <?php if ($u->role_id == 1): ?>
                                                <span class="badge badge-danger">Admin Personalia</span>
                                            <?php else: ?>
                                                <span class="badge badge-warning text-dark">Pengelola Mess</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <button class="btn btn-sm btn-outline-primary btn-edit-user" 
                                                data-id="<?= $u->id ?>" 
                                                data-fullname="<?= htmlspecialchars($u->full_name) ?>"
                                                data-username="<?= htmlspecialchars($u->user_name) ?>"
                                                data-dept="<?= $u->departement_id ?>"
                                                data-role="<?= $u->role_id ?>">
                                                <i class="fas fa-edit"></i> Edit
                                            </button>
                                            <?php if ($u->id != $this->session->userdata('user_id')): ?>
                                                <a href="<?= base_url('master/user_delete/'.$u->id) ?>" class="btn btn-sm btn-outline-danger btn-delete-alert"><i class="fas fa-trash-alt"></i> Hapus</a>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Add User -->
<div class="modal fade" id="addUserModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-md" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title font-weight-bold"><i class="fas fa-user-plus mr-2"></i> Tambah Pengguna Baru</h5>
                <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
            </div>
            <form action="<?= base_url('master/user_create') ?>" method="POST">
                <div class="modal-body" style="padding: 24px;">
                    <div class="form-group">
                        <label class="form-label" for="add_role_id">Hak Akses Sistem (Role)</label>
                        <select name="role_id" id="add_role_id" class="form-control" required>
                            <option value="">-- Pilih Akses --</option>
                            <?php foreach ($roles as $r): ?>
                                <option value="<?= $r->id ?>"><?= htmlspecialchars($r->role_name) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="add_full_name">Nama</label>
                        <input type="text" name="full_name" id="add_full_name" class="form-control" required placeholder="Nama lengkap staf/karyawan...">
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="add_user_name">Username Login</label>
                        <input type="text" name="user_name" id="add_user_name" class="form-control" required placeholder="Username unik...">
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="add_password">Password</label>
                        <input type="password" name="password" id="add_password" class="form-control" required placeholder="Minimal 5 karakter...">
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="add_departement_id">Departemen</label>
                        <select name="departement_id" id="add_departement_id" class="form-control" required>
                            <option value="">-- Pilih Departemen --</option>
                            <?php foreach ($departments as $d): ?>
                                <option value="<?= $d->id ?>"><?= htmlspecialchars($d->departement_name) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Karyawan Only Fields -->
                    <div id="add_karyawan_fields" style="display: none;">
                        <div class="form-group">
                            <label class="form-label" for="add_employee_id">No. Register ID (Employee ID)</label>
                            <input type="text" name="employee_id" id="add_employee_id" class="form-control" placeholder="Contoh: 809767...">
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="add_division">Divisi</label>
                            <input type="text" name="division" id="add_division" class="form-control" placeholder="Contoh: Spinning 10...">
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="add_mess">Mess</label>
                            <input type="text" name="mess" id="add_mess" class="form-control" placeholder="Contoh: Mess A / Mess B...">
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="add_room">Kamar</label>
                            <input type="text" name="room" id="add_room" class="form-control" placeholder="Contoh: Kamar 01...">
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0" style="padding: 16px 24px;">
                    <button type="button" class="btn btn-light font-weight-bold" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn-premium">DAFTARKAN PENGGUNA</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit User -->
<div class="modal fade" id="editUserModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-md" role="document">
        <div class="modal-content">
            <div class="modal-header bg-dark text-white">
                <h5 class="modal-title font-weight-bold"><i class="fas fa-user-edit mr-2"></i> Edit Data Pengguna</h5>
                <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
            </div>
            <form action="<?= base_url('master/user_update') ?>" method="POST">
                <input type="hidden" name="id" id="editUserId">
                <div class="modal-body" style="padding: 24px;">
                    <div class="form-group">
                        <label class="form-label" for="edit_role_id">Hak Akses Sistem (Role)</label>
                        <select name="role_id" id="edit_role_id" class="form-control" required>
                            <?php foreach ($roles as $r): ?>
                                <option value="<?= $r->id ?>"><?= htmlspecialchars($r->role_name) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="edit_full_name">Nama</label>
                        <input type="text" name="full_name" id="edit_full_name" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="edit_user_name">Username Login</label>
                        <input type="text" name="user_name" id="edit_user_name" class="form-control" readonly style="background-color: #eee;">
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="edit_password">Password Baru (Kosongkan jika tidak diganti)</label>
                        <input type="password" name="password" id="edit_password" class="form-control" placeholder="Tulis password baru jika ingin diganti...">
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="edit_departement_id">Departemen</label>
                        <select name="departement_id" id="edit_departement_id" class="form-control" required>
                            <?php foreach ($departments as $d): ?>
                                <option value="<?= $d->id ?>"><?= htmlspecialchars($d->departement_name) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Karyawan Only Fields -->
                    <div id="edit_karyawan_fields" style="display: none;">
                        <div class="form-group">
                            <label class="form-label" for="edit_employee_id">No. Register ID (Employee ID)</label>
                            <input type="text" name="employee_id" id="edit_employee_id" class="form-control" readonly style="background-color: #eee;">
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="edit_division">Divisi</label>
                            <input type="text" name="division" id="edit_division" class="form-control">
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="edit_mess">Mess</label>
                            <input type="text" name="mess" id="edit_mess" class="form-control">
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="edit_room">Kamar</label>
                            <input type="text" name="room" id="edit_room" class="form-control">
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0" style="padding: 16px 24px;">
                    <button type="button" class="btn btn-light font-weight-bold" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn-premium">SIMPAN PERUBAHAN</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Upload CSV -->
<div class="modal fade" id="uploadCsvModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-md" role="document">
        <div class="modal-content">
            <div class="modal-header bg-secondary text-white">
                <h5 class="modal-title font-weight-bold"><i class="fas fa-file-upload mr-2"></i> Upload Data Akun Karyawan</h5>
                <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
            </div>
            <form action="<?= base_url('master/user_upload_csv') ?>" method="POST" enctype="multipart/form-data">
                <div class="modal-body" style="padding: 24px;">
                    <p style="font-size: 13.5px;" class="text-muted mb-4">
                        Gunakan fitur ini untuk mendaftarkan akun karyawan secara massal melalui file Excel/CSV.<br><br>
                        <strong>Petunjuk Penggunaan:</strong><br>
                        1. Unduh template file CSV di bawah ini terlebih dahulu.<br>
                        2. Isi baris data sesuai kolom yang disediakan.<br>
                        3. Unggah file CSV Anda pada form di bawah ini dan klik tombol simpan.
                    </p>
                    
                    <div class="text-center mb-4">
                        <a href="<?= base_url('master/download_csv_template') ?>" class="btn btn-outline-primary font-weight-bold" style="font-size: 13px;">
                            <i class="fas fa-file-download mr-1"></i> Unduh Template CSV Karyawan
                        </a>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="csv_file">Pilih File CSV (.csv)</label>
                        <input type="file" name="csv_file" id="csv_file" class="form-control" accept=".csv" required style="padding: 6px 12px; height: auto;">
                    </div>
                </div>
                <div class="modal-footer border-0" style="padding: 16px 24px;">
                    <button type="button" class="btn btn-light font-weight-bold" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn-premium secondary">UNGGAH DATA</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    // 1. Dynamic show/hide karyawan fields based on role selection
    $('#add_role_id').on('change', function() {
        var role = $(this).val();
        if (role == 3) {
            $('#add_karyawan_fields').slideDown();
            $('#add_employee_id').attr('required', true);
            $('#add_division').attr('required', true);
            $('#add_mess').attr('required', true);
            $('#add_room').attr('required', true);
        } else {
            $('#add_karyawan_fields').slideUp();
            $('#add_employee_id').removeAttr('required');
            $('#add_division').removeAttr('required');
            $('#add_mess').removeAttr('required');
            $('#add_room').removeAttr('required');
        }
    });

    $('#edit_role_id').on('change', function() {
        var role = $(this).val();
        if (role == 3) {
            $('#edit_karyawan_fields').slideDown();
            $('#edit_division').attr('required', true);
            $('#edit_mess').attr('required', true);
            $('#edit_room').attr('required', true);
        } else {
            $('#edit_karyawan_fields').slideUp();
            $('#edit_division').removeAttr('required');
            $('#edit_mess').removeAttr('required');
            $('#edit_room').removeAttr('required');
        }
    });

    // 2. Edit User trigger values in modal
    $('.btn-edit-user').on('click', function() {
        var id = $(this).data('id');
        var fullname = $(this).data('fullname');
        var username = $(this).data('username');
        var empid = $(this).data('empid');
        var division = $(this).data('division');
        var mess = $(this).data('mess');
        var room = $(this).data('room');
        var dept = $(this).data('dept');
        var role = $(this).data('role');
 
        $('#editUserId').val(id);
        $('#edit_full_name').val(fullname);
        $('#edit_user_name').val(username);
        $('#edit_employee_id').val(empid);
        $('#edit_division').val(division);
        $('#edit_mess').val(mess);
        $('#edit_room').val(room);
        $('#edit_departement_id').val(dept);
        $('#edit_role_id').val(role).trigger('change');
 
        $('#editUserModal').modal('show');
    });
 
    // 3. Delete alert SweetAlert2
    $('.btn-delete-alert').on('click', function(e) {
        e.preventDefault();
        var url = $(this).attr('href');
        
        Swal.fire({
            title: 'Apakah Anda Yakin?',
            text: 'Tindakan ini tidak dapat dibatalkan dan akan menghapus akun tersebut.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#FF0000',
            cancelButtonColor: '#3A2525',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = url;
            }
        });
    });
});
</script>
