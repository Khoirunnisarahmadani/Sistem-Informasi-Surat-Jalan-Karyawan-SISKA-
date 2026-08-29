<div class="row justify-content-center">
    <div class="col-lg-8 col-md-10">
        <div class="dashboard-card" style="border: 2px solid var(--border-color);">
            <div class="card-header-premium bg-light text-dark">
                <h4><i class="fas fa-file-invoice text-primary"></i> Formulir Pengajuan Permohonan Menginap</h4>
                <a href="<?= base_url('permit') ?>" class="btn btn-sm btn-outline-dark font-weight-bold"><i class="fas fa-arrow-left"></i> Kembali</a>
            </div>
            
            <div class="card-body-premium" style="background-color: #FFFFFF;">
                <div class="text-center mb-4">
                    <h5 class="font-weight-bold" style="letter-spacing: 0.5px; border-bottom: 2px solid var(--primary-color); display: inline-block; padding-bottom: 5px;">HAL : PERMOHONAN MENGINAP</h5>
                    <p class="text-muted mt-1" style="font-size: 12px;">Campaka, <?= date('d F Y') ?></p>
                </div>
                
                <form action="<?= base_url('permit/create_stay_permit') ?>" method="POST">
                    <!-- Read-Only Employee Details -->
                    <div class="bg-light p-3 rounded-lg border mb-4" style="font-size: 13.5px;">
                        <h6 class="font-weight-bold text-primary mb-3"><i class="fas fa-id-card mr-2"></i> Data Diri Pemohon (Karyawan Mess)</h6>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-2">
                                    <span class="text-muted">Nama Karyawan:</span><br>
                                    <strong class="text-dark"><?= $user->full_name ?></strong>
                                </div>
                                <div class="form-group mb-2">
                                    <span class="text-muted">No. Register (Reg):</span><br>
                                    <strong class="text-dark"><?= $user->employee_id ?></strong>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-2">
                                    <span class="text-muted">Dept / Group:</span><br>
                                    <strong class="text-dark"><?= $user->departement_name ? $user->departement_name : '-' ?></strong>
                                </div>
                                <div class="form-group mb-2">
                                    <span class="text-muted">Kamar / Mess:</span><br>
                                    <strong class="text-dark"><?= $user->room_name ? $user->room_name : '-' ?></strong>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Input Fields -->
                    <h6 class="font-weight-bold text-primary mb-3"><i class="fas fa-edit mr-2"></i> Rincian Permohonan Menginap</h6>
                    
                    <div class="form-group">
                        <label class="form-label" for="holiday_info">Hari Libur Kerja</label>
                        <input type="text" name="holiday_info" id="holiday_info" class="form-control" placeholder="Contoh: Sabtu s/d Minggu..." required value="<?= set_value('holiday_info') ?>">
                        <small class="form-text text-muted">Jadwal hari libur Anda saat menginap.</small>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="form-label" for="stay_duration">Menginap Selama (Hari)</label>
                                <input type="number" name="stay_duration" id="stay_duration" class="form-control" placeholder="Jumlah hari..." min="1" required value="<?= set_value('stay_duration') ?>">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="form-label" for="start_date">Terhitung Mulai Tanggal</label>
                                <input type="date" name="start_date" id="start_date" class="form-control" required value="<?= set_value('start_date') ?>">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="form-label" for="end_date">Sampai Dengan Tanggal</label>
                                <input type="date" name="end_date" id="end_date" class="form-control" required value="<?= set_value('end_date') ?>">
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="stay_address">Selama Menginap Saya Berada Di</label>
                        <textarea name="stay_address" id="stay_address" class="form-control" rows="3" placeholder="Masukkan alamat lengkap tujuan menginap/mudik Anda..." required><?= set_value('stay_address') ?></textarea>
                        <small class="form-text text-muted">Harus diisi dengan alamat rill untuk keperluan kontrol keamanan.</small>
                    </div>

                    <h6 class="font-weight-bold text-primary mb-3 mt-4"><i class="fas fa-route mr-2"></i> Rincian Surat Jalan Keluar Mess</h6>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label" for="destination_area">Daerah Tujuan</label>
                                <input type="text" name="destination_area" id="destination_area" class="form-control" placeholder="Contoh: Bandung, Solo, dll..." required value="<?= set_value('destination_area') ?>">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label" for="leave_reason">Alasan Meninggalkan Mess</label>
                                <input type="text" name="leave_reason" id="leave_reason" class="form-control" placeholder="Contoh: Mudik Lebaran, Izin Keluarga..." required value="<?= set_value('leave_reason') ?>">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label" for="parent_name">Nama Orang Tua/Wali yang dituju</label>
                                <input type="text" name="parent_name" id="parent_name" class="form-control" placeholder="Contoh: Bpk. Agus..." required value="<?= set_value('parent_name') ?>">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label" for="parent_relation">Hubungan dengan Karyawan</label>
                                <select name="parent_relation" id="parent_relation" class="form-control" required>
                                    <option value="">-- Pilih Hubungan --</option>
                                    <option value="Orang Tua" <?= set_select('parent_relation', 'Orang Tua') ?>>Orang Tua (Ayah/Ibu)</option>
                                    <option value="Wali" <?= set_select('parent_relation', 'Wali') ?>>Wali</option>
                                    <option value="Keluarga Kandung" <?= set_select('parent_relation', 'Keluarga Kandung') ?>>Keluarga Kandung</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <hr class="my-4">

                    <button type="submit" class="btn-premium w-100 py-3 font-weight-bold" style="font-size: 15px; border-radius: 8px;">
                        <i class="fas fa-paper-plane mr-2"></i> AJUKAN PERMOHONAN MENGINAP
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    // Auto calculate days duration between dates
    $('#start_date, #end_date').on('change', function() {
        var start = $('#start_date').val();
        var end = $('#end_date').val();
        
        if (start && end) {
            var date1 = new Date(start);
            var date2 = new Date(end);
            
            var timeDiff = Math.abs(date2.getTime() - date1.getTime());
            var diffDays = Math.ceil(timeDiff / (1000 * 3600 * 24)) + 1; // Inclusive
            
            if (date2 >= date1) {
                $('#stay_duration').val(diffDays);
            } else {
                $('#stay_duration').val('');
            }
        }
    });
});
</script>
