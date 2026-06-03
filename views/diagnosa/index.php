<?php
// Get symptoms data from database
$stmt = $pdo->query("SELECT * FROM gejala ORDER BY kode");
$gejala = $stmt->fetchAll();
?>

<div class="container py-4">
    <!-- Hero Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-lg" style="background: linear-gradient(135deg, #0d6efd 0%, #198754 100%);">
                <div class="card-body text-white p-5">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h1 class="display-5 fw-bold mb-3">
                                <i class="fas fa-stethoscope me-3"></i>
                                Sistem Pakar Diagnosa Awal IGD
                            </h1>
                            <p class="lead mb-0">
                                Diagnosa cepat dan akurat untuk penanganan awal kegawatdaruratan medis. 
                                Pilih gejala yang Anda rasakan untuk memulai analisis.
                            </p>
                        </div>
                        <div class="col-md-4 text-center">
                            <div class="medical-icon mx-auto" style="width: 120px; height: 120px; font-size: 48px;">
                                <i class="fas fa-heartbeat"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <form id="diagnosaForm" method="POST" action="index.php?page=hasil">
        <!-- Patient Identity Form -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0 fw-bold">
                            <i class="fas fa-user-injured me-2 text-primary"></i>
                            Identitas Pasien
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Nama Pasien</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white">
                                        <i class="fas fa-user"></i>
                                    </span>
                                    <input type="text" class="form-control" name="nama_pasien" required 
                                           placeholder="Masukkan nama lengkap">
                                </div>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label fw-semibold">Umur</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white">
                                        <i class="fas fa-birthday-cake"></i>
                                    </span>
                                    <input type="number" class="form-control" name="umur" required 
                                           placeholder="Tahun" min="0" max="150">
                                </div>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label fw-semibold">Jenis Kelamin</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white">
                                        <i class="fas fa-venus-mars"></i>
                                    </span>
                                    <select class="form-select" name="jenis_kelamin" required>
                                        <option value="">Pilih</option>
                                        <option value="Laki-laki">Laki-laki</option>
                                        <option value="Perempuan">Perempuan</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-12 mb-3">
                                <label class="form-label fw-semibold">Keluhan Utama</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white">
                                        <i class="fas fa-comment-medical"></i>
                                    </span>
                                    <textarea class="form-control" name="keluhan_utama" rows="2" 
                                              placeholder="Jelaskan keluhan yang Anda rasakan..."></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Symptoms Selection -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0 fw-bold">
                            <i class="fas fa-list-check me-2 text-primary"></i>
                            Pilih Gejala yang Dirasakan
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <?php foreach($gejala as $g): ?>
                            <div class="col-md-6 col-lg-4 mb-3">
                                <div class="form-check custom-form-check p-3 rounded" 
                                     style="background: #f8f9fa; transition: all 0.3s ease;">
                                    <input class="form-check-input" type="checkbox" 
                                           name="gejala[]" value="<?= $g['id'] ?>" 
                                           id="gejala<?= $g['id'] ?>">
<label class="form-check-label fw-semibold" 
                                           for="gejala<?= $g['id'] ?>">
                                        <i class="fas fa-circle-plus me-2 text-primary"></i>
                                        <?= htmlspecialchars($g['nama']) ?>
                                        <small class="text-muted ms-1">(<?= $g['kode'] ?>)</small>
                                    </label>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        
                        <div class="alert alert-info d-flex align-items-center mt-3">
                            <i class="fas fa-info-circle me-2"></i>
                            <span>Pilih semua gejala yang Anda rasakan untuk hasil diagnosa yang lebih akurat.</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Progress Section -->
        <div class="progress-container" id="progressSection">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h6 class="fw-bold mb-3">
                        <i class="fas fa-chart-line me-2 text-primary"></i>
                        Progress Diagnosa
                    </h6>
                    <div class="progress">
                        <div class="progress-bar progress-bar-striped progress-bar-animated" 
                             role="progressbar" style="width: 0%"></div>
                    </div>
                    <p class="text-muted mt-2 mb-0 text-center" id="progressText">Menganalisis...</p>
                </div>
            </div>
        </div>

        <!-- Submit Button -->
        <div class="row">
            <div class="col-12 text-center">
                <button type="submit" class="btn btn-primary btn-lg px-5 py-3 fw-bold" 
                        onclick="startDiagnosis()">
                    <i class="fas fa-search-plus me-2"></i>
                    Mulai Diagnosa
                </button>
                <button type="reset" class="btn btn-outline-secondary btn-lg px-4 py-3 ms-2">
                    <i class="fas fa-redo me-2"></i>
                    Reset
                </button>
            </div>
        </div>
    </form>
</div>

<style>
    .custom-form-check:hover {
        background: #e9f5ff !important;
        transform: translateX(5px);
    }
    
    .form-check-input:checked + .form-check-label {
        color: #0d6efd;
    }
</style>

<script>
    function startDiagnosis() {
        const gejala = document.querySelectorAll('input[name="gejala[]"]:checked');
        const namaPasien = document.querySelector('input[name="nama_pasien"]').value;
        const umur = document.querySelector('input[name="umur"]').value;
        const jenisKelamin = document.querySelector('select[name="jenis_kelamin"]').value;
        
        if (!namaPasien || !umur || !jenisKelamin) {
            Swal.fire({
                icon: 'warning',
                title: 'Data Tidak Lengkap',
                text: 'Mohon lengkapi data identitas pasien terlebih dahulu!',
                confirmButtonText: 'OK'
            });
            return;
        }
        
        if (gejala.length === 0) {
            Swal.fire({
                icon: 'warning',
                title: 'Pilih Gejala',
                text: 'Mohon pilih setidaknya satu gejala!',
                confirmButtonText: 'OK'
            });
            return;
        }
        
        // Show loader and progress
        document.getElementById('loader').style.display = 'flex';
        
        let progress = 0;
        const progressBar = document.querySelector('.progress-bar');
        const progressText = document.getElementById('progressText');
        const progressSection = document.getElementById('progressSection');
        
        progressSection.style.display = 'block';
        
        // Animate progress
        const interval = setInterval(() => {
            progress += Math.random() * 20;
            if (progress > 100) progress = 100;
            progressBar.style.width = progress + '%';
            
            if (progress < 30) {
                progressText.textContent = 'Mengumpulkan data gejala...';
            } else if (progress < 60) {
                progressText.textContent = 'Menganalisis kombinasi gejala...';
            } else if (progress < 90) {
                progressText.textContent = 'Menghitung probabilitas penyakit...';
            } else {
                progressText.textContent = 'Menyusun kesimpulan...';
            }
            
            if (progress >= 100) {
                clearInterval(interval);
                // Submit form
                document.getElementById('diagnosaForm').submit();
            }
        }, 300);
    }
    
    // Initialize
    document.addEventListener('DOMContentLoaded', function() {
        // Add animations
        const formChecks = document.querySelectorAll('.custom-form-check');
        formChecks.forEach((check, index) => {
            check.style.animationDelay = (index * 0.05) + 's';
            check.classList.add('fade-in');
        });
    });
</script>
