<?php
// Login form display only - login processing is now in index.php
$error = '';
$input_username = $_POST['username'] ?? '';
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card border-0 shadow-lg">
                <div class="card-body p-5">
                    <!-- Logo & Title -->
                    <div class="text-center mb-4">
                        <div class="medical-icon mx-auto mb-3" style="width: 80px; height: 80px; font-size: 32px;">
                            <i class="fas fa-user-md"></i>
                        </div>
                        <h3 class="fw-bold">Login Admin</h3>
                        <p class="text-muted">Sistem Pakar Diagnosa Awal IGD</p>
                    </div>
                    
                    <!-- Error Message -->
                    <?php if($error): ?>
                    <div class="alert alert-danger d-flex align-items-center">
                        <i class="fas fa-exclamation-circle me-2"></i>
                        <?= htmlspecialchars($error) ?>
                    </div>
                    <?php endif; ?>
                    
                    <!-- Login Form -->
                    <form method="POST">
                        <input type="hidden" name="login_attempt" value="1">
                        
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Username</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white">
                                    <i class="fas fa-user"></i>
                                </span>
                                <input type="text" class="form-control" name="username" required 
                                       placeholder="Masukkan username" value="<?= htmlspecialchars($input_username) ?>">
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Password</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white">
                                    <i class="fas fa-lock"></i>
                                </span>
                                <input type="password" class="form-control" name="password" required 
                                       placeholder="Masukkan password">
                                <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>
                        
                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="remember">
                            <label class="form-check-label" for="remember">Ingat saya</label>
                        </div>
                        
                        <button type="submit" class="btn btn-primary w-100 py-2 fw-bold">
                            <i class="fas fa-sign-in-alt me-2"></i>
                            Login
                        </button>
                    </form>
                    
                    <!-- Register Link -->
                    <div class="text-center mt-4">
                        <p class="text-muted mb-0">
                            Belum punya akun? 
                            <a href="index.php?page=register" class="text-primary fw-bold">Daftar Admin</a>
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
            
            <!-- Default Credentials Info -->
            <div class="card border-0 shadow-sm mt-3">
                <div class="card-body bg-light">
                    <h6 class="fw-bold mb-2">
                        <i class="fas fa-info-circle me-2 text-primary"></i>
                        Akun Default
                    </h6>
                    <table class="table table-borderless table-sm mb-0">
                        <tr>
                            <td width="40%">Username</td>
                            <td>: <code>Dokter</code></td>
                        </tr>
                        <tr>
                            <td>Password</td>
                            <td>: <code>123456</code></td>
                        </tr>
                    </table>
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
    
    .btn-primary {
        border-radius: 10px;
    }
</style>

<script>
    // Toggle password visibility
    document.getElementById('togglePassword').addEventListener('click', function() {
        const passwordInput = document.querySelector('input[name="password"]');
        const icon = this.querySelector('i');
        
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            passwordInput.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    });
</script>
