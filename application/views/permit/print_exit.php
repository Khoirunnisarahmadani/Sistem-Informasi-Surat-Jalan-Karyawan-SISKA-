<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Surat Jalan Keluar Mess - SISkA</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            color: #000;
            background-color: #fff;
            padding: 30px;
            max-width: 800px;
            margin: 0 auto;
            line-height: 1.5;
            position: relative;
        }
        /* Kop Surat */
        .kop-container {
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 2px double #000;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .logo-indorama {
            font-size: 26px;
            font-weight: 900;
            letter-spacing: 2px;
            font-style: italic;
            color: #000;
        }
        .logo-indorama span {
            border-radius: 50%;
            border: 2.5px solid #000;
            display: inline-flex;
            width: 25px;
            height: 25px;
            align-items: center;
            justify-content: center;
            font-size: 15px;
            margin-left: 2px;
            font-weight: bold;
            font-style: normal;
        }
        
        .letter-title {
            text-align: center;
            font-size: 20px;
            font-weight: bold;
            text-decoration: underline;
            margin-bottom: 20px;
            letter-spacing: 1px;
        }
        
        .intro-text {
            font-size: 14.5px;
            margin-bottom: 20px;
            text-align: justify;
        }
        
        /* Fields Form dotted list */
        .fields-table {
            width: 100%;
            margin-bottom: 25px;
            font-size: 14.5px;
        }
        .fields-table td {
            padding: 8px 0;
            vertical-align: bottom;
        }
        .fields-table td.label {
            width: 200px;
        }
        .fields-table td.colon {
            width: 20px;
            text-align: center;
        }
        .fields-table td.value {
            border-bottom: 1px dotted #000;
            font-weight: bold;
        }
        
        .outro-text {
            font-size: 14.5px;
            margin-bottom: 40px;
            text-align: justify;
        }
        
        /* Signatures Grid */
        .signatures-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
            text-align: center;
            margin-bottom: 30px;
            font-size: 13.5px;
        }
        .sig-block {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: space-between;
            height: 140px;
        }
        .sig-space {
            height: 80px;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            width: 100%;
        }
        .stamp-overlay {
            position: absolute;
            width: 90px;
            height: 90px;
            border: 2px dashed rgba(0, 0, 128, 0.4);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 7px;
            color: rgba(0, 0, 128, 0.5);
            font-weight: bold;
            transform: rotate(-15deg);
            pointer-events: none;
            z-index: 10;
            left: 20px;
        }
        .stamp-overlay::before {
            content: "PT. INDORAMA TEKNOLOGIES COMPLEX";
            position: absolute;
            font-size: 6px;
            top: 25px;
        }
        .stamp-overlay::after {
            content: "DIVISI IRT COMPLEX";
            position: absolute;
            font-size: 6px;
            bottom: 25px;
        }
        .sign-img {
            max-height: 70px;
            max-width: 120px;
            object-fit: contain;
            z-index: 5;
        }
        
        /* Parent Confirmation Table at Bottom */
        .confirmation-box {
            border: 1.5px solid #000;
            width: 100%;
            margin-top: 30px;
            font-size: 13px;
        }
        .confirmation-title {
            border-bottom: 1.5px solid #000;
            padding: 8px 12px;
            font-weight: bold;
            background-color: #f5f5f5;
        }
        .confirmation-table {
            width: 100%;
            border-collapse: collapse;
        }
        .confirmation-table td {
            border: 1px solid #000;
            padding: 10px 12px;
            width: 50%;
            vertical-align: top;
            height: 60px;
        }
        .confirmation-table td span {
            font-weight: bold;
            color: #000;
        }
        
        /* Footer Info */
        .footer-company {
            margin-top: 40px;
            font-size: 11px;
            color: #555;
            border-top: 1px solid #ccc;
            padding-top: 8px;
            display: flex;
            justify-content: space-between;
        }
        
        .print-btn-container {
            text-align: center;
            margin-top: 40px;
        }
        .print-btn {
            background-color: #000080;
            color: #fff;
            padding: 10px 24px;
            border: none;
            border-radius: 6px;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
        }
        @media print {
            .print-btn-container {
                display: none;
            }
            body {
                padding: 15px;
            }
        }
    </style>
