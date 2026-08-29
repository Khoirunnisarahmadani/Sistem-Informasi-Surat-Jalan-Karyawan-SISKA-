<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Laporan Surat Jalan SISKA</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            color: #000;
            padding: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
        }
        .header h2 {
            margin: 0;
            font-size: 20px;
            text-transform: uppercase;
        }
        .header p {
            margin: 5px 0 0 0;
            font-size: 12px;
            color: #555;
        }
        .title {
            text-align: center;
            font-weight: bold;
            font-size: 16px;
            margin-bottom: 20px;
            text-decoration: underline;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
            margin-bottom: 30px;
        }
        th, td {
            border: 1px solid #000;
            padding: 8px 10px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
            font-weight: bold;
            text-transform: uppercase;
        }
        .footer-sig {
            margin-top: 50px;
            display: flex;
            justify-content: flex-end;
            font-size: 13px;
        }
        .sig-block {
            text-align: center;
            width: 200px;
        }
        .sig-space {
            height: 70px;
        }
        @media print {
            .no-print {
                display: none;
            }
        }
        .print-btn-container {
            text-align: center;
            margin-bottom: 20px;
        }
        .print-btn {
            background-color: #000080;
            color: #fff;
            padding: 8px 20px;
            border: none;
            border-radius: 4px;
            font-weight: bold;
            cursor: pointer;
        }
    </style>
</head>
<body>

    <div class="print-btn-container no-print">
        <button class="print-btn" onclick="window.print()">Cetak Laporan</button>
    </div>

    <div class="header">
        <h2>PT. Indo-Rama Synthetics Tbk.</h2>
        <p>Divisi IRT Complex, Campaka - Purwakarta, Jawa Barat | Telp. 0264 - 210213</p>
    </div>

    <div class="title">
        LAPORAN REKAPITULASI SURAT JALAN KARYAWAN MESS
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 40px; text-align: center;">No</th>
                <th>No. Register</th>
                <th>Nama Karyawan</th>
                <th>Departemen</th>
                <th>Tujuan</th>
                <th>Alasan Keluar</th>
                <th>Tanggal Berangkat</th>
                <th>Tanggal Kembali</th>
                <th>Ttd Wali</th>
                <th>Kehadiran</th>
            </tr>
        </thead>
        <tbody>
            <?php $i = 1; foreach ($permits as $row): ?>
                <tr>
                    <td style="text-align: center;"><?= $i++ ?></td>
                    <td><?= htmlspecialchars($row->employee_id) ?></td>
                    <td><strong><?= htmlspecialchars($row->full_name) ?></strong></td>
                    <td><?= htmlspecialchars($row->departement_name ? $row->departement_name : '-') ?></td>
                    <td><?= htmlspecialchars($row->destination_area) ?></td>
                    <td><?= htmlspecialchars($row->leave_reason) ?></td>
                    <td><?= date('d-M-Y', strtotime($row->start_date)) ?></td>
                    <td><?= date('d-M-Y', strtotime($row->end_date)) ?></td>
                    <td><?= $row->path_sign_parent ? 'Sudah' : 'Belum' ?></td>
                    <td>
                        <?php if ($row->is_present == 1): ?>
                            <strong>Tiba di Mess</strong><br>
                            <small style="font-size: 9px; color: #555;"><?= date('d-M H:i', strtotime($row->actual_return_time)) ?></small>
                        <?php else: ?>
                            Belum Kembali
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="footer-sig">
        <div class="sig-block">
            Campaka, <?= date('d F Y') ?><br>
            <strong>Mengetahui,</strong>
            <p>Personalia Divisi IRT</p>
            <div class="sig-space"></div>
            ( _____________________ )
        </div>
    </div>

</body>
</html>
