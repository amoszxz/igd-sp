<?php
// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'igd_sistem_pakar');

try {
    // First connect without database to create it if needed
    $pdo = new PDO("mysql:host=" . DB_HOST, DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Create database if not exists
    $pdo->exec("CREATE DATABASE IF NOT EXISTS " . DB_NAME);
    $pdo->exec("USE " . DB_NAME);
    
    // Create tables using the SQL file
    $sql = file_get_contents(__DIR__ . '/../database.sql');
    $statements = array_filter(array_map('trim', explode(';', $sql)));
    
    foreach ($statements as $statement) {
        if (!empty($statement) && stripos($statement, 'CREATE DATABASE') === false) {
            try {
                $pdo->exec($statement);
            } catch (PDOException $e) {
                // Ignore duplicate entry errors
            }
        }
    }
    
// Fix: Add missing columns if they don't exist
    try {
        // Check if basis_pengetahuan has nilai_keyakinan column, add if not
        $stmt = $pdo->query("SHOW COLUMNS FROM basis_pengetahuan LIKE 'nilai_keyakinan'");
        if ($stmt->rowCount() === 0) {
            $pdo->exec("ALTER TABLE basis_pengetahuan ADD COLUMN nilai_keyakinan DECIMAL(5,2) DEFAULT 0.5 AFTER penyakit_id");
        }
        
        // Check all columns in hasil_diagnosa and add missing ones
        $stmt = $pdo->query("SHOW COLUMNS FROM hasil_diagnosa");
        $existing_cols = [];
        while ($row = $stmt->fetch()) {
            $existing_cols[] = $row['Field'];
        }
        
        if (!in_array('persentase_keyakinan', $existing_cols)) {
            $pdo->exec("ALTER TABLE hasil_diagnosa ADD COLUMN persentase_keyakinan DECIMAL(5,2) DEFAULT 0 AFTER penyakit_id");
        }
        
        if (!in_array('prioritas_triase', $existing_cols)) {
            $pdo->exec("ALTER TABLE hasil_diagnosa ADD COLUMN prioritas_triase ENUM('Merah', 'Kuning', 'Hijau') DEFAULT 'Hijau' AFTER persentase_keyakinan");
        }
        
        if (!in_array('saran_tindakan', $existing_cols)) {
            $pdo->exec("ALTER TABLE hasil_diagnosa ADD COLUMN saran_tindakan TEXT AFTER prioritas_triase");
        }
        
        if (!in_array('created_at', $existing_cols)) {
            $pdo->exec("ALTER TABLE hasil_diagnosa ADD COLUMN created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP");
        }
    } catch (PDOException $e) {
        // Table might not exist yet
    }
    
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Koneksi database gagal: " . $e->getMessage());
}