</head>
<body>

    <!-- Kop Surat -->
    <div class="kop-container">
        <div class="logo-indorama">INDORAMA</div>
        <div style="text-align: right; font-size: 11px; font-weight: bold;">
            PT. INDO-RAMA SYNTHETICS Tbk.<br>
            INDORAMA TEKNOLOGIES COMPLEX
        </div>
    </div>

    <!-- Title -->
    <div class="letter-title">
        SURAT JALAN
    </div>

    <!-- Intro -->
    <div class="intro-text">
        Atas nama pimpinan PT. Indo-Rama Synthetics Tbk., Divisi IRT Complex memberikan keterangan kepada:
    </div>

    <!-- Form Fields -->
    <table class="fields-table">
        <tr>
            <td class="label">Nama</td>
            <td class="colon">:</td>
            <td class="value"><?= htmlspecialchars($permit->full_name) ?></td>
        </tr>
        <tr>
            <td class="label">No. Register</td>
            <td class="colon">:</td>
            <td class="value"><?= htmlspecialchars($permit->employee_id) ?></td>
        </tr>
        <tr>
            <td class="label">Dept/Group</td>
            <td class="colon">:</td>
            <td class="value"><?= htmlspecialchars($permit->departement_name ? $permit->departement_name : '-') ?></td>
        </tr>
        <tr>
            <td class="label">Daerah Tujuan</td>
            <td class="colon">:</td>
            <td class="value"><?= htmlspecialchars($permit->destination_area ? $permit->destination_area : '___________________________') ?></td>
        </tr>
        <tr>
            <td class="label">Berangkat tanggal</td>
            <td class="colon">:</td>
            <td class="value"><?= date('d - m - Y', strtotime($permit->start_date)) ?></td>
        </tr>
        <tr>
            <td class="label">Kembali tanggal</td>
            <td class="colon">:</td>
            <td class="value"><?= date('d - m - Y', strtotime($permit->end_date)) ?></td>
        </tr>
        <tr>
            <td class="label">Alasan Meninggalkan Mess</td>
            <td class="colon">:</td>
            <td class="value"><?= htmlspecialchars($permit->leave_reason ? $permit->leave_reason : '___________________________') ?></td>
        </tr>
    </table>

    <!-- Outro -->
    <div class="outro-text">
        Demikian surat jalan ini kami buat dan kepada pihak-pihak yang berkepentingan agar maklum dan dapat membantu kelancarannya.
    </div>

    <!-- Signatures -->
    <div class="signatures-grid">
        <div class="sig-block">
            <span>Mengetahui</span>
            <strong>Personalia</strong>
            <div class="sig-space">
                <?php if ($permit->is_approval == 1): ?>
                    <!-- Blue circular corporate stamp overlay -->
                    <div class="stamp-overlay">
                        <span>DIVISI IRT</span>
                    </div>
                    <img src="<?= base_url('assets/img/ttdpersonalia.png') ?>" alt="TTD Personalia" class="sign-img">
                <?php endif; ?>
            </div>
            <span>( __________________ )</span>
        </div>
        
        <div class="sig-block">
            <span>Mengetahui</span>
            <strong>Kepala Mess</strong>
            <div class="sig-space">
                <?php if ($permit->is_verification == 1): ?>
                    <span style="font-family: 'Cursive', sans-serif; font-size: 15px; font-weight: bold; color: navy;">Ida Widayati</span>
                <?php endif; ?>
            </div>
            <span>( <u>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Ida W &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</u> )</span>
        </div>
        
        <div class="sig-block">
            <span>Campaka, <?= date('d / m / Y', strtotime($permit->created_at)) ?></span>
            <strong>Karyawan Mess</strong>
            <div class="sig-space">
                <!-- Blank for physical or printable text -->
            </div>
            <span>( <u><?= htmlspecialchars($permit->full_name) ?></u> )</span>
        </div>
    </div>

    <!-- Bottom Parent Confirmation Table -->
    <div class="confirmation-box">
        <div class="confirmation-title">
            Mohon kepada pihak yang dituju untuk memberi keterangan kembali :
        </div>
        <table class="confirmation-table">
            <tr>
                <td>
                    Nama yang dituju : <span><?= htmlspecialchars($permit->parent_name ? $permit->parent_name : '-') ?></span>
                </td>
                <td>
                    Jam dan Tanggal Kembali : 
                    <span>
                        <?php if ($permit->is_present == 1 && $permit->actual_return_time): ?>
                            <?= date('H:i, d-m-Y', strtotime($permit->actual_return_time)) ?>
                        <?php else: ?>
                            -
                        <?php endif; ?>
                    </span>
                </td>
            </tr>
            <tr>
                <td>
                    Status dengan pekerja : <span><?= htmlspecialchars($permit->parent_relation ? $permit->parent_relation : '-') ?></span>
                </td>
                <td>
                    Tanda Tangan yang dituju : <br>
                    <div style="height: 45px; display: flex; align-items: center; justify-content: center; overflow: hidden; margin-top: 5px;">
                        <?php if ($permit->path_sign_parent): ?>
                            <img src="<?= base_url($permit->path_sign_parent) ?>" alt="TTD Wali" style="max-height: 40px; object-fit: contain;">
                        <?php endif; ?>
                    </div>
                </td>
            </tr>
        </table>
    </div>

    <!-- Company footer details -->
    <div class="footer-company">
        <span>PT. Indorama Teknologies Complex</span>
        <span>Campaka - Purwakarta</span>
        <span>Telp. 0264 - 210213</span>
    </div>

    <div class="print-btn-container">
        <button class="print-btn" onclick="window.print()"><i class="fas fa-print"></i> Cetak Surat Jalan</button>
    </div>

</body>
</html>
