<!-- views/layouts/header.php -->
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Sistem Layanan RT' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        :root {
            --primary-color: #2563eb;
            --secondary-color: #64748b;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8fafc;
        }
        
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(180deg, var(--primary-color) 0%, #1e40af 100%);
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
        }
        
        .sidebar .nav-link {
            color: rgba(255,255,255,0.8);
            padding: 12px 20px;
            margin: 4px 10px;
            border-radius: 8px;
            transition: all 0.3s;
        }
        
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            color: white;
            background-color: rgba(255,255,255,0.1);
        }
        
        .sidebar .nav-link i {
            margin-right: 10px;
            font-size: 1.1rem;
        }
        
        .main-content {
            padding: 25px;
        }
        
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            margin-bottom: 20px;
        }
        
        .card-header {
            background-color: white;
            border-bottom: 1px solid #e2e8f0;
            padding: 20px;
            font-weight: 600;
        }
        
        .btn-primary {
            background-color: var(--primary-color);
            border: none;
        }
        
        .btn-primary:hover {
            background-color: #1d4ed8;
        }
        
        .badge {
            padding: 6px 12px;
            font-weight: 500;
        }
        
        .stat-card {
            border-left: 4px solid var(--primary-color);
        }
        
        .navbar-brand {
            font-weight: 700;
            font-size: 1.3rem;
            color: white !important;
        }
        
        .alert {
            border-radius: 10px;
            border: none;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <?php if (AuthHelper::check()): ?>
            <!-- Sidebar -->
            <nav class="col-md-2 d-md-block sidebar collapse px-0">
                <div class="position-sticky pt-3">
                    <div class="text-center mb-4">
                        <h5 class="navbar-brand">
                            <i class="bi bi-house-heart-fill"></i> Sistem RT
                        </h5>
                        <small class="text-white-50">Layanan Warga RT 001</small>
                    </div>
                    
                    <hr class="text-white-50">
                    
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link <?= ($_SERVER['REQUEST_URI'] ?? '') == '/dashboard' ? 'active' : '' ?>" href="/dashboard">
                                <i class="bi bi-speedometer2"></i> Dashboard
                            </a>
                        </li>
                        
                        <?php if (AuthHelper::hasRole(['admin', 'sekretaris'])): ?>
                        <li class="nav-item">
                            <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'] ?? '', '/warga') !== false ? 'active' : '' ?>" href="/warga">
                                <i class="bi bi-people-fill"></i> Data Warga
                            </a>
                        </li>
                        
                        <li class="nav-item">
                            <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'] ?? '', '/pengumuman') !== false ? 'active' : '' ?>" href="/pengumuman">
                                <i class="bi bi-megaphone-fill"></i> Pengumuman
                            </a>
                        </li>
                        <?php endif; ?>
                        
                        <li class="nav-item">
                            <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'] ?? '', '/surat') !== false ? 'active' : '' ?>" href="/surat">
                                <i class="bi bi-envelope-fill"></i> Layanan Surat
                            </a>
                        </li>
                        
                        <?php if (AuthHelper::hasRole(['admin'])): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="/warga/recycle">
                                <i class="bi bi-trash-fill"></i> Recycle Bin
                            </a>
                        </li>
                        <?php endif; ?>
                    </ul>
                    
                    <hr class="text-white-50">
                    
                    <div class="px-3">
                        <div class="text-white-50 small mb-2">
                            <i class="bi bi-person-circle"></i> Login sebagai
                        </div>
                        <div class="text-white mb-1"><?= AuthHelper::user()['nama'] ?? '' ?></div>
                        <div class="text-white-50 small mb-3">
                            <span class="badge bg-light text-dark">
                                <?= strtoupper(AuthHelper::role() ?? '') ?>
                            </span>
                        </div>
                        <a href="/auth/logout" class="btn btn-outline-light btn-sm w-100">
                            <i class="bi bi-box-arrow-right"></i> Logout
                        </a>
                    </div>
                </div>
            </nav>
            <?php endif; ?>
            
            <!-- Main content -->
            <main class="col-md-<?= AuthHelper::check() ? '10' : '12' ?> ms-sm-auto px-md-4 main-content">
                <?php if (AuthHelper::check()): ?>
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-4 border-bottom">
                    <h1 class="h3"><?= $pageTitle ?? 'Dashboard' ?></h1>
                    <div class="text-muted">
                        <i class="bi bi-calendar3"></i> <?= date('d F Y') ?>
                    </div>
                </div>
                <?php endif; ?>
                
                <?php
                // Display flash messages
                if (session_status() === PHP_SESSION_NONE) {
                    session_start();
                }
                
                $flashTypes = ['success', 'error', 'warning', 'info'];
                foreach ($flashTypes as $type) {
                    if ($flash = FlashHelper::get($type)) {
                        $alertClass = [
                            'success' => 'success',
                            'error' => 'danger',
                            'warning' => 'warning',
                            'info' => 'info'
                        ];
                        
                        echo '<div class="alert alert-' . $alertClass[$type] . ' alert-dismissible fade show" role="alert">';
                        echo '<i class="bi bi-' . ($type === 'success' ? 'check-circle' : 'exclamation-circle') . '-fill"></i> ';
                        echo htmlspecialchars($flash['message']);
                        echo '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>';
                        echo '</div>';
                    }
                }
                ?>