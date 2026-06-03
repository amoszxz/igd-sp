<?php
/**
 * Lampiran kode sumber lengkap — buka di browser untuk screenshot/cetak PDF.
 * URL: http://localhost/igd-sp/lampiran/cetak-kode.php
 */
$base = dirname(__DIR__);
$files = [
    'index.php' => 'Router utama, layout, login, routing',
    'config/database.php' => 'Koneksi database & migrasi otomatis',
    'database.sql' => 'Skema database & data awal',
    'views/diagnosa/index.php' => 'Form diagnosa pasien & gejala',
    'views/diagnosa/hasil.php' => 'Mesin inferensi CF & hasil triase',
    'views/admin/login.php' => 'Halaman login admin',
    'views/admin/register.php' => 'Registrasi admin',
    'views/admin/dashboard.php' => 'Dashboard admin & grafik',
    'views/admin/gejala.php' => 'CRUD gejala',
    'views/admin/penyakit.php' => 'CRUD penyakit',
    'views/admin/basis_pengetahuan.php' => 'CRUD basis pengetahuan',
    'views/admin/data_diagnosa.php' => 'Riwayat data diagnosa',
    'views/admin/kelola_admin.php' => 'Kelola akun admin',
];

function esc($s) {
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}

function lang($path) {
    return str_ends_with($path, '.sql') ? 'sql' : 'php';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lampiran Kode Sumber Lengkap — IGD Sistem Pakar</title>
    <style>
        @page { margin: 2cm; }
        * { box-sizing: border-box; }
        body {
            font-family: 'Consolas', 'Courier New', monospace;
            font-size: 11px;
            line-height: 1.45;
            color: #1a1a1a;
            background: #fff;
            margin: 0;
            padding: 20px;
        }
        .toolbar {
            position: sticky;
            top: 0;
            z-index: 100;
            background: #0d6efd;
            color: #fff;
            padding: 12px 20px;
            margin: -20px -20px 24px -20px;
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            align-items: center;
            box-shadow: 0 2px 8px rgba(0,0,0,.15);
        }
        .toolbar h1 {
            font-family: 'Segoe UI', Tahoma, sans-serif;
            font-size: 16px;
            margin: 0;
            flex: 1;
        }
        .toolbar button, .toolbar a {
            font-family: 'Segoe UI', Tahoma, sans-serif;
            font-size: 13px;
            padding: 8px 16px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            text-decoration: none;
            background: #fff;
            color: #0d6efd;
            font-weight: 600;
        }
        .toolbar button:hover, .toolbar a:hover { background: #e9f5ff; }
        .toc {
            font-family: 'Segoe UI', Tahoma, sans-serif;
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 16px 20px;
            margin-bottom: 32px;
        }
        .toc h2 { font-size: 14px; margin: 0 0 12px; }
        .toc ol { margin: 0; padding-left: 20px; }
        .toc li { margin: 4px 0; font-size: 13px; }
        .toc a { color: #0d6efd; }
        .file-block {
            page-break-before: always;
            margin-bottom: 40px;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            overflow: hidden;
        }
        .file-block:first-of-type { page-break-before: auto; }
        .file-header {
            font-family: 'Segoe UI', Tahoma, sans-serif;
            background: linear-gradient(135deg, #0d6efd, #198754);
            color: #fff;
            padding: 12px 16px;
        }
        .file-header h2 {
            margin: 0 0 4px;
            font-size: 15px;
        }
        .file-header p {
            margin: 0;
            font-size: 12px;
            opacity: .9;
        }
        pre {
            margin: 0;
            padding: 14px 16px;
            overflow-x: auto;
            white-space: pre;
            background: #fafafa;
        }
        .line-nums {
            display: inline-block;
            min-width: 36px;
            padding-right: 12px;
            color: #6c757d;
            user-select: none;
            border-right: 1px solid #e9ecef;
            margin-right: 8px;
        }
        @media print {
            .toolbar { display: none !important; }
            body { padding: 0; font-size: 9px; }
            .file-block { page-break-before: always; border: none; }
            pre { background: #fff; }
        }
    </style>
</head>
<body>
    <div class="toolbar">
        <h1>Lampiran Kode Sumber Lengkap (<?= count($files) ?> file)</h1>
        <button type="button" onclick="window.print()">Cetak / Simpan PDF</button>
        <a href="../index.php">← Kembali ke Aplikasi</a>
    </div>

    <div class="toc">
        <h2>Daftar Isi Kode Sumber</h2>
        <ol>
            <?php $i = 1; foreach ($files as $path => $desc): ?>
            <li><a href="#file-<?= $i ?>"><?= esc($path) ?></a> — <?= esc($desc) ?> (<?php
                $full = $base . '/' . str_replace('\\', '/', $path);
                echo file_exists($full) ? count(file($full)) : 0;
            ?> baris)</li>
            <?php $i++; endforeach; ?>
        </ol>
        <p style="font-size:12px;color:#666;margin:12px 0 0;">
            <strong>Cara screenshot:</strong> Scroll ke setiap file → Snipping Tool / Win+Shift+S.
            Atau klik <strong>Cetak / Simpan PDF</strong> untuk lampiran lengkap satu file.
        </p>
    </div>

    <?php $i = 1; foreach ($files as $path => $desc):
        $full = $base . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $path);
        $content = file_exists($full) ? file_get_contents($full) : '// File tidak ditemukan';
        $lineArr = explode("\n", str_replace(["\r\n", "\r"], "\n", $content));
        $lineCount = count($lineArr);
    ?>
    <section class="file-block" id="file-<?= $i ?>">
        <div class="file-header">
            <h2>Lampiran B.<?= $i ?> — <?= esc($path) ?></h2>
            <p><?= esc($desc) ?> | <?= $lineCount ?> baris | Bahasa: <?= lang($path) ?></p>
        </div>
        <pre><?php
        foreach ($lineArr as $num => $line) {
            $n = $num + 1;
            echo '<span class="line-nums">' . str_pad((string)$n, 4, ' ', STR_PAD_LEFT) . '</span>';
            echo esc($line) . "\n";
        }
        ?></pre>
    </section>
    <?php $i++; endforeach; ?>

    <div class="toc" style="margin-top:40px;">
        <p style="margin:0;font-size:12px;text-align:center;color:#666;">
            Sistem Pakar Diagnosa Awal IGD Rumah Sakit — Lampiran Kode Sumber — <?= date('d F Y') ?>
        </p>
    </div>
</body>
</html>
