<?php
// Check admin session
if (!isset($_SESSION['admin_id'])) {
    header('Location: index.php?page=login');
    exit;
}

// Handle CRUD operations
$message = '';
$message_type = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        if ($_POST['action'] === 'add') {
            $penyakit_id = $_POST['penyakit_id'] ?? 0;
            $gejala_ids = $_POST['gejala'] ?? [];
            $nilai_keyakinan = $_POST['nilai_keyakinan'] ?? 0.5;
            
            if (empty($penyakit_id) || empty($gejala_ids)) {
                $message = 'Pilih penyakit dan minimal satu gejala!';
                $message_type = 'danger';
            } else {
                try {
                    foreach ($gejala_ids as $gejala_id) {
                        // Check if relation exists
                        $stmt = $pdo->prepare("SELECT id FROM basis_pengetahuan WHERE penyakit_id = ? AND gejala_id = ?");
                        $stmt->execute([$penyakit_id, $gejala_id]);
                        
                        if (!$stmt->fetch()) {
                            $stmt = $pdo->prepare("INSERT INTO basis_pengetahuan (penyakit_id, gejala_id, nilai_keyakinan) VALUES (?, ?, ?)");
                            $stmt->execute([$penyakit_id, $gejala_id, $nilai_keyakinan]);
                        }
                    }
                    $message = 'Basis pengetahuan berhasil ditambahkan!';
                    $message_type = 'success';
                } catch (PDOException $e) {
                    $message = 'Gagal menambahkan basis pengetahuan!';
                    $message_type = 'danger';
                }
            }
        } elseif ($_POST['action'] === 'delete') {
            $id = $_POST['id'] ?? 0;
            $stmt = $pdo->prepare("DELETE FROM basis_pengetahuan WHERE id = ?");
            $stmt->execute([$id]);
            $message = 'Basis pengetahuan berhasil dihapus!';
            $message_type = 'success';
        }
    }
}

// Get all data - use correct column names
$penyakit = $pdo->query("SELECT * FROM penyakit ORDER BY kode")->fetchAll();
$gejala = $pdo->query("SELECT * FROM gejala ORDER BY kode")->fetchAll();

// Get basis pengetahuan with joined data - use correct column names
$basis_pengetahuan = $pdo->query("
    SELECT bp.*, py.nama as nama_penyakit, g.nama as nama_gejala, g.kode as kode_gejala
    FROM basis_pengetahuan bp
    JOIN penyakit py ON bp.penyakit_id = py.id
    JOIN gejala g ON bp.gejala_id = g.id
    ORDER BY py.nama, g.kode
")->fetchAll();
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
                <a href="index.php?page=basis_pengetahuan" class="sidebar-link active">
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
                    <i class="fas fa-brain me-2 text-warning"></i>
                    Basis Pengetahuan
                </h3>
                <button class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#addModal">
                    <i class="fas fa-plus me-2"></i>
                    Tambah Relasi
                </button>
            </div>

            <!-- Message -->
            <?php if($message): ?>
            <div class="alert alert-<?= $message_type ?> d-flex align-items-center mb-4">
                <i class="fas fa-<?= $message_type === 'success' ? 'check-circle' : 'exclamation-circle' ?> me-2"></i>
                <?= htmlspecialchars($message) ?>
            </div>
            <?php endif; ?>

            <!-- Info Card -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <h6 class="fw-bold mb-3">
                        <i class="fas fa-info-circle me-2 text-info"></i>
                        Petunjuk
                    </h6>
                    <p class="mb-0 text-muted">
                        Hubungkan penyakit dengan gejala yang mungkin muncul. 
                        Nilai keyakinan menunjukkan seberapa kuat gejala tersebut menandakan penyakit tertentu.
                        Nilai 1.0 = sangat pasti, 0.1 = hampir tidak ada.
                    </p>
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
                                    <th>Penyakit</th>
                                    <th>Gejala</th>
                                    <th>Nilai Keyakinan</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($basis_pengetahuan as $no => $bp): ?>
                                <tr>
                                    <td><?= $no + 1 ?></td>
                                    <td><?= htmlspecialchars($bp['nama_penyakit']) ?></td>
                                    <td>
                                        <span class="badge bg-secondary"><?= htmlspecialchars($bp['kode_gejala']) ?></span>
                                        <?= htmlspecialchars($bp['nama_gejala']) ?>
                                    </td>
                                    <td>
                                        <div class="progress" style="width: 100px; height: 15px;">
                                            <div class="progress-bar bg-success" role="progressbar" 
                                                 style="width: <?= $bp['nilai_keyakinan'] * 100 ?>%;">
                                            </div>
                                        </div>
                                        <small><?= $bp['nilai_keyakinan'] ?></small>
                                    </td>
                                    <td>
                                        <button class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" 
                                                data-bs-target="#deleteModal<?= $bp['id'] ?>">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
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

<!-- Add Modal -->
<div class="modal fade" id="addModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Tambah Basis Pengetahuan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="action" value="add">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Pilih Penyakit</label>
                        <select class="form-select" name="penyakit_id" required>
                            <option value="">-- Pilih Penyakit --</option>
                            <?php foreach($penyakit as $p): ?>
                            <option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['kode'] . ' - ' . $p['nama']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Pilih Gejala</label>
                        <div class="border rounded p-3" style="max-height: 200px; overflow-y: auto;">
                            <?php foreach($gejala as $g): ?>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="gejala[]" 
                                       value="<?= $g['id'] ?>" id="gejala<?= $g['id'] ?>">
                                <label class="form-check-label" for="gejala<?= $g['id'] ?>">
                                    <?= htmlspecialchars($g['kode'] . ' - ' . $g['nama']) ?>
                                </label>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nilai Keyakinan</label>
                        <input type="number" class="form-control" name="nilai_keyakinan" step="0.1" min="0" max="1" value="0.5">
                        <small class="text-muted">0.1 - 1.0 (semakin tinggi semakin pasti)</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Delete Modals -->
<?php foreach($basis_pengetahuan as $bp): ?>
<div class="modal fade" id="deleteModal<?= $bp['id'] ?>" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Hapus Relasi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" value="<?= $bp['id'] ?>">
                    <p>Hapus relasi antara:</p>
                    <p><strong><?= htmlspecialchars($bp['nama_penyakit']) ?></strong> dengan <strong><?= htmlspecialchars($bp['nama_gejala']) ?></strong>?</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">Hapus</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endforeach; ?>
