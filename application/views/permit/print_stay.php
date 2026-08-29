<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Surat Permohonan Menginap - SIKAF</title>
    <style>
        body {
            font-family: 'Times New Roman', Times, serif;
            color: #000;
            background-color: #fff;
            padding: 40px;
            max-width: 800px;
            margin: 0 auto;
            line-height: 1.6;
        }
        .header-date {
            text-align: right;
            margin-bottom: 30px;
            font-size: 16px;
        }
        .letter-to {
            margin-bottom: 40px;
            font-size: 16px;
        }
        .letter-subject {
            font-weight: bold;
            margin-bottom: 30px;
            font-size: 16px;
        }
        .intro-text {
            margin-bottom: 20px;
            font-size: 16px;
        }
        .details-table {
            width: 100%;
            margin-bottom: 30px;
            font-size: 16px;
            border-collapse: collapse;
        }
        .details-table td {
            padding: 4px 0;
            vertical-align: top;
        }
        .details-table td.label {
            width: 150px;
        }
        .details-table td.colon {
            width: 20px;
            text-align: center;
        }
        .body-text {
            text-indent: 40px;
            text-align: justify;
            margin-bottom: 20px;
            font-size: 16px;
        }
        .footer-text {
            text-align: justify;
            margin-bottom: 50px;
            font-size: 16px;
        }
        .signatures-container {
            display: flex;
            justify-content: space-between;
            margin-bottom: 50px;
            font-size: 16px;
        }
        .signature-col {
            text-align: center;
            width: 200px;
        }
        .signature-space {
            height: 80px;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .sign-img {
            max-height: 70px;
            max-width: 150px;
            object-fit: contain;
        }
        .knowing-container {
            display: flex;
            justify-content: center;
            font-size: 16px;
            margin-top: 30px;
        }
        .print-btn-container {
            text-align: center;
            margin-top: 50px;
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
                padding: 20px;
            }
        }
    </style>
</head>
<body>

    <div class="header-date">
        Campaka, ___________________ 2026
    </div>

    <div class="letter-subject">
        Hal : Permohonan Menginap
    </div>

    <div class="letter-to">
        Kepada Yth,<br>
        <strong>Departemen Personalia</strong><br>
        PT. Indorama Teknologi Complex<br>
        Campaka - Purwakarta
    </div>

    <div class="intro-text">
        Yang bertanda tangan di bawah ini :
    </div>

    <table class="details-table">
        <tr>
            <td class="label">Nama</td>
            <td class="colon">:</td>
            <td class="value"><strong><?= htmlspecialchars($permit->full_name) ?></strong></td>
        </tr>
        <tr>
            <td class="label">No. Reg</td>
            <td class="colon">:</td>
            <td class="value"><?= htmlspecialchars($permit->employee_id) ?></td>
        </tr>
        <tr>
            <td class="label">Dept. / Group</td>
            <td class="colon">:</td>
            <td class="value"><?= htmlspecialchars($permit->departement_name ? $permit->departement_name : '-') ?></td>
        </tr>
        <tr>
            <td class="label">Hari Libur</td>
            <td class="colon">:</td>
            <td class="value"><?= htmlspecialchars($permit->holiday_info) ?></td>
        </tr>
    </table>

    <div class="body-text">
        Dengan ini mengajukan permohonan menginap selama ( <strong><?= $permit->stay_duration ?></strong> ) hari, terhitung dari tanggal <strong><?= date('d-m-Y', strtotime($permit->start_date)) ?></strong> sampai tanggal <strong><?= date('d-m-Y', strtotime($permit->end_date)) ?></strong>.
    </div>

    <div class="body-text">
        Selama menginap saya berada di <strong><?= htmlspecialchars($permit->stay_address) ?></strong>.
    </div>

    <div class="footer-text">
        Demikian permohonan menginap ini saya buat untuk dapat dipertimbangkan sebagaimana mestinya.
    </div>

    <div class="signatures-container">
        <div class="signature-col">
            Menyetujui :<br>
            <strong>Kep. Mess</strong>
            <div class="signature-space">
                <?php if ($permit->is_verification == 1): ?>
                    <span style="font-family: 'Cursive', sans-serif; font-size: 20px; font-weight: bold; color: navy;">Ida Widyastuti</span>
                <?php endif; ?>
            </div>
            ( &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Ida W &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; )
        </div>
        
        <div class="signature-col">
            <br>
            <strong>Hormat Saya,</strong>
            <div class="signature-space">
                <!-- Under normal student projects, name suffices or drawn canvas -->
            </div>
            ( <?= htmlspecialchars($permit->full_name) ?> )
        </div>
    </div>

    <div class="knowing-container">
        <div class="signature-col">
            Mengetahui :<br>
            <strong>Personalia</strong>
            <div class="signature-space">
                <?php if ($permit->is_approval == 1): ?>
                    <img src="<?= base_url('assets/img/ttdpersonalia.png') ?>" alt="TTD Personalia" class="sign-img">
                <?php endif; ?>
            </div>
            ( _____________________ )
        </div>
    </div>

    <div class="print-btn-container">
        <button class="print-btn" onclick="window.print()"><i class="fas fa-print"></i> Cetak Dokumen</button>
    </div>

</body>
</html>
