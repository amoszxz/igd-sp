<?php
// Start session before any output - MUST be at the very top
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Include database configuration BEFORE any HTML output
require_once __DIR__ . '/config/database.php';

// Handle login POST before any page output
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login_attempt'])) {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    if (!empty($username) && !empty($password)) {
        $stmt = $pdo->prepare("SELECT * FROM admin WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();
        
if ($user && password_verify($password, $user['password'])) {
            $_SESSION['admin_id'] = $user['id'];
$_SESSION['admin_nama'] = $user['nama_lengkah'];
            $_SESSION['admin_username'] = $user['username'];
            
            // Redirect directly before any output
            header('Location: index.php?page=admin');
            exit;
        }
    }
}

// Get page from query string
$page = isset($_GET['page']) ? $_GET['page'] : 'diagnosa';

// Handle logout BEFORE any HTML output
if ($page === 'logout') {
    $_SESSION = array();
    session_destroy();
    header('Location: index.php?page=login');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Pakar Diagnosa Awal IGD Rumah Sakit</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- SweetAlert -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        :root {
            --primary-blue: #0d6efd;
            --primary-dark: #0a58ca;
            --accent-green: #198754;
            --accent-light: #20c997;
            --gradient-start: #0d6efd;
            --gradient-end: #198754;
            --glass-bg: rgba(255, 255, 255, 0.95);
            --glass-border: rgba(255, 255, 255, 0.2);
        }
        
        * {
            font-family: 'Poppins', sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #e9f5ff 0%, #f0fdf4 50%, #e9f5ff 100%);
            min-height: 100vh;
        }
        
        .navbar {
            background: linear-gradient(135deg, var(--gradient-start), var(--gradient-end)) !important;
            box-shadow: 0 2px 15px rgba(13, 110, 253, 0.15);
        }
        
        .navbar-brand {
            font-weight: 600;
            letter-spacing: 0.5px;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, var(--gradient-start), var(--gradient-end));
            border: none;
            transition: all 0.3s ease;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(13, 110, 253, 0.3);
        }
        
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
        }
        
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 50px rgba(0, 0, 0, 0.12);
        }
        
        .form-control {
            border-radius: 10px;
            border: 2px solid #e9ecef;
            transition: all 0.3s ease;
        }
        
        .form-control:focus {
            border-color: var(--primary-blue);
            box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.15);
        }
        
        /* Medical Icons */
        .medical-icon {
            width: 60px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--gradient-start), var(--gradient-end));
            color: white;
            font-size: 24px;
        }
        
        /* Loading Animation */
        .loader-container {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.9);
            z-index: 9999;
            justify-content: center;
            align-items: center;
        }
        
        .loader {
            width: 80px;
            height: 80px;
            border: 5px solid #f3f3f3;
            border-top: 5px solid var(--primary-blue);
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }
        
        .loader-text {
            margin-top: 20px;
            color: var(--primary-blue);
            font-weight: 500;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        /* Progress Bar */
        .progress-container {
            display: none;
            margin-top: 30px;
        }
        
        .progress {
            height: 25px;
            border-radius: 15px;
            background: #e9ecef;
            overflow: hidden;
        }
        
        .progress-bar {
            background: linear-gradient(135deg, var(--gradient-start), var(--gradient-end));
            transition: width 0.5s ease;
        }
        
        /* Triase Color */
        .triase-merah {
            background: linear-gradient(135deg, #dc3545, #c82333);
            color: white;
            padding: 10px 20px;
            border-radius: 10px;
            font-weight: 600;
        }
        
        .triase-kuning {
            background: linear-gradient(135deg, #ffc107, #e0a800);
            color: #212529;
            padding: 10px 20px;
            border-radius: 10px;
            font-weight: 600;
        }
        
        .triase-hijau {
            background: linear-gradient(135deg, #198754, #146c43);
            color: white;
            padding: 10px 20px;
            border-radius: 10px;
            font-weight: 600;
        }
        
        /* Sidebar */
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(180deg, var(--gradient-start), var(--primary-dark));
            box-shadow: 2px 0 15px rgba(0, 0, 0, 0.1);
        }
        
        .sidebar-link {
            color: rgba(255, 255, 255, 0.8);
            padding: 12px 20px;
            border-radius: 10px;
            transition: all 0.3s ease;
            text-decoration: none;
            display: block;
        }
        
        .sidebar-link:hover, .sidebar-link.active {
            background: rgba(255, 255, 255, 0.2);
            color: white;
        }
        
        /* Stats Cards */
        .stat-card {
            background: white;
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
        }
        
        .stat-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }
        
        /* Animations */
        .fade-in {
            animation: fadeIn 0.5s ease;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }
        
        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }
        
        ::-webkit-scrollbar-thumb {
            background: var(--primary-blue);
            border-radius: 4px;
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: var(--primary-dark);
        }
    </style>
</head>
<body>
    <!-- Loading Overlay -->
    <div class="loader-container" id="loader">
        <div class="text-center">
            <div class="loader"></div>
            <div class="loader-text mt-3">Menganalisis Gejala...</div>
        </div>
    </div>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="index.php">
                <i class="fas fa-hospital-user me-2"></i>
                <span>IGD Sistem Pakar</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php?page=diagnosa">
                            <i class="fas fa-stethoscope me-1"></i> Diagnosa
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php?page=login">
                            <i class="fas fa-user-md me-1"></i> Admin
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
<main class="container py-4">
<?php
// Route to appropriate page
switch($page) {
    case 'diagnosa':
        include_once __DIR__ . '/views/diagnosa/index.php';
        break;
    case 'hasil':
        include_once __DIR__ . '/views/diagnosa/hasil.php';
        break;
    case 'login':
        include_once __DIR__ . '/views/admin/login.php';
        break;
    case 'register':
        include_once __DIR__ . '/views/admin/register.php';
        break;
    case 'admin':
        include_once __DIR__ . '/views/admin/dashboard.php';
        break;
    case 'gejala':
        include_once __DIR__ . '/views/admin/gejala.php';
        break;
    case 'penyakit':
        include_once __DIR__ . '/views/admin/penyakit.php';
        break;
    case 'basis_pengetahuan':
        include_once __DIR__ . '/views/admin/basis_pengetahuan.php';
        break;
    case 'data_diagnosa':
        include_once __DIR__ . '/views/admin/data_diagnosa.php';
        break;
case 'kelola_admin':
        include_once __DIR__ . '/views/admin/kelola_admin.php';
        break;
    case 'setup':
        // Setup database
        echo '<div class="container py-5"><div class="row justify-content-center"><div class="col-md-6">';
        echo '<div class="card border-0 shadow-lg"><div class="card-body p-5">';
        echo '<h3 class="text-center mb-4"><i class="fas fa-database me-2 text-primary"></i>Setup Database</h3>';
        
        try {
            // Read SQL file
            $sql = file_get_contents(__DIR__ . '/database.sql');
            
            // Split SQL into individual statements
            $statements = array_filter(array_map('trim', explode(';', $sql)));
            
            foreach ($statements as $statement) {
                if (!empty($statement) && stripos($statement, 'CREATE DATABASE') === false) {
                    $pdo->exec($statement);
                }
            }
            
            echo '<div class="alert alert-success"><i class="fas fa-check-circle me-2"></i>Database setup completed successfully!</div>';
            echo '<a href="index.php" class="btn btn-primary w-100">Go to Home</a>';
        } catch (PDOException $e) {
            echo '<div class="alert alert-danger"><i class="fas fa-exclamation-circle me-2"></i>Error: ' . $e->getMessage() . '</div>';
        }
        
        echo '</div></div></div></div>';
        break;
    default:
        // Default to diagnosa page
        include_once __DIR__ . '/views/diagnosa/index.php';
}
?>
    </main>

    <!-- Footer -->
    <footer class="bg-white py-4 mt-auto">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6 text-center text-md-start">
                    <p class="mb-0 text-muted">
                        &copy; <?= date('Y') ?> Sistem Pakar Diagnosa Awal IGD Rumah Sakit
                    </p>
                </div>
                <div class="col-md-6 text-center text-md-end">
                    <p class="mb-0 text-muted">
                        Developed with <i class="fas fa-heart text-danger"></i> for kesehatan pasien
                    </p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Toggle dark mode function
        function toggleDarkMode() {
            document.body.classList.toggle('dark-mode');
        }
    </script>
</body>
</html>
