<div class="stats-grid">
    <!-- Stat Card 1 -->
    <div class="stat-card">
        <div class="stat-info">
            <h5>Pengajuan Bulan Ini</h5>
            <h2><?= $permits_this_month ?></h2>
        </div>
        <div class="stat-icon primary">
            <i class="fas fa-file-alt"></i>
        </div>
    </div>
    
    <!-- Stat Card 2 -->
    <div class="stat-card">
        <div class="stat-info">
            <h5>Surat Jalan Diapprove</h5>
            <h2><?= $approved_permits ?></h2>
        </div>
        <div class="stat-icon secondary">
            <i class="fas fa-file-signature"></i>
        </div>
    </div>
    
    <!-- Stat Card 3 (Info Kamar/Mess) -->
    <div class="stat-card">
        <div class="stat-info">
            <h5>Lokasi Terintegrasi</h5>
            <h2>PT. Indorama</h2>
        </div>
        <div class="stat-icon accent">
            <i class="fas fa-map-marker-alt"></i>
        </div>
    </div>
</div>

<!-- Charts Section -->
<div class="charts-grid" style="grid-template-columns: 1fr;">
    <!-- Chart 1: Mudik Karyawan -->
    <div class="dashboard-card">
        <div class="card-header-premium">
            <h4><i class="fas fa-bus text-primary"></i> Grafik Karyawan Mudik / Pulang Perbulan</h4>
            <span class="badge badge-primary"><?= date('Y') ?></span>
        </div>
        <div class="card-body-premium">
            <canvas id="mudikChart" height="280"></canvas>
        </div>
    </div>
</div>


<!-- Chart JS Scripting -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    // Fetch chart data via AJAX
    $.ajax({
        url: '<?= base_url("dashboard/get_charts_data") ?>',
        type: 'GET',
        dataType: 'json',
        success: function(response) {
            if (response.status === 'success') {
                renderCharts(response.mudik);
            }
        }
    });

    function renderCharts(mudikData) {
        const months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agt', 'Sep', 'Okt', 'Nov', 'Des'];

        // Mudik Chart
        const ctxMudik = document.getElementById('mudikChart').getContext('2d');
        new Chart(ctxMudik, {
            type: 'bar',
            data: {
                labels: months,
                datasets: [{
                    label: 'Jumlah Karyawan Mudik',
                    data: mudikData,
                    backgroundColor: 'rgba(0, 0, 128, 0.85)',
                    borderColor: '#000080',
                    borderWidth: 1,
                    borderRadius: 6,
                    hoverBackgroundColor: 'rgba(255, 0, 0, 0.85)'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { stepSize: 1 }
                    }
                }
            }
        });
    }
});
</script>
