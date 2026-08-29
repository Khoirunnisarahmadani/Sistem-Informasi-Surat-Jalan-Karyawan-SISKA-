<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gate Pass Keluar Mess - SISKA</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <!-- Custom styling -->
    <style>
        :root {
            --primary: #000080;
            --accent: #FF0000;
            --secondary: #9E2A3A;
            --dark: #3A2525;
            --success-green: #107C41;
            --success-bg: #E2F9EB;
        }
        body {
            background-color: #0F172A;
            color: #E2E8F0;
            font-family: 'Arial', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 15px;
        }
        .pass-container {
            width: 100%;
            max-width: 450px;
            background: #1E293B;
            border-radius: 24px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            border: 2px solid rgba(255, 255, 255, 0.05);
            overflow: hidden;
            position: relative;
        }
        /* Scanline Animation */
        .scanline {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(to right, rgba(16, 124, 65, 0), #107C41, rgba(16, 124, 65, 0));
            box-shadow: 0 0 10px #107C41;
            animation: scan 4s linear infinite;
            z-index: 10;
        }
        @keyframes scan {
            0% { top: 0%; }
            50% { top: 100%; }
            100% { top: 0%; }
        }
        .pass-header {
            background: linear-gradient(135deg, var(--primary) 0%, #00004d 100%);
            padding: 24px 20px;
            text-align: center;
            border-bottom: 2px solid rgba(255, 255, 255, 0.1);
        }
        .logo-text {
            font-size: 22px;
            font-weight: 900;
            letter-spacing: 2px;
            font-style: italic;
            color: #FFFFFF;
            margin-bottom: 4px;
        }
        .logo-text span {
            color: var(--accent);
        }
        .pass-header p {
            font-size: 11px;
            text-transform: uppercase;
            color: rgba(255, 255, 255, 0.6);
            letter-spacing: 1px;
            margin-bottom: 0;
        }
        .pass-body {
            padding: 30px 24px;
            text-align: center;
        }
        .photo-frame {
            width: 110px;
            height: 110px;
            border-radius: 50%;
            border: 4px solid var(--success-green);
            margin: 0 auto 20px;
            overflow: hidden;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.3);
            background-color: #334155;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .employee-photo {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .badge-status {
            background-color: var(--success-bg);
            color: var(--success-green);
            padding: 8px 24px;
            border-radius: 50px;
            font-size: 15px;
            font-weight: 800;
            letter-spacing: 1.5px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 0 20px rgba(16, 124, 65, 0.25);
            margin-bottom: 20px;
            text-transform: uppercase;
        }
        .employee-name {
            font-size: 20px;
            font-weight: 800;
            color: #FFFFFF;
            margin-bottom: 4px;
        }
        .employee-id {
            font-size: 13px;
            color: #94A3B8;
            margin-bottom: 24px;
            font-family: monospace;
        }
        .details-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
            text-align: left;
            background: rgba(15, 23, 42, 0.4);
            padding: 20px;
            border-radius: 16px;
            margin-bottom: 24px;
            font-size: 13px;
            border: 1px solid rgba(255, 255, 255, 0.05);
        }
        .detail-item label {
            display: block;
            color: #64748B;
            font-weight: 700;
            font-size: 11px;
            text-transform: uppercase;
            margin-bottom: 4px;
        }
        .detail-item span {
            color: #E2E8F0;
            font-weight: 600;
        }
        .signatures {
            display: flex;
            justify-content: space-around;
            align-items: center;
            border-top: 1px solid rgba(255, 255, 255, 0.08);
            padding-top: 24px;
            margin-bottom: 15px;
        }
        .sig-box {
            text-align: center;
            font-size: 11px;
            color: #94A3B8;
            width: 45%;
        }
        .sig-space {
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            margin-bottom: 4px;
        }
        .stamp-overlay {
            position: absolute;
            width: 65px;
            height: 65px;
            border: 1.5px dashed rgba(16, 124, 65, 0.3);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 5px;
            color: rgba(16, 124, 65, 0.4);
            font-weight: bold;
            transform: rotate(-15deg);
            pointer-events: none;
        }
        .stamp-overlay::before {
            content: "PT. INDORAMA";
            position: absolute;
            top: 18px;
        }
        .stamp-overlay::after {
            content: "APPROVED";
            position: absolute;
            bottom: 18px;
        }
        .sig-img {
            max-height: 48px;
            max-width: 90px;
            object-fit: contain;
        }
        .sig-name {
            font-weight: 700;
            color: #F1F5F9;
        }
        .barcode-container {
            opacity: 0.7;
            padding: 10px 0;
        }
        .barcode-svg {
            height: 35px;
            width: 100%;
            max-width: 250px;
            margin: 0 auto;
            border: 1px solid rgba(255,255,255,0.1);
            background: repeating-linear-gradient(
                90deg,
                #000 0px,
                #000 2px,
                #fff 2px,
                #fff 4px,
                #000 4px,
                #000 8px,
                #fff 8px,
                #fff 10px
            );
        }
        .footer-note {
            background-color: rgba(15, 23, 42, 0.8);
            padding: 14px;
            text-align: center;
            font-size: 11px;
            color: #64748B;
            font-weight: 600;
        }
        .back-btn-container {
            text-align: center;
            margin-top: 15px;
        }
        .back-btn {
            background: transparent;
            border: 1px solid rgba(255,255,255,0.2);
            color: #94A3B8;
            padding: 8px 16px;
            font-size: 12px;
            border-radius: 50px;
            text-decoration: none;
            transition: all 0.2s;
        }
        .back-btn:hover {
            color: #FFF;
            border-color: rgba(255,255,255,0.5);
            background: rgba(255,255,255,0.05);
            text-decoration: none;
        }
    </style>
