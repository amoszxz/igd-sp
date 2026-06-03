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
            $nama_lengkap = $_POST['nama_lengkap'] ?? '';
            $username = $_POST['username'] ?? '';
            $password = $_POST['password'] ?? '';
            
            if (empty($nama_lengkap) || empty($username) || empty($password)) {
                $message = 'Semua field harus diisi!';
                $message_type = 'danger';
            } else {
                try {
                    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
$stmt = $pdo->prepare("INSERT INTO admin (nama_lengkah, username, password) VALUES (?, ?, ?)");
                    $stmt->execute([$nama_lengkap, $username, $hashed_password]);
                    $message = 'Admin berhasil ditambahkan!';
                    $message_type = 'success';
                } catch (PDOException $e) {
                    $message = 'Gagal menambahkan admin. Username mungkin sudah ada!';
                    $message_type = 'danger';
                }
            }
        } elseif ($_POST['action'] === 'delete') {
            $id = $_POST['id'] ?? 0;
            
            // Prevent self-delete
            if ($id == $_SESSION['admin_id']) {
                $message = 'Anda tidak dapat menghapus akun sendiri!';
                $message_type = 'warning';
            } else {
                $stmt = $pdo->prepare("DELETE FROM admin WHERE id = ?");
                $stmt->execute([$id]);
                $message = 'Admin berhasil dihapus!';
                $message_type = 'success';
            }
        }
    }
}

// Get all admins
$stmt = $pdo->query("SELECT * FROM admin ORDER BY created_at DESC");
$admins = $stmt->fetchAll();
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
                <a href="index.php?page=data_diagnosa" class="sidebar-link">
                    <i class="fas fa-file-medical me-2"></i>
                    Data Diagnosa
                </a>
                <a href="index.php?page=kelola_admin" class="sidebar-link active">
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
                    <i class="fas fa-users me-2 text-info"></i>
                    Kelola Admin
                </h3>
                <button class="btn btn-info" data-bs-toggle="modal" data-bs-target="#addModal">
                    <i class="fas fa-plus me-2"></i>
                    Tambah Admin
                </button>
            </div>

            <!-- Message -->
            <?php if($message): ?>
            <div class="alert alert-<?= $message_type ?> d-flex align-items-center mb-4">
                <i class="fas fa-<?= $message_type === 'success' ? 'check-circle' : 'exclamation-circle' ?> me-2"></i>
                <?= htmlspecialchars($message) ?>
            </div>
            <?php endif; ?>

            <!-- Stats -->
            <div class="row mb-4">
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body text-center">
                            <h2 class="mb-0 fw-bold text-primary"><?= count($admins) ?></h2>
                            <small class="text-muted">Total Admin</small>
                        </div>
                    </div>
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
                                    <th>Nama Lengkap</th>
                                    <th>Username</th>
                                    <th>Tanggal Daftar</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($admins as $no => $admin): ?>
                                <tr>
                                    <td><?= $no + 1 ?></td>
<td>
                                        <?= htmlspecialchars($admin['nama_lengkah'] ?? '' ) ?>
                                        <?php if($admin['id'] == $_SESSION['admin_id']): ?>
                                        <span class="badge bg-primary ms-1">Anda</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><code><?= htmlspecialchars($admin['username']) ?></code></td>
                                    <td><?= date('d/m/Y', strtotime($admin['created_at'])) ?></td>
                                    <td>
                                        <?php if($admin['id'] != $_SESSION['admin_id']): ?>
                                        <button class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" 
                                                data-bs-target="#deleteModal<?= $admin['id'] ?>">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                        <?php else: ?>
                                        <small class="text-muted">Login</small>
                                        <?php endif; ?>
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
                <h5 class="modal-title fw-bold">Tambah Admin</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="action" value="add">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Lengkap</label>
                        <input type="text" class="form-control" name="nama_lengkap" required placeholder="Nama lengkap">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Username</label>
                        <input type="text" class="form-control" name="username" required placeholder="Username">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Password</label>
                        <input type="password" class="form-control" name="password" required placeholder="Password" minlength="6">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-info">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Delete Modals -->
<?php foreach($admins as $admin): ?>
<?php if($admin['id'] != $_SESSION['admin_id']): ?>
<div class="modal fade" id="deleteModal<?= $admin['id'] ?>" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Hapus Admin</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" value="<?= $admin['id'] ?>">
<p>Apakah Anda yakin ingin menghapus admin <strong><?= htmlspecialchars($admin['nama_lengkah'] ?? '') ?></strong>?</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">Hapus</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>
<?php endforeach; ?>
