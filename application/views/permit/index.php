<div class="dashboard-card">
    <div class="card-header-premium">
        <h4><i class="fas fa-file-signature text-primary"></i> Daftar Pengajuan Surat Jalan Karyawan</h4>
        <?php if ($this->session->userdata('role_id') == 3): ?>
            <a href="<?= base_url('permit/create_stay_permit') ?>" class="btn-premium"><i class="fas fa-plus"></i> Buat Pengajuan Menginap</a>
        <?php endif; ?>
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
                        <th>Karyawan</th>
                        <th>Departemen</th>
                        <th>Mulai / Selesai</th>
                        <th>Surat Inap</th>
                        <th>Surat Jalan</th>
                        <th>Ttd Wali</th>
                        <th>Kehadiran</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($permits as $row): ?>
                        <tr style="font-size: 13.5px;">
                            <td>
                                <strong><?= $row->full_name ?></strong><br>
                                <small class="text-muted">ID: <?= $row->employee_id ?></small>
                            </td>
                            <td><?= $row->departement_name ? $row->departement_name : '-' ?></td>
                            <td>
                                <small>Mulai: <strong><?= date('d-M-Y', strtotime($row->start_date)) ?></strong></small><br>
                                <small>Selesai: <strong><?= date('d-M-Y', strtotime($row->end_date)) ?></strong></small>
                            </td>
                            <td>
                                <?php if ($row->is_verification == 1): ?>
                                    <span class="badge-custom success"><i class="fas fa-check-circle mr-1"></i> Verified</span>
                                <?php else: ?>
                                    <span class="badge-custom warning"><i class="fas fa-clock mr-1"></i> Pending</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($row->is_verification == 1): ?>
                                    <?php if ($row->is_approval == 1): ?>
                                        <span class="badge-custom success"><i class="fas fa-check-double mr-1"></i> Approved</span><br>
                                        <a href="<?= base_url('permit/view_valid_pass/'.$row->id) ?>" target="_blank" class="badge-custom success mt-1 font-weight-bold text-decoration-none" style="font-size: 10px; padding: 2px 8px;">
                                            <i class="fas fa-id-badge mr-1"></i> GATE PASS
                                        </a>
                                    <?php else: ?>
                                        <span class="badge-custom warning"><i class="fas fa-clock mr-1"></i> Pending</span>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <span class="badge-custom danger"><i class="fas fa-ban mr-1"></i> Belum Terbit</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($row->path_sign_parent): ?>
                                    <span class="badge-custom success"><i class="fas fa-pen-alt mr-1"></i> Ditandatangani</span>
                                <?php else: ?>
                                    <?php if ($row->is_verification == 1): ?>
                                        <button class="btn btn-outline-danger btn-sm py-1 px-2 font-weight-bold btn-sign-parent" data-id="<?= $row->id ?>" style="font-size: 11px;">
                                            <i class="fas fa-edit"></i> TTD Wali
                                        </button>
                                    <?php else: ?>
                                        <span class="text-muted" style="font-size: 11px;">N/A</span>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($row->is_present == 1): ?>
                                    <span class="badge-custom success" title="<?= date('H:i:s, d-M-Y', strtotime($row->actual_return_time)) ?>"><i class="fas fa-home mr-1"></i> Tiba di Mess</span>
                                <?php else: ?>
                                    <?php if ($row->is_approval == 1): ?>
                                        <?php if ($this->session->userdata('role_id') == 3): ?>
                                            <button class="btn btn-premium danger btn-sm py-1 px-2 font-weight-bold btn-confirm-presence" data-id="<?= $row->id ?>" style="font-size: 11px;">
                                                <i class="fas fa-map-marker-alt"></i> Konfirmasi Hadir
                                            </button>
                                        <?php else: ?>
                                            <span class="badge-custom warning"><i class="fas fa-plane-departure mr-1"></i> Di Luar Mess</span>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <span class="text-muted" style="font-size: 11px;">Belum Jalan</span>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="dropdown">
                                    <button class="btn btn-light btn-sm dropdown-toggle font-weight-bold" type="button" data-toggle="dropdown">
                                        Pilihan
                                    </button>
                                    <div class="dropdown-menu dropdown-menu-right">
                                        <!-- Verify by Pengelola -->
                                        <?php if ($row->is_verification == 0 && ($this->session->userdata('role_id') == 1 || $this->session->userdata('role_id') == 2)): ?>
                                            <a class="dropdown-item text-primary font-weight-bold btn-verify-permit" href="#" data-id="<?= $row->id ?>" data-name="<?= $row->full_name ?>"><i class="fas fa-clipboard-check mr-2"></i> Verifikasi Surat Inap</a>
                                        <?php endif; ?>
                                        
                                        <!-- Approve by Admin -->
                                        <?php if ($row->is_verification == 1 && $row->is_approval == 0 && $this->session->userdata('role_id') == 1): ?>
                                            <a class="dropdown-item text-success font-weight-bold btn-approve-permit" href="#" data-id="<?= $row->id ?>"><i class="fas fa-check mr-2"></i> Approve Surat Jalan</a>
                                        <?php endif; ?>
                                        
                                        <!-- Print Stay Permit -->
                                        <a class="dropdown-item" href="<?= base_url('permit/print_stay_permit/'.$row->id) ?>" target="_blank"><i class="fas fa-print mr-2"></i> Cetak Surat Inap</a>
                                        
                                        <!-- Print Exit Permit -->
                                        <?php if ($row->is_verification == 1): ?>
                                            <a class="dropdown-item" href="<?= base_url('permit/print_exit_permit/'.$row->id) ?>" target="_blank"><i class="fas fa-print mr-2"></i> Cetak Surat Jalan</a>
                                        <?php endif; ?>
                                        
                                        <!-- Gate Pass Security -->
                                        <?php if ($row->is_verification == 1 && $row->is_approval == 1): ?>
                                            <a class="dropdown-item text-success font-weight-bold" href="<?= base_url('permit/view_valid_pass/'.$row->id) ?>" target="_blank"><i class="fas fa-id-badge mr-2"></i> Tunjukkan Gate Pass</a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Signature Wali (Parent Canvas Pad) -->
