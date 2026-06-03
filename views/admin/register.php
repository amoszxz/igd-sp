<?php
// Handle registration
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_lengkap = $_POST['nama_lengkap'] ?? '';
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    
    if (empty($nama_lengkap) || empty($username) || empty($password) || empty($confirm_password)) {
        $error = 'Semua field harus diisi!';
    } elseif ($password !== $confirm_password) {
        $error = 'Password dan konfirmasi password tidak cocok!';
    } elseif (strlen($password) < 6) {
        $error = 'Password minimal 6 karakter!';
    } else {
        // Check if username already exists
        $stmt = $pdo->prepare("SELECT id FROM admin WHERE username = ?");
        $stmt->execute([$username]);
        
        if ($stmt->fetch()) {
            $error = 'Username sudah digunakan!';
        } else {
            // Hash password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            
// Insert new admin - use correct column names
            $stmt = $pdo->prepare("INSERT INTO admin (nama_lengkah, username, password) VALUES (?, ?, ?)");
            
            try {
                $stmt->execute([$nama_lengkap, $username, $hashed_password]);
                $success = 'Registrasi berhasil! Silakan login.';
            } catch (PDOException $e) {
                $error = 'Terjadi kesalahan saat registrasi!';
            }
        }
    }
}
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card border-0 shadow-lg">
                <div class="card-body p-5">
                    <!-- Logo & Title -->
                    <div class="text-center mb-4">
                        <div class="medical-icon mx-auto mb-3" style="width: 80px; height: 80px; font-size: 32px; background: linear-gradient(135deg, #198754, #20c997);">
                            <i class="fas fa-user-plus"></i>
                        </div>
                        <h3 class="fw-bold">Registrasi Admin</h3>
                        <p class="text-muted">Sistem Pakar Diagnosa Awal IGD</p>
                    </div>
                    
                    <!-- Error Message -->
                    <?php if($error): ?>
                    <div class="alert alert-danger d-flex align-items-center">
                        <i class="fas fa-exclamation-circle me-2"></i>
                        <?= htmlspecialchars($error) ?>
                    </div>
                    <?php endif; ?>
                    
                    <!-- Success Message -->
                    <?php if($success): ?>
                    <div class="alert alert-success d-flex align-items-center">
                        <i class="fas fa-check-circle me-2"></i>
                        <?= htmlspecialchars($success) ?>
                    </div>
                    <?php endif; ?>
                    
                    <!-- Register Form -->
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nama Lengkap</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white">
                                    <i class="fas fa-user"></i>
                                </span>
                                <input type="text" class="form-control" name="nama_lengkap" required 
                                       placeholder="Masukkan nama lengkap" value="<?= $_POST['nama_lengkap'] ?? '' ?>">
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Username</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white">
                                    <i class="fas fa-at"></i>
                                </span>
                                <input type="text" class="form-control" name="username" required 
                                       placeholder="Masukkan username" value="<?= $_POST['username'] ?? '' ?>">
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Password</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white">
                                    <i class="fas fa-lock"></i>
                                </span>
                                <input type="password" class="form-control" name="password" required 
                                       placeholder="Masukkan password" minlength="6">
                            </div>
                            <small class="text-muted">Minimal 6 karakter</small>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Konfirmasi Password</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white">
                                    <i class="fas fa-lock"></i>
                                </span>
                                <input type="password" class="form-control" name="confirm_password" required 
                                       placeholder="Masukkan password lagi">
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-success w-100 py-2 fw-bold" style="background: linear-gradient(135deg, #198754, #20c997);">
                            <i class="fas fa-user-plus me-2"></i>
                            Daftar
                        </button>
                    </form>
                    
                    <!-- Login Link -->
                    <div class="text-center mt-4">
                        <p class="text-muted mb-0">
                            Sudah punya akun? 
                            <a href="index.php?page=login" class="text-success fw-bold">Login</a>
                        </p>
                    </div>
                    
                    <!-- Back Link -->
                    <div class="text-center mt-3">
                        <a href="index.php?page=diagnosa" class="text-muted">
                            <i class="fas fa-arrow-left me-1"></i>
                            Kembali ke Halaman Diagnosa
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .card {
        border-radius: 20px;
    }
    
    .form-control, .input-group-text {
        border-radius: 10px;
    }
    
    .btn-success {
        border-radius: 10px;
        border: none;
    }
</style>
