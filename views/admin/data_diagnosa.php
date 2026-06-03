<?php
// Check admin session
if (!isset($_SESSION['admin_id'])) {
    header('Location: index.php?page=login');
    exit;
}

// Get all diagnosis data with pagination
$page = $_GET['page_num'] ?? 1;
$per_page = 10;
$offset = ($page - 1) * $per_page;

// Get total count
$total = $pdo->query("SELECT COUNT(*) FROM hasil_diagnosa")->fetchColumn();
$total_pages = ceil($total / $per_page);

// Get diagnoses - use correct column names
$stmt = $pdo->prepare("
    SELECT hd.*, p.nama as nama_pasien, p.umur, p.jenis_kelamin, p.keluhan, 
           py.nama as nama_penyakit, py.kode as kode_penyakit
    FROM hasil_diagnosa hd
    JOIN pasien p ON hd.pasien_id = p.id
    LEFT JOIN penyakit py ON hd.penyakit_id = py.id
    ORDER BY hd.created_at DESC
    LIMIT ? OFFSET ?
");
$stmt->bindValue(1, $per_page, PDO::PARAM_INT);
$stmt->bindValue(2, $offset, PDO::PARAM_INT);
$stmt->execute();
$diagnosa = $stmt->fetchAll();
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
                <a href="index.php?page=admin" class="sidebar-link">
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
                <a href="index.php?page=data_diagnosa" class="sidebar-link active">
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
                    <i class="fas fa-file-medical me-2 text-info"></i>
                    Data Diagnosa Pasien
                </h3>
                <div class="text-muted">
                    Total: <strong><?= $total ?></strong> diagnosa
                </div>
            </div>

            <!-- Table -->
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Pasien</th>
                                    <th>Umur</th>
                                    <th>JK</th>
                                    <th>Hasil Diagnosa</th>
                                    <th>Keyakinan</th>
                                    <th>Triase</th>
                                    <th>Tanggal</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($diagnosa as $no => $d): ?>
                                <tr>
                                    <td><?= $offset + $no + 1 ?></td>
                                    <td><?= htmlspecialchars($d['nama_pasien']) ?></td>
                                    <td><?= $d['umur'] ?></td>
                                    <td><?= $d['jenis_kelamin'] === 'Laki-laki' ? 'L' : 'P' ?></td>
                                    <td><?= htmlspecialchars($d['nama_penyakit'] ?? '-') ?></td>
                                    <td>
                                        <div class="progress" style="width: 60px; height: 12px;">
                                            <div class="progress-bar bg-success" role="progressbar" 
                                                 style="width: <?= $d['persentase_keyakinan'] ?? 0 ?>%;">
                                            </div>
                                        </div>
                                        <small><?= round($d['persentase_keyakinan'] ?? 0, 1) ?>%</small>
                                    </td>
                                    <td>
                                        <span class="badge <?= $d['prioritas_triase'] == 'Merah' ? 'bg-danger' : ($d['prioritas_triase'] == 'Kuning' ? 'bg-warning' : 'bg-success') ?>">
                                            <?= $d['prioritas_triase'] ?>
                                        </span>
                                    </td>
                                    <td><?= date('d/m/Y H:i', strtotime($d['created_at'])) ?></td>
                                    <td>
                                        <button class="btn btn-sm btn-outline-info" data-bs-toggle="modal" 
                                                data-bs-target="#detailModal<?= $d['id'] ?>">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Pagination -->
            <?php if($total_pages > 1): ?>
            <nav class="mt-4">
                <ul class="pagination justify-content-center">
                    <?php for($i = 1; $i <= $total_pages; $i++): ?>
                    <li class="page-item <?= $i == $page ? 'active' : '' ?>">
                        <a class="page-link" href="index.php?page=data_diagnosa&page_num=<?= $i ?>"><?= $i ?></a>
                    </li>
                    <?php endfor; ?>
                </ul>
            </nav>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Detail Modals -->
<?php foreach($diagnosa as $d): ?>
<div class="modal fade" id="detailModal<?= $d['id'] ?>" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Detail Diagnosa</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6 class="fw-bold">Data Pasien</h6>
                        <table class="table table-sm">
                            <tr><td>Nama</td><td>: <?= htmlspecialchars($d['nama_pasien']) ?></td></tr>
                            <tr><td>Umur</td><td>: <?= $d['umur'] ?> tahun</td></tr>
                            <tr><td>Jenis Kelamin</td><td>: <?= $d['jenis_kelamin'] ?></td></tr>
<tr><td>Keluhan Utama</td><td>: <?= htmlspecialchars($d['keluhan'] ?? '-') ?></td></tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <h6 class="fw-bold">Hasil Diagnosa</h6>
                        <table class="table table-sm">
                            <tr><td>Penyakit</td><td>: <?= htmlspecialchars($d['nama_penyakit'] ?? '-') ?></td></tr>
                            <tr><td>Persentase</td><td>: <?= round($d['persentase_keyakinan'] ?? 0, 1) ?>%</td></tr>
                            <tr><td>Triase</td><td>: <?= $d['prioritas_triase'] ?></td></tr>
                            <tr><td>Tanggal</td><td>: <?= date('d/m/Y H:i', strtotime($d['created_at'])) ?></td></tr>
                        </table>
                    </div>
                </div>
                <div class="mt-3">
                    <h6 class="fw-bold">Saran Tindakan</h6>
                    <p class="mb-0"><?= htmlspecialchars($d['saran_tindakan'] ?? '-') ?></p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                <button type="button" class="btn btn-primary" onclick="window.print()">
                    <i class="fas fa-print me-2"></i>Cetak
                </button>
            </div>
        </div>
    </div>
</div>
<?php endforeach; ?>