<div class="modal fade" id="signatureModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-md" role="document">
        <div class="modal-content">
            <div class="modal-header bg-dark text-white">
                <h5 class="modal-title font-weight-bold"><i class="fas fa-pen-alt mr-2"></i> Tanda Tangan Orang Tua / Wali</h5>
                <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body" style="padding: 24px;">
                <p style="font-size: 13px;" class="text-muted mb-3">Silakan minta orang tua/wali menggambarkan tanda tangan pada area kotak abu-abu di bawah ini menggunakan jari atau mouse:</p>
                
                <div class="sig-canvas-container">
                    <canvas id="parentSigCanvas" class="sig-canvas"></canvas>
                </div>
                
                <div class="sig-actions">
                    <button type="button" class="btn btn-light btn-sm font-weight-bold text-danger" id="clearSigBtn"><i class="fas fa-eraser mr-1"></i> Bersihkan Canvas</button>
                    <button type="button" class="btn-premium btn-sm" id="saveSigBtn"><i class="fas fa-check mr-1"></i> Simpan TTD</button>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    // 1. Verify Permit - Direct verification direct ACC via SweetAlert
    $('.btn-verify-permit').on('click', function(e) {
        e.preventDefault();
        var id = $(this).data('id');
        var name = $(this).data('name');
        
        Swal.fire({
            title: 'Verifikasi Pengajuan?',
            text: 'Apakah Anda yakin ingin memverifikasi pengajuan perizinan untuk ' + name + '? Surat Jalan akan otomatis aktif dan diterbitkan.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#000080',
            cancelButtonColor: '#3A2525',
            confirmButtonText: 'Approve',
            cancelButtonText: 'Tolak'
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({
                    title: 'Memproses...',
                    text: 'Sedang memproses verifikasi perizinan mess...',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                $.ajax({
                    url: '<?= base_url("permit/verify/") ?>' + id,
                    type: 'POST',
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success') {
                            Swal.fire({
                                icon: 'success',
                                title: 'BERHASIL!',
                                text: response.message,
                                confirmButtonColor: '#000080'
                            }).then(() => {
                                window.location.reload();
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal',
                                text: response.message,
                                confirmButtonColor: '#3A2525'
                            });
                        }
                    },
                    error: function() {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error Koneksi',
                            text: 'Gagal berkomunikasi dengan server.',
                            confirmButtonColor: '#3A2525'
                        });
                    }
                });
            }
        });
    });

    // 3. Approve Permit (Personalia)
    $('.btn-approve-permit').on('click', function(e) {
        e.preventDefault();
        var id = $(this).data('id');

        Swal.fire({
            title: 'Setujui Surat Jalan?',
            text: 'Tanda tangan personalia akan ditempelkan secara otomatis ke dalam berkas surat jalan.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#000080',
            cancelButtonColor: '#3A2525',
            confirmButtonText: 'Setujui (Approve)',
            cancelButtonText: 'Tolak'
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({
                    title: 'Memproses...',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                $.ajax({
                    url: '<?= base_url("permit/approve/") ?>' + id,
                    type: 'POST',
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success') {
                            Swal.fire({
                                icon: 'success',
                                title: 'APPROVED!',
                                text: response.message,
                                confirmButtonColor: '#000080'
                            }).then(() => {
                                window.location.reload();
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal',
                                text: response.message,
                                confirmButtonColor: '#3A2525'
                            });
                        }
                    },
                    error: function() {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error Koneksi',
                            text: 'Gagal berkomunikasi dengan server.',
                            confirmButtonColor: '#3A2525'
                        });
                    }
                });
            }
        });
    });

    // 4. Parents Signature Canvas Pad Logic
    var canvas = document.getElementById('parentSigCanvas');
    var ctx = canvas.getContext('2d');
    var isDrawing = false;
    var lastX = 0;
    var lastY = 0;
    var activePermitId = 0;

    // Resize canvas inside container
    function resizeCanvas() {
        canvas.width = canvas.parentElement.clientWidth;
        canvas.height = canvas.parentElement.clientHeight;
        ctx.strokeStyle = '#000080';
        ctx.lineWidth = 3;
        ctx.lineJoin = 'round';
        ctx.lineCap = 'round';
    }

    $('.btn-sign-parent').on('click', function(e) {
        e.preventDefault();
        activePermitId = $(this).data('id');
        $('#signatureModal').modal('show');
        setTimeout(resizeCanvas, 200); // Small timeout to ensure modal is rendered
    });

    // Drawing helpers
    function getMousePos(canvasDom, touchOrMouseEvent) {
        var rect = canvasDom.getBoundingClientRect();
        if (touchOrMouseEvent.touches && touchOrMouseEvent.touches.length > 0) {
            return {
                x: touchOrMouseEvent.touches[0].clientX - rect.left,
                y: touchOrMouseEvent.touches[0].clientY - rect.top
            };
        }
        return {
            x: touchOrMouseEvent.clientX - rect.left,
            y: touchOrMouseEvent.clientY - rect.top
        };
    }

    function startDrawing(e) {
        isDrawing = true;
        var pos = getMousePos(canvas, e);
        lastX = pos.x;
        lastY = pos.y;
    }

    function draw(e) {
        if (!isDrawing) return;
        e.preventDefault();
        var pos = getMousePos(canvas, e);
        
        ctx.beginPath();
        ctx.moveTo(lastX, lastY);
        ctx.lineTo(pos.x, pos.y);
        ctx.stroke();
        
        lastX = pos.x;
        lastY = pos.y;
    }

    function stopDrawing() {
        isDrawing = false;
    }

    // Mouse Events
    canvas.addEventListener('mousedown', startDrawing);
    canvas.addEventListener('mousemove', draw);
    canvas.addEventListener('mouseup', stopDrawing);
    canvas.addEventListener('mouseout', stopDrawing);

    // Touch Events for Tablets/Phones
    canvas.addEventListener('touchstart', startDrawing);
    canvas.addEventListener('touchmove', draw);
    canvas.addEventListener('touchend', stopDrawing);

    $('#clearSigBtn').on('click', function() {
        ctx.clearRect(0, 0, canvas.width, canvas.height);
    });

    $('#saveSigBtn').on('click', function() {
        // Check if canvas is empty
        var buffer = document.createElement('canvas');
        buffer.width = canvas.width;
        buffer.height = canvas.height;
        var bufferCtx = buffer.getContext('2d');
        
        if (canvas.toDataURL() === buffer.toDataURL()) {
            Swal.fire({
                icon: 'warning',
                title: 'Wajib TTD!',
                text: 'Silakan tanda tangan terlebih dahulu pada canvas.',
                confirmButtonColor: '#3A2525'
            });
            return;
        }

        var sigData = canvas.toDataURL('image/png');

        Swal.fire({
            title: 'Simpan Tanda Tangan?',
            text: 'Tanda tangan akan disimpan dan ditempel otomatis pada formulir.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#000080',
            cancelButtonColor: '#3A2525',
            confirmButtonText: 'Ya, Simpan!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({
                    title: 'Menyimpan...',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                $.ajax({
                    url: '<?= base_url("permit/save_parent_signature/") ?>' + activePermitId,
                    type: 'POST',
                    dataType: 'json',
                    data: {
                        signature_data: sigData
                    },
                    success: function(response) {
                        if (response.status === 'success') {
                            $('#signatureModal').modal('hide');
                            Swal.fire({
                                icon: 'success',
                                title: 'Tersimpan!',
                                text: response.message,
                                confirmButtonColor: '#000080'
                            }).then(() => {
                                window.location.reload();
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal',
                                text: response.message,
                                confirmButtonColor: '#3A2525'
                            });
                        }
                    },
                    error: function() {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error Koneksi',
                            text: 'Gagal menyimpan data ke server.',
                            confirmButtonColor: '#3A2525'
                        });
                    }
                });
            }
        });
    });

    // 5. Geolocator Presence Check
    $('.btn-confirm-presence').on('click', function(e) {
        e.preventDefault();
        var id = $(this).data('id');

        Swal.fire({
            title: 'Konfirmasi Kehadiran?',
            text: 'Sistem akan mengecek lokasi Anda saat ini lewat GPS Browser. Pastikan Anda sudah berada di lokasi Mess PT. Indo-Rama.',
            icon: 'info',
            showCancelButton: true,
            confirmButtonColor: '#000080',
            cancelButtonColor: '#3A2525',
            confirmButtonText: 'Konfirmasi Lokasi',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                if (!navigator.geolocation) {
                    Swal.fire({
                        icon: 'error',
                        title: 'GPS Tidak Didukung',
                        text: 'Browser Anda tidak mendukung layanan pencari lokasi GPS.',
                        confirmButtonColor: '#3A2525'
                    });
                    return;
                }

                Swal.fire({
                    title: 'Membaca Lokasi Anda...',
                    html: 'Sedang menghubungi GPS satelit...',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                navigator.geolocation.getCurrentPosition(
                    function(position) {
                        var userLat = position.coords.latitude;
                        var userLng = position.coords.longitude;

                        // Send via AJAX to verify radius
                        $.ajax({
                            url: '<?= base_url("permit/confirm_presence/") ?>' + id,
                            type: 'POST',
                            dataType: 'json',
                            data: {
                                latitude: userLat,
                                longitude: userLng
                            },
                            success: function(response) {
                                if (response.status === 'success') {
                                    Swal.fire({
                                        icon: 'success',
                                        title: 'BERHASIL LOKASI COCOK!',
                                        text: response.message,
                                        confirmButtonColor: '#000080'
                                    }).then(() => {
                                        window.location.reload();
                                    });
                                } else {
                                    Swal.fire({
                                        icon: 'error',
                                        title: 'Akses Ditolak!',
                                        text: response.message,
                                        confirmButtonColor: '#FF0000'
                                    });
                                }
                            },
                            error: function() {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error Server',
                                    text: 'Gagal memproses validasi lokasi.',
                                    confirmButtonColor: '#3A2525'
                                });
                            }
                        });
                    },
                    function(error) {
                        var errorMsg = "Gagal mendapatkan izin akses lokasi. Pastikan GPS HP/Laptop diaktifkan.";
                        if (error.code == error.PERMISSION_DENIED) {
                            errorMsg = "Akses lokasi ditolak! Harap berikan izin share-location pada browser Anda.";
                        }
                        Swal.fire({
                            icon: 'error',
                            title: 'GPS Gagal',
                            text: errorMsg,
                            confirmButtonColor: '#3A2525'
                        });
                    },
                    {
                        enableHighAccuracy: true,
                        timeout: 10000,
                        maximumAge: 0
                    }
                );
            }
        });
    });
});
</script>
