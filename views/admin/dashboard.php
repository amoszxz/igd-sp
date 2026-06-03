<?php
// Check admin session
if (!isset($_SESSION['admin_id'])) {
    header('Location: index.php?page=login');
    exit;
}

// Get statistics
$total_pasien = $pdo->query("SELECT COUNT(*) FROM pasien")->fetchColumn();
$total_diagnosa = $pdo->query("SELECT COUNT(*) FROM hasil_diagnosa")->fetchColumn();
$total_gejala = $pdo->query("SELECT COUNT(*) FROM gejala")->fetchColumn();
$total_penyakit = $pdo->query("SELECT COUNT(*) FROM penyakit")->fetchColumn();
$total_admin = $pdo->query("SELECT COUNT(*) FROM admin")->fetchColumn();

// Get recent diagnoses - use correct column names
$recent_diagnosa = $pdo->query("
    SELECT hd.*, p.nama as nama_pasien, py.nama as nama_penyakit 
    FROM hasil_diagnosa hd
    JOIN pasien p ON hd.pasien_id = p.id
    LEFT JOIN penyakit py ON hd.penyakit_id = py.id
    ORDER BY hd.created_at DESC
    LIMIT 5
")->fetchAll();

// Get diagnoses per month for chart
$monthly_diagnosa = $pdo->query("
    SELECT DATE_FORMAT(created_at, '%Y-%m') as bulan, COUNT(*) as jumlah
    FROM hasil_diagnosa
    GROUP BY DATE_FORMAT(created_at, '%Y-%m')
    ORDER BY bulan DESC
    LIMIT 6
")->fetchAll();
$monthly_diagnosa = array_reverse($monthly_diagnosa);
?>

<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-3 col-lg-2 sidebar p-0">
            <div class="p-3 text-white">
                <h5 class="mb-0 fw-bold">
                    <i class="fas fa-hospital-user me-2"></i>
                    Admin IGD
                </h5>
                <small><?= htmlspecialchars($_SESSION['admin_nama']) ?></small>
            </div>
            <hr class="text-white">
            <div class="p-2">
                <a href="index.php?page=admin" class="sidebar-link active">
                    <i class="fas fa-tachometer-alt me-2"></i>
                    Dashboard
                </a>
                <a href="index.php?page=gejala" class="sidebar-link">
                    <i class="fas fa-list-alt me-2"></i>
                    Kelola Gejala
                </a>
<a href="index.php?page=penyakit" class="sidebar-link">
                    <i class="fas fa-virus me-2"></i>
                    Kelola Penyakit
                </a>
                <a href="index.php?page=basis_pengetahuan" class="sidebar-link">
                    <i class="fas fa-brain me-2"></i>
                    Basis Pengetahuan
                </a>
                <a href="index.php?page=data_diagnosa" class="sidebar-link">
                    <i class="fas fa-file-medical me-2"></i>
                    Data Diagnosa
                </a>
                <a href="index.php?page=kelola_admin" class="sidebar-link">
                    <i class="fas fa-users me-2"></i>
                    Kelola Admin
                </a>
                <hr class="text-white">
                <a href="index.php?page=logout" class="sidebar-link">
                    <i class="fas fa-sign-out-alt me-2"></i>
                    Logout
                </a>
            </div>
        </div>

        <!-- Main Content -->
        <div class="col-md-9 col-lg-10 p-4">
            <!-- Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3 class="fw-bold mb-0">
                    <i class="fas fa-tachometer-alt me-2 text-primary"></i>
                    Dashboard
                </h3>
                <button class="btn btn-outline-dark" onclick="toggleDarkMode()">
                    <i class="fas fa-moon"></i>
                </button>
            </div>

            <!-- Stats Cards -->
            <div class="row mb-4">
                <div class="col-md-4 mb-3">
                    <div class="stat-card">
                        <div class="d-flex align-items-center">
                            <div class="stat-icon bg-primary bg-opacity-10 text-primary me-3">
                                <i class="fas fa-users"></i>
                            </div>
                            <div>
                                <h4 class="mb-0 fw-bold"><?= $total_pasien ?></h4>
                                <small class="text-muted">Total Pasien</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="stat-card">
                        <div class="d-flex align-items-center">
                            <div class="stat-icon bg-success bg-opacity-10 text-success me-3">
                                <i class="fas fa-file-medical-alt"></i>
                            </div>
                            <div>
                                <h4 class="mb-0 fw-bold"><?= $total_diagnosa ?></h4>
                                <small class="text-muted">Total Diagnosa</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="stat-card">
                        <div class="d-flex align-items-center">
                            <div class="stat-icon bg-warning bg-opacity-10 text-warning me-3">
                                <i class="fas fa-list-alt"></i>
                            </div>
                            <div>
                                <h4 class="mb-0 fw-bold"><?= $total_gejala ?></h4>
                                <small class="text-muted">Total Gejala</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="stat-card">
                        <div class="d-flex align-items-center">
<div class="stat-icon bg-danger bg-opacity-10 text-danger me-3">
                                <i class="fas fa-virus"></i>
                            </div>
                            <div>
                                <h4 class="mb-0 fw-bold"><?= $total_penyakit ?></h4>
                                <small class="text-muted">Total Penyakit</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="stat-card">
                        <div class="d-flex align-items-center">
                            <div class="stat-icon bg-info bg-opacity-10 text-info me-3">
                                <i class="fas fa-user-md"></i>
                            </div>
                            <div>
                                <h4 class="mb-0 fw-bold"><?= $total_admin ?></h4>
                                <small class="text-muted">Total Admin</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Chart & Recent -->
            <div class="row mb-4">
                <!-- Chart -->
                <div class="col-md-8 mb-4">
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white py-3">
                            <h5 class="mb-0 fw-bold">
                                <i class="fas fa-chart-line me-2 text-primary"></i>
                                Grafik Jumlah Diagnosa per Bulan
                            </h5>
                        </div>
                        <div class="card-body">
                            <canvas id="diagnosaChart"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Quick Links -->
                <div class="col-md-4 mb-4">
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white py-3">
                            <h5 class="mb-0 fw-bold">
                                <i class="fas fa-bolt me-2 text-primary"></i>
                                Menu Cepat
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="d-grid gap-2">
                                <a href="index.php?page=gejala" class="btn btn-outline-primary">
                                    <i class="fas fa-plus me-2"></i>
                                    Tambah Gejala
                                </a>
                                <a href="index.php?page=penyakit" class="btn btn-outline-success">
                                    <i class="fas fa-plus me-2"></i>
                                    Tambah Penyakit
                                </a>
                                <a href="index.php?page=basis_pengetahuan" class="btn btn-outline-warning">
                                    <i class="fas fa-link me-2"></i>
                                    Basis Pengetahuan
                                </a>
                                <a href="index.php?page=data_diagnosa" class="btn btn-outline-info">
                                    <i class="fas fa-list me-2"></i>
                                    Lihat Semua Diagnosa
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Diagnoses -->
            <div class="row">
                <div class="col-12">
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white py-3">
                            <h5 class="mb-0 fw-bold">
                                <i class="fas fa-history me-2 text-primary"></i>
                                Diagnosa Terbaru
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Nama Pasien</th>
                                            <th>Hasil Diagnosa</th>
                                            <th>Persentase</th>
                                            <th>Triase</th>
                                            <th>Tanggal</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach($recent_diagnosa as $no => $d): ?>
                                        <tr>
                                            <td><?= $no + 1 ?></td>
                                            <td><?= htmlspecialchars($d['nama_pasien']) ?></td>
                                            <td><?= htmlspecialchars($d['nama_penyakit'] ?? '-') ?></td>
                                            <td><?= round($d['persentase_keyakinan'], 1) ?>%</td>
                                            <td>
                                                <span class="badge <?= $d['prioritas_triase'] == 'Merah' ? 'bg-danger' : ($d['prioritas_triase'] == 'Kuning' ? 'bg-warning' : 'bg-success') ?>">
                                                    <?= $d['prioritas_triase'] ?>
                                                </span>
                                            </td>
                                            <td><?= date('d/m/Y H:i', strtotime($d['created_at'])) ?></td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Chart configuration
    const ctx = document.getElementById('diagnosaChart').getContext('2d');
    const chart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: <?= json_encode(array_column($monthly_diagnosa, 'bulan')) ?>,
            datasets: [{
                label: 'Jumlah Diagnosa',
                data: <?= json_encode(array_column($monthly_diagnosa, 'jumlah')) ?>,
                borderColor: '#0d6efd',
                backgroundColor: 'rgba(13, 110, 253, 0.1)',
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
</script>
