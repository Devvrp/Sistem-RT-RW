<!-- views/auth/login.php -->
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Layanan RT</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .login-container {
            max-width: 450px;
            width: 100%;
        }
        
        .login-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            overflow: hidden;
        }
        
        .login-header {
            background: linear-gradient(135deg, #2563eb 0%, #1e40af 100%);
            color: white;
            padding: 40px 30px;
            text-align: center;
        }
        
        .login-header h3 {
            font-weight: 700;
            margin-bottom: 5px;
        }
        
        .login-header p {
            opacity: 0.9;
            font-size: 0.95rem;
        }
        
        .login-body {
            padding: 40px 35px;
        }
        
        .form-control {
            border-radius: 10px;
            padding: 12px 15px;
            border: 2px solid #e2e8f0;
        }
        
        .form-control:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 0.2rem rgba(37, 99, 235, 0.1);
        }
        
        .btn-login {
            border-radius: 10px;
            padding: 12px;
            font-weight: 600;
            background: linear-gradient(135deg, #2563eb 0%, #1e40af 100%);
            border: none;
            transition: transform 0.2s;
        }
        
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(37, 99, 235, 0.3);
        }
        
        .input-group-text {
            background-color: #f1f5f9;
            border: 2px solid #e2e8f0;
            border-right: none;
            border-radius: 10px 0 0 10px;
        }
        
        .input-group .form-control {
            border-left: none;
            border-radius: 0 10px 10px 0;
        }
        
        .role-badge {
            display: inline-block;
            padding: 8px 16px;
            margin: 5px;
            border-radius: 8px;
            font-size: 0.85rem;
            font-weight: 500;
        }
        
        .role-badge.admin {
            background: #fee2e2;
            color: #991b1b;
        }
        
        .role-badge.sekretaris {
            background: #dbeafe;
            color: #1e40af;
        }
        
        .role-badge.warga {
            background: #d1fae5;
            color: #065f46;
        }
        
        .demo-info {
            background: #f8fafc;
            border-radius: 12px;
            padding: 20px;
            margin-top: 25px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="login-container mx-auto">
            <div class="login-card">
                <div class="login-header">
                    <i class="bi bi-house-heart-fill" style="font-size: 3rem; margin-bottom: 15px;"></i>
                    <h3>Sistem Layanan RT</h3>
                    <p>RT 001 RW 005 - Kelurahan Contoh</p>
                </div>
                
                <div class="login-body">
                    <?php
                    if (session_status() === PHP_SESSION_NONE) {
                        session_start();
                    }
                    
                    if ($flash = FlashHelper::get('error')) {
                        echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">';
                        echo '<i class="bi bi-exclamation-circle-fill"></i> ';
                        echo htmlspecialchars($flash['message']);
                        echo '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>';
                        echo '</div>';
                    }
                    
                    if ($flash = FlashHelper::get('success')) {
                        echo '<div class="alert alert-success alert-dismissible fade show" role="alert">';
                        echo '<i class="bi bi-check-circle-fill"></i> ';
                        echo htmlspecialchars($flash['message']);
                        echo '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>';
                        echo '</div>';
                    }
                    ?>
                    
                    <form action="/auth/doLogin" method="POST">
                        <?= CSRFHelper::field() ?>
                        
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Username</label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="bi bi-person-fill"></i>
                                </span>
                                <input type="text" class="form-control" name="username" placeholder="Masukkan username" required autofocus>
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Password</label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="bi bi-lock-fill"></i>
                                </span>
                                <input type="password" class="form-control" name="password" placeholder="Masukkan password" required>
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-primary btn-login w-100">
                            <i class="bi bi-box-arrow-in-right"></i> Login
                        </button>
                    </form>
                    
                    <div class="demo-info">
                        <div class="text-center mb-3">
                            <small class="text-muted fw-semibold">DEMO ACCOUNT</small>
                        </div>
                        
                        <div class="text-center">
                            <span class="role-badge admin">
                                <i class="bi bi-shield-fill-check"></i> Admin RT
                            </span>
                            <div class="small text-muted mt-1">admin / admin123</div>
                        </div>
                        
                        <div class="text-center mt-2">
                            <span class="role-badge sekretaris">
                                <i class="bi bi-journal-text"></i> Sekretaris
                            </span>
                            <div class="small text-muted mt-1">sekretaris / sekretaris123</div>
                        </div>
                        
                        <div class="text-center mt-2">
                            <span class="role-badge warga">
                                <i class="bi bi-people-fill"></i> Warga
                            </span>
                            <div class="small text-muted mt-1">warga / warga123</div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="text-center mt-4 text-white">
                <small>&copy; 2024 Sistem Layanan RT. All rights reserved.</small>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Auto dismiss alerts
        setTimeout(function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            });
        }, 5000);
    </script>
</body>
</html>