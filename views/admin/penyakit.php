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
            $kode_penyakit = $_POST['kode_penyakit'] ?? '';
            $nama_penyakit = $_POST['nama_penyakit'] ?? '';
            $deskripsi = $_POST['deskripsi'] ?? '';
            $solusi = $_POST['solusi'] ?? '';
            $tingkat_kegawatan = $_POST['tingkat_kegawatan'] ?? 'Sedang';
            
            if (empty($kode_penyakit) || empty($nama_penyakit)) {
                $message = 'Kode dan nama penyakit harus diisi!';
                $message_type = 'danger';
            } else {
                try {
                    $stmt = $pdo->prepare("INSERT INTO penyakit (kode, nama, deskripsi, solusi, tingkat_kegawatan) VALUES (?, ?, ?, ?, ?)");
                    $stmt->execute([$kode_penyakit, $nama_penyakit, $deskripsi, $solusi, $tingkat_kegawatan]);
                    $message = 'Penyakit berhasil ditambahkan!';
                    $message_type = 'success';
                } catch (PDOException $e) {
                    $message = 'Gagal menambahkan penyakit. Kode mungkin sudah ada!';
                    $message_type = 'danger';
                }
            }
        } elseif ($_POST['action'] === 'edit') {
            $id = $_POST['id'] ?? 0;
            $kode_penyakit = $_POST['kode_penyakit'] ?? '';
            $nama_penyakit = $_POST['nama_penyakit'] ?? '';
            $deskripsi = $_POST['deskripsi'] ?? '';
            $solusi = $_POST['solusi'] ?? '';
            $tingkat_kegawatan = $_POST['tingkat_kegawatan'] ?? 'Sedang';
            
            $stmt = $pdo->prepare("UPDATE penyakit SET kode = ?, nama = ?, deskripsi = ?, solusi = ?, tingkat_kegawatan = ? WHERE id = ?");
            $stmt->execute([$kode_penyakit, $nama_penyakit, $deskripsi, $solusi, $tingkat_kegawatan, $id]);
            $message = 'Penyakit berhasil diperbarui!';
            $message_type = 'success';
        } elseif ($_POST['action'] === 'delete') {
            $id = $_POST['id'] ?? 0;
            $stmt = $pdo->prepare("DELETE FROM penyakit WHERE id = ?");
            $stmt->execute([$id]);
            $message = 'Penyakit berhasil dihapus!';
            $message_type = 'success';
        }
    }
}

// Get penyakit data
$stmt = $pdo->query("SELECT * FROM penyakit ORDER BY kode");
$penyakit = $stmt->fetchAll();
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
                <a href="index.php?page=penyakit" class="sidebar-link active">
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
                    <i class="fas fa-virus me-2 text-success"></i>
                    Kelola Penyakit
                </h3>
                <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addModal">
                    <i class="fas fa-plus me-2"></i>
                    Tambah Penyakit
                </button>
            </div>

            <!-- Message -->
            <?php if($message): ?>
            <div class="alert alert-<?= $message_type ?> d-flex align-items-center mb-4">
                <i class="fas fa-<?= $message_type === 'success' ? 'check-circle' : 'exclamation-circle' ?> me-2"></i>
                <?= htmlspecialchars($message) ?>
            </div>
            <?php endif; ?>

            <!-- Table -->
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Kode</th>
                                    <th>Nama Penyakit</th>
                                    <th>Tingkat Kegawatan</th>
                                    <th>Deskripsi</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($penyakit as $no => $p): ?>
                                <tr>
                                    <td><?= $no + 1 ?></td>
                                    <td><span class="badge bg-success"><?= htmlspecialchars($p['kode']) ?></span></td>
                                    <td><?= htmlspecialchars($p['nama']) ?></td>
                                    <td>
                                        <span class="badge <?= $p['tingkat_kegawatan'] == 'Kritis' ? 'bg-danger' : ($p['tingkat_kegawatan'] == 'Tinggi' ? 'bg-warning' : 'bg-info') ?>">
                                            <?= $p['tingkat_kegawatan'] ?>
                                        </span>
                                    </td>
                                    <td><?= substr(htmlspecialchars($p['deskripsi'] ?? ''), 0, 50) ?>...</td>
                                    <td>
                                        <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editModal<?= $p['id'] ?>">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteModal<?= $p['id'] ?>">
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
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Tambah Penyakit</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="action" value="add">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Kode Penyakit</label>
                            <input type="text" class="form-control" name="kode_penyakit" required placeholder="P001">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Tingkat Kegawatan</label>
                            <select class="form-select" name="tingkat_kegawatan">
                                <option value="Rendah">Rendah</option>
                                <option value="Sedang" selected>Sedang</option>
                                <option value="Tinggi">Tinggi</option>
                                <option value="Kritis">Kritis</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Penyakit</label>
                        <input type="text" class="form-control" name="nama_penyakit" required placeholder="Nama penyakit">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Deskripsi</label>
                        <textarea class="form-control" name="deskripsi" rows="3" placeholder="Deskripsi penyakit"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Solusi Penanganan</label>
                        <textarea class="form-control" name="solusi" rows="3" placeholder="Solusi penanganan"></textarea>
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

<!-- Edit & Delete Modals -->
<?php foreach($penyakit as $p): ?>
<div class="modal fade" id="editModal<?= $p['id'] ?>" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Edit Penyakit</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="action" value="edit">
                    <input type="hidden" name="id" value="<?= $p['id'] ?>">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Kode Penyakit</label>
                            <input type="text" class="form-control" name="kode_penyakit" required value="<?= htmlspecialchars($p['kode']) ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Tingkat Kegawatan</label>
                            <select class="form-select" name="tingkat_kegawatan">
                                <option value="Rendah" <?= $p['tingkat_kegawatan'] == 'Rendah' ? 'selected' : '' ?>>Rendah</option>
                                <option value="Sedang" <?= $p['tingkat_kegawatan'] == 'Sedang' ? 'selected' : '' ?>>Sedang</option>
                                <option value="Tinggi" <?= $p['tingkat_kegawatan'] == 'Tinggi' ? 'selected' : '' ?>>Tinggi</option>
                                <option value="Kritis" <?= $p['tingkat_kegawatan'] == 'Kritis' ? 'selected' : '' ?>>Kritis</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Penyakit</label>
                        <input type="text" class="form-control" name="nama_penyakit" required value="<?= htmlspecialchars($p['nama']) ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Deskripsi</label>
                        <textarea class="form-control" name="deskripsi" rows="3"><?= htmlspecialchars($p['deskripsi'] ?? '') ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Solusi Penanganan</label>
                        <textarea class="form-control" name="solusi" rows="3"><?= htmlspecialchars($p['solusi'] ?? '') ?></textarea>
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

<div class="modal fade" id="deleteModal<?= $p['id'] ?>" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Hapus Penyakit</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" value="<?= $p['id'] ?>">
                    <p>Apakah Anda yakin ingin menghapus penyakit <strong><?= htmlspecialchars($p['nama']) ?></strong>?</p>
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
