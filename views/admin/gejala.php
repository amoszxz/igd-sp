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
            $kode_gejala = $_POST['kode_gejala'] ?? '';
            $nama_gejala = $_POST['nama_gejala'] ?? '';
            $bobot = $_POST['bobot'] ?? 1.0;
            
            if (empty($kode_gejala) || empty($nama_gejala)) {
                $message = 'Kode dan nama gejala harus diisi!';
                $message_type = 'danger';
            } else {
                try {
                    $stmt = $pdo->prepare("INSERT INTO gejala (kode, nama, bobot) VALUES (?, ?, ?)");
                    $stmt->execute([$kode_gejala, $nama_gejala, $bobot]);
                    $message = 'Gejala berhasil ditambahkan!';
                    $message_type = 'success';
                } catch (PDOException $e) {
                    $message = 'Gagal menambahkan gejala. Kode mungkin sudah ada!';
                    $message_type = 'danger';
                }
            }
        } elseif ($_POST['action'] === 'edit') {
            $id = $_POST['id'] ?? 0;
            $kode_gejala = $_POST['kode_gejala'] ?? '';
            $nama_gejala = $_POST['nama_gejala'] ?? '';
            $bobot = $_POST['bobot'] ?? 1.0;
            
            $stmt = $pdo->prepare("UPDATE gejala SET kode = ?, nama = ?, bobot = ? WHERE id = ?");
            $stmt->execute([$kode_gejala, $nama_gejala, $bobot, $id]);
            $message = 'Gejala berhasil diperbarui!';
            $message_type = 'success';
        } elseif ($_POST['action'] === 'delete') {
            $id = $_POST['id'] ?? 0;
            $stmt = $pdo->prepare("DELETE FROM gejala WHERE id = ?");
            $stmt->execute([$id]);
            $message = 'Gejala berhasil dihapus!';
            $message_type = 'success';
        }
    }
}

// Get search query
$search = $_GET['search'] ?? '';

// Get gejala data
if ($search) {
    $stmt = $pdo->prepare("SELECT * FROM gejala WHERE kode LIKE ? OR nama LIKE ? ORDER BY kode");
    $stmt->execute(["%$search%", "%$search%"]);
} else {
    $stmt = $pdo->query("SELECT * FROM gejala ORDER BY kode");
}
$gejala = $stmt->fetchAll();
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
                <a href="index.php?page=gejala" class="sidebar-link active">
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
                    <i class="fas fa-list-alt me-2 text-primary"></i>
                    Kelola Gejala
                </h3>
            </div>

            <!-- Message -->
            <?php if($message): ?>
            <div class="alert alert-<?= $message_type ?> d-flex align-items-center mb-4">
                <i class="fas fa-<?= $message_type === 'success' ? 'check-circle' : 'exclamation-circle' ?> me-2"></i>
                <?= htmlspecialchars($message) ?>
            </div>
            <?php endif; ?>

            <!-- Search & Add -->
            <div class="row mb-4">
                <div class="col-md-8">
                    <form method="GET" class="d-flex">
                        <input type="hidden" name="page" value="gejala">
                        <input type="text" class="form-control me-2" name="search" placeholder="Cari gejala..." value="<?= htmlspecialchars($search) ?>">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-search"></i>
                        </button>
                        <?php if($search): ?>
                        <a href="index.php?page=gejala" class="btn btn-outline-secondary ms-2">
                            <i class="fas fa-times"></i>
                        </a>
                        <?php endif; ?>
                    </form>
                </div>
                <div class="col-md-4 text-end">
                    <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addModal">
                        <i class="fas fa-plus me-2"></i>
                        Tambah Gejala
                    </button>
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
                                    <th>Kode Gejala</th>
                                    <th>Nama Gejala</th>
                                    <th>Bobot</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($gejala as $no => $g): ?>
                                <tr>
                                    <td><?= $no + 1 ?></td>
                                    <td><span class="badge bg-primary"><?= htmlspecialchars($g['kode']) ?></span></td>
                                    <td><?= htmlspecialchars($g['nama']) ?></td>
                                    <td><?= $g['bobot'] ?></td>
                                    <td>
                                        <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editModal<?= $g['id'] ?>">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteModal<?= $g['id'] ?>">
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
                <h5 class="modal-title fw-bold">Tambah Gejala</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="action" value="add">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Kode Gejala</label>
                        <input type="text" class="form-control" name="kode_gejala" required placeholder="G001">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Gejala</label>
                        <input type="text" class="form-control" name="nama_gejala" required placeholder="Masukkan nama gejala">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Bobot</label>
                        <input type="number" class="form-control" name="bobot" step="0.1" min="0.1" max="1" value="1.0">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit & Delete Modals (per-row) -->
<?php foreach($gejala as $g): ?>
<div class="modal fade" id="editModal<?= $g['id'] ?>" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Edit Gejala</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="action" value="edit">
                    <input type="hidden" name="id" value="<?= $g['id'] ?>">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Kode Gejala</label>
                        <input type="text" class="form-control" name="kode_gejala" required value="<?= htmlspecialchars($g['kode']) ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Gejala</label>
                        <input type="text" class="form-control" name="nama_gejala" required value="<?= htmlspecialchars($g['nama']) ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Bobot</label>
                        <input type="number" class="form-control" name="bobot" step="0.1" min="0.1" max="1" value="<?= $g['bobot'] ?>">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="deleteModal<?= $g['id'] ?>" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Hapus Gejala</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" value="<?= $g['id'] ?>">
                    <p>Apakah Anda yakin ingin menghapus gejala <strong><?= htmlspecialchars($g['nama']) ?></strong>?</p>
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