</head>
<body>

    <div>
        <div class="pass-container">
            <!-- Dynamic scanning line -->
            <div class="scanline"></div>

            <!-- Header -->
            <div class="pass-header">
                <div class="logo-text">INDORAMA</div>
                <p>PT. Indo-Rama Synthetics Tbk - Gate Pass Mess</p>
            </div>

            <!-- Body -->
            <div class="pass-body">
                <!-- Profile photo -->
                <div class="photo-frame">
                    <?php 
                        $photo_url = !empty($permit->path_pass_photo) ? base_url($permit->path_pass_photo) : base_url('assets/img/default-photo.png');
                    ?>
                    <img src="<?= $photo_url ?>" alt="Karyawan" class="employee-photo">
                </div>

                <!-- Green Validity Badge -->
                <div class="badge-status">
                    <i class="fas fa-check-circle"></i> PERIZINAN SAH / VALID
                </div>

                <!-- Profile -->
                <div class="employee-name"><?= htmlspecialchars($permit->full_name) ?></div>
                <div class="employee-id">No. Register: <?= htmlspecialchars($permit->employee_id) ?></div>

                <!-- Details Grid -->
                <div class="details-grid">
                    <div class="detail-item">
                        <label>Departemen</label>
                        <span><?= htmlspecialchars($permit->departement_name ? $permit->departement_name : '-') ?></span>
                    </div>
                    <div class="detail-item">
                        <label>Mess / Kamar</label>
                        <span><?= htmlspecialchars($permit->room_name ? $permit->room_name : '-') ?></span>
                    </div>
                    <div class="detail-item">
                        <label>Berangkat</label>
                        <span><?= date('d-m-Y', strtotime($permit->start_date)) ?></span>
                    </div>
                    <div class="detail-item">
                        <label>Kembali</label>
                        <span><?= date('d-m-Y', strtotime($permit->end_date)) ?></span>
                    </div>
                    <div class="detail-item" style="grid-column: span 2;">
                        <label>Alasan Meninggalkan Mess</label>
                        <span><?= htmlspecialchars($permit->leave_reason ? $permit->leave_reason : '-') ?></span>
                    </div>
                </div>

                <!-- Signatures -->
                <div class="signatures">
                    <div class="sig-box">
                        <div class="sig-space">
                            <span style="font-family: 'Cursive', sans-serif; font-size: 11px; font-weight: bold; color: #4ADE80;">Ida Widyastuti</span>
                        </div>
                        <div class="sig-name">Ida W</div>
                        <div>Kepala Mess</div>
                    </div>
                    
                    <div class="sig-box">
                        <div class="sig-space">
                            <div class="stamp-overlay"></div>
                            <img src="<?= base_url('assets/img/ttdpersonalia.png') ?>" alt="Personalia" class="sig-img">
                        </div>
                        <div class="sig-name">Admin Personalia</div>
                        <div>HRD Departement</div>
                    </div>
                </div>

                <!-- Barcode decorative element -->
                <div class="barcode-container mt-4">
                    <div class="barcode-svg"></div>
                    <div class="text-muted mt-1" style="font-size: 10px; font-family: monospace;">SEC-ID-<?= $permit->id ?>-<?= date('Ymd') ?></div>
                </div>
            </div>

            <!-- Note Footer -->
            <div class="footer-note">
                <i class="fas fa-shield-alt mr-2 text-success"></i> Tunjukkan kartu ini ke petugas keamanan gerbang
            </div>
        </div>

        <div class="back-btn-container">
            <a href="<?= base_url('permit') ?>" class="back-btn"><i class="fas fa-arrow-left mr-2"></i> Kembali ke Dashboard</a>
        </div>
    </div>

</body>
</html>
