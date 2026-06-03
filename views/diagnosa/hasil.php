<?php
// Process diagnosis results
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get patient data
    $nama_pasien = $_POST['nama_pasien'] ?? '';
    $umur = $_POST['umur'] ?? 0;
    $jenis_kelamin = $_POST['jenis_kelamin'] ?? '';
    $keluhan_utama = $_POST['keluhan_utama'] ?? '';
    $gejala_ids = $_POST['gejala'] ?? [];
    
    // Insert patient data - use correct column names
    $stmt = $pdo->prepare("INSERT INTO pasien (nama, umur, jenis_kelamin, keluhan) VALUES (?, ?, ?, ?)");
    $stmt->execute([$nama_pasien, $umur, $jenis_kelamin, $keluhan_utama]);
    $pasien_id = $pdo->lastInsertId();
    
    // Calculate diagnosis using certainty factor
    $penyakit_scores = [];
    
    if (!empty($gejala_ids)) {
        // Get all diseases - use correct column name
        $stmt = $pdo->query("SELECT * FROM penyakit");
        $penyakit_list = $stmt->fetchAll();
        
        foreach ($penyakit_list as $penyakit) {
            $total_cf = 0;
            $count = 0;
            
            foreach ($gejala_ids as $gejala_id) {
                // Get CF from basis_pengetahuan
                $stmt = $pdo->prepare("SELECT nilai_keyakinan FROM basis_pengetahuan 
                                      WHERE penyakit_id = ? AND gejala_id = ?");
                $stmt->execute([$penyakit['id'], $gejala_id]);
                $bp = $stmt->fetch();
                
                if ($bp) {
                    // Get symptom weight - use correct column name
                    $stmt = $pdo->prepare("SELECT bobot FROM gejala WHERE id = ?");
                    $stmt->execute([$gejala_id]);
                    $gejala = $stmt->fetch();
                    
                    $cf = $bp['nilai_keyakinan'] * ($gejala['bobot'] ?? 1);
                    $total_cf += $cf;
                    $count++;
                }
            }
            
            if ($count > 0) {
                $avg_cf = $total_cf / count($gejala_ids);
                $penyakit_scores[$penyakit['id']] = [
                    'nama' => $penyakit['nama'],
                    'kode' => $penyakit['kode'],
                    'deskripsi' => $penyakit['deskripsi'],
                    'solusi' => $penyakit['solusi'],
                    'tingkat_kegawatan' => $penyakit['tingkat_kegawatan'],
                    'persentase' => min(100, $avg_cf * 100)
                ];
            }
        }
        
        // Sort by percentage
        uasort($penyakit_scores, function($a, $b) {
            return $b['persentase'] - $a['persentase'];
        });
        
        // Get top result
        $result = reset($penyakit_scores);
        
        // Determine triase priority
        $triase = 'Hijau';
        $saran_tindakan = '';
        
        $kegawatan = $result['tingkat_kegawatan'] ?? 'Sedang';
        
        switch ($kegawatan) {
            case 'Kritis':
                $triase = 'Merah';
$saran_tindakan = 'SEGERA ditransfer ke ruang emergency! Rawat intensif, monitor vital signs terus-menerus';
                break;
            case 'Tinggi':
                $triase = 'Merah';
                $saran_tindakan = 'Segera ditangani oleh dokter spesialis. Pemeriksaan laboratorium dan imaging mendesak.';
                break;
            case 'Sedang':
                $triase = 'Kuning';
                $saran_tindakan = 'Perlu pemeriksaan lebih lanjut. Observasi kondisi pasien, cek vital signs setiap jam.';
                break;
            default:
                $triase = 'Hijau';
                $saran_tindakan = 'Pemeriksaan rutin, bisa menunggu. Istirahat cukup dan minum obat sesuai anjuran.';
        }
        
        // Add additional suggestions based on symptoms
        if (in_array(13, $gejala_ids) || in_array(14, $gejala_ids)) {
            $triase = 'Merah';
            $saran_tindakan = 'SEGERA! Penurunan kesadaran/kejang - prioritas tertinggi!';
        }
        
        if (in_array(7, $gejala_ids) && in_array(18, $gejala_ids)) {
            $triase = 'Merah';
            $saran_tindakan = 'SEGERA! Jalan napas tersumbat - lakukan clear airway!';
        }
        
        if (in_array(15, $gejala_ids)) {
            $triase = 'Merah';
            $saran_tindakan = 'SEGERA! Pendarahan aktif - hentikan pendarahan dan transfusi jika perlu!';
        }
        
        // Insert diagnosis result - use correct column names
        $stmt = $pdo->prepare("INSERT INTO hasil_diagnosa (pasien_id, penyakit_id, persentase_keyakinan, prioritas_triase, saran_tindakan) 
                            VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([
            $pasien_id, 
            key($penyakit_scores), 
            $result['persentase'],
            $triase,
            $saran_tindakan
        ]);
    }
    
// Get selected symptoms
    $selected_gejala = [];
    if (!empty($gejala_ids)) {
        $placeholders = implode(',', array_fill(0, count($gejala_ids), '?'));
        $stmt = $pdo->prepare("SELECT * FROM gejala WHERE id IN ($placeholders)");
        $stmt->execute($gejala_ids);
        $selected_gejala = $stmt->fetchAll();
    }
} else {
    header('Location: index.php?page=diagnosa');
    exit;
}
?>

<div class="container py-4">
    <div class="row mb-4">
        <div class="col-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php?page=diagnosa">Diagnosa</a></li>
                    <li class="breadcrumb-item active">Hasil Diagnosa</li>
                </ol>
            </nav>
        </div>
    </div>

    <!-- Result Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-lg" style="background: linear-gradient(135deg, #198754 0%, #0d6efd 100%);">
                <div class="card-body text-white p-5">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h2 class="display-6 fw-bold mb-3">
                                <i class="fas fa-check-circle me-3"></i>
                                Hasil Diagnosa Awal
                            </h2>
                            <p class="lead mb-0">
                                Diagnosa telah selesai. Silakan melihat hasil di bawah ini.
                            </p>
                        </div>
                        <div class="col-md-4 text-center">
                            <div class="medical-icon mx-auto" style="width: 100px; height: 100px; font-size: 40px;">
                                <i class="fas fa-file-medical-alt"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Triase Priority -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="text-center">
                        <?php 
                        $triase_class = '';
                        $triase_icon = '';
                        switch($triase) {
                            case 'Merah':
                                $triase_class = 'triase-merah';
                                $triase_icon = 'fa-exclamation-triangle';
                                break;
                            case 'Kuning':
                                $triase_class = 'triase-kuning';
                                $triase_icon = 'fa-exclamation-circle';
                                break;
                            default:
                                $triase_class = 'triase-hijau';
                                $triase_icon = 'fa-check';
                        }
                        ?>
                        <div class="<?= $triase_class ?> d-inline-block py-3 px-5">
                            <i class="fas <?= $triase_icon ?> me-2"></i>
                            PRIORITAS TRIASE: <?= $triase ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Patient Data & Results -->
    <div class="row mb-4">
        <!-- Patient Data -->
        <div class="col-md-6 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold">
                        <i class="fas fa-user-injured me-2 text-primary"></i>
                        Data Pasien
                    </h5>
                </div>
                <div class="card-body">
                    <table class="table table-borderless">
                        <tr>
                            <td width="40%"><strong>Nama Pasien</strong></td>
                            <td>: <?= htmlspecialchars($nama_pasien) ?></td>
                        </tr>
                        <tr>
                            <td><strong>Umur</strong></td>
                            <td>: <?= htmlspecialchars($umur) ?> tahun</td>
                        </tr>
                        <tr>
                            <td><strong>Jenis Kelamin</strong></td>
                            <td>: <?= htmlspecialchars($jenis_kelamin) ?></td>
                        </tr>
                        <tr>
                            <td><strong>Keluhan Utama</strong></td>
                            <td>: <?= htmlspecialchars($keluhan_utama) ?></td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>

        <!-- Diagnosis Result -->
        <div class="col-md-6 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold">
                        <i class="fas fa-stethoscope me-2 text-primary"></i>
                        Hasil Diagnosa
                    </h5>
                </div>
                <div class="card-body">
                    <div class="text-center mb-3">
                        <h4 class="text-primary fw-bold"><?= htmlspecialchars($result['nama'] ?? '-') ?></h4>
                        <span class="badge bg-secondary"><?= $result['kode'] ?? '-' ?></span>
                    </div>
                    
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-1">
                            <span>Tingkat Kemungkinan</span>
                            <span class="fw-bold"><?= round($result['persentase'] ?? 0, 1) ?>%</span>
                        </div>
                        <div class="progress" style="height: 20px;">
                            <div class="progress-bar bg-success" role="progressbar" 
                                 style="width: <?= $result['persentase'] ?? 0 ?>%;">
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <strong>Tingkat Kegawatan:</strong>
                        <span class="badge <?= ($result['tingkat_kegawatan'] ?? 'Sedang') == 'Kritis' ? 'bg-danger' : (($result['tingkat_kegawatan'] ?? 'Sedang') == 'Tinggi' ? 'bg-warning' : 'bg-info') ?>">
                            <?= $result['tingkat_kegawatan'] ?? 'Sedang' ?>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Description & Solution -->
    <div class="row mb-4">
        <div class="col-md-6 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold">
                        <i class="fas fa-info-circle me-2 text-primary"></i>
                        Deskripsi Penyakit
                    </h5>
                </div>
                <div class="card-body">
                    <p class="mb-0"><?= htmlspecialchars($result['deskripsi'] ?? '-') ?></p>
                </div>
            </div>
        </div>
        
        <div class="col-md-6 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold">
                        <i class="fas fa-hand-holding-medical me-2 text-primary"></i>
                        Solusi & Tindakan Awal
                    </h5>
                </div>
                <div class="card-body">
                    <p class="mb-0 fw-semibold text-primary"><?= htmlspecialchars($saran_tindakan) ?></p>
                    <hr>
                    <p class="mb-0"><?= htmlspecialchars($result['solusi'] ?? '-') ?></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Selected Symptoms -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold">
                        <i class="fas fa-clipboard-list me-2 text-primary"></i>
                        Gejala yang Dipilih
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <?php foreach($selected_gejala as $g): ?>
                        <div class="col-md-4 col-sm-6 mb-2">
                            <div class="d-flex align-items-center p-2 rounded" style="background: #e9f5ff;">
                                <i class="fas fa-check-circle text-success me-2"></i>
                                <span><?= htmlspecialchars($g['nama']) ?></span>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Alternative Results -->
    <?php if(count($penyakit_scores) > 1): ?>
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold">
                        <i class="fas fa-list-ol me-2 text-primary"></i>
                        Kemungkinan Penyakit Lainnya
                    </h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Penyakit</th>
                                    <th>Kemungkinan</th>
                                    <th>Kegawatan</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $no = 1;
                                foreach($penyakit_scores as $id => $p): 
                                    if($no === 1) { $no++; continue; }
                                ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= htmlspecialchars($p['nama']) ?></td>
                                    <td>
                                        <div class="progress" style="height: 15px;">
                                            <div class="progress-bar bg-info" role="progressbar" 
                                                 style="width: <?= $p['persentase'] ?>%;">
                                            </div>
                                        </div>
                                        <small><?= round($p['persentase'], 1) ?>%</small>
                                    </td>
                                    <td>
                                        <span class="badge <?= $p['tingkat_kegawatan'] == 'Kritis' ? 'bg-danger' : ($p['tingkat_kegawatan'] == 'Tinggi' ? 'bg-warning' : 'bg-info') ?>">
                                            <?= $p['tingkat_kegawatan'] ?>
                                        </span>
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
    <?php endif; ?>

    <!-- Action Buttons -->
    <div class="row">
        <div class="col-12 text-center">
            <button class="btn btn-primary btn-lg px-4" onclick="printResult()">
                <i class="fas fa-print me-2"></i>
                Cetak Hasil PDF
            </button>
            <a href="index.php?page=diagnosa" class="btn btn-outline-secondary btn-lg px-4 ms-2">
                <i class="fas fa-redo me-2"></i>
                Diagnosa Ulang
            </a>
        </div>
    </div>
</div>

<script>
    function printResult() {
        window.print();
    }
</script>
