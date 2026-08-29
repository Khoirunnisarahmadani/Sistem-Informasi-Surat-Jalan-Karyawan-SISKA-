<!-- Laporan Surat Jalan Section -->

<div class="dashboard-card mb-4" style="border: 1px solid var(--border-color);">
    <div class="card-header-premium">
        <h4><i class="fas fa-filter text-primary"></i> Filter Pencarian Laporan</h4>
    </div>
    
    <div class="card-body-premium">
        <form method="GET" action="<?= base_url('report/permit_report') ?>">
            <div class="row">
                <div class="col-md-3">
                    <div class="form-group">
                        <label class="form-label" for="start_date">Dari Tanggal</label>
                        <input type="date" name="start_date" id="start_date" class="form-control" value="<?= $start_date ?>">
                    </div>
                </div>
                
                <div class="col-md-3">
                    <div class="form-group">
                        <label class="form-label" for="end_date">Sampai Tanggal</label>
                        <input type="date" name="end_date" id="end_date" class="form-control" value="<?= $end_date ?>">
                    </div>
                </div>
                
                <div class="col-md-3">
                    <div class="form-group">
                        <label class="form-label" for="departement_id">Departemen</label>
                        <select name="departement_id" id="departement_id" class="form-control">
                            <option value="">-- Semua Departemen --</option>
                            <?php foreach ($departments as $d): ?>
                                <option value="<?= $d->id ?>" <?= $departement_id == $d->id ? 'selected' : '' ?>><?= htmlspecialchars($d->departement_name) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                
                <div class="col-md-3" style="display: flex; align-items: flex-end; margin-bottom: 20px;">
                    <button type="submit" class="btn-premium w-100 py-2"><i class="fas fa-search"></i> FILTER DATA</button>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="dashboard-card">
    <div class="card-header-premium">
        <h4><i class="fas fa-file-alt text-primary"></i> Hasil Laporan Surat Jalan Keluar Mess</h4>
        <div style="display: flex; gap: 10px;">
            <a href="<?= base_url('report/export_permit_excel?start_date='.$start_date.'&end_date='.$end_date.'&departement_id='.$departement_id) ?>" class="btn-premium secondary"><i class="fas fa-file-excel"></i> Export Excel</a>
            <a href="<?= base_url('report/print_permit_report?start_date='.$start_date.'&end_date='.$end_date.'&departement_id='.$departement_id) ?>" target="_blank" class="btn-premium outline"><i class="fas fa-print"></i> Cetak Laporan</a>
        </div>
    </div>
    
    <div class="card-body-premium">
        <div class="table-responsive">
            <table class="table table-striped table-hover datatable-premium">
                <thead>
                    <tr>
                        <th>Karyawan</th>
                        <th>Departemen</th>
                        <th>Daerah Tujuan</th>
                        <th>Alasan Keluar</th>
                        <th>Berangkat / Kembali</th>
                        <th>Kehadiran</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($permits as $row): ?>
                        <tr style="font-size: 13px;">
                            <td>
                                <strong><?= $row->full_name ?></strong><br>
                                <small class="text-muted">Reg: <?= $row->employee_id ?></small>
                            </td>
                            <td><?= $row->departement_name ? $row->departement_name : '-' ?></td>
                            <td><strong><?= htmlspecialchars($row->destination_area) ?></strong></td>
                            <td><?= htmlspecialchars($row->leave_reason) ?></td>
                            <td>
                                <small>Bgt: <?= date('d-m-Y', strtotime($row->start_date)) ?></small><br>
                                <small>Kbl: <?= date('d-m-Y', strtotime($row->end_date)) ?></small>
                            </td>
                            <td>
                                <?php if ($row->is_present == 1): ?>
                                    <span class="badge-custom success" title="Actual: <?= date('H:i, d-m-Y', strtotime($row->actual_return_time)) ?>"><i class="fas fa-check mr-1"></i> Tiba di Mess</span>
                                <?php else: ?>
                                    <span class="badge-custom warning"><i class="fas fa-plane-departure mr-1"></i> Belum Kembali</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
