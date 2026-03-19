<?php 
session_start(); 
require_once '../includes/db_connection.php'; 
require_once '../includes/functions.php';  

if (isLoggedIn()) {     
    header('Location: admin_dashboard.php');     
    exit; 
}  

$error = ''; 
if ($_SERVER['REQUEST_METHOD'] === 'POST') {     
    $username = trim($_POST['username'] ?? '');     
    $password = $_POST['password'] ?? '';      
    
    $stmt = $conn->prepare("SELECT * FROM admins WHERE username = ?");     
    $stmt->bind_param("s", $username);     
    $stmt->execute();     
    $result = $stmt->get_result();     
    $admin = $result->fetch_assoc();      
    
    if ($admin && password_verify($password, $admin['password'])) {         
        session_regenerate_id(true);         
        $_SESSION['admin_logged_in'] = true;         
        $_SESSION['admin_username'] = $username;         
        header('Location: admin_dashboard.php');         
        exit;     
    } else {         
        $error = 'Invalid username or password';     
    } 
} 
?> 
<!DOCTYPE html> 
<html lang="en"> 
<head>     
    <meta charset="UTF-8">     
    <meta name="viewport" content="width=device-width, initial-scale=1.0">     
    <title>Admin Login - Swarga Swara</title>     
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>         
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {             
            background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #f093fb 100%);             
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            position: relative;
            overflow-x: hidden;
        }
        
        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 1000"><defs><radialGradient id="a" cx="50%" cy="50%"><stop offset="0%" stop-color="white" stop-opacity="0.1"/><stop offset="100%" stop-color="white" stop-opacity="0"/></radialGradient></defs><circle cx="200" cy="200" r="100" fill="url(%23a)"/><circle cx="800" cy="300" r="150" fill="url(%23a)"/><circle cx="400" cy="700" r="120" fill="url(%23a)"/></svg>') no-repeat;
            background-size: cover;
            pointer-events: none;
        }
        
        .login-container {
            position: relative;
            z-index: 1;
        }
        
        .login-card {             
            backdrop-filter: blur(20px);
            background: rgba(255, 255, 255, 0.95);
            box-shadow: 0 25px 50px rgba(0,0,0,0.15), 
                       0 0 0 1px rgba(255,255,255,0.2);             
            border: none;             
            border-radius: 20px;
            overflow: hidden;
            transition: all 0.3s ease;
            animation: slideUp 0.6s ease-out;
        }
        
        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .login-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 35px 70px rgba(0,0,0,0.2);
        }
        
        .card-header {             
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);             
            color: white;             
            border-radius: 0;
            padding: 2rem 1.5rem;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        
        .card-header::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(45deg, transparent, rgba(255,255,255,0.1), transparent);
            transform: rotate(45deg);
            transition: all 0.6s;
        }
        
        .card-header:hover::before {
            animation: shine 1.5s ease-in-out;
        }
        
        @keyframes shine {
            0% { transform: translateX(-100%) translateY(-100%) rotate(45deg); }
            100% { transform: translateX(100%) translateY(100%) rotate(45deg); }
        }
        
        .card-header h4 {
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            text-shadow: 0 2px 4px rgba(0,0,0,0.2);
        }
        
        .card-header small {
            font-size: 0.9rem;
            opacity: 0.9;
            font-weight: 300;
        }
        
        .card-body {
            padding: 2.5rem;
            background: rgba(255,255,255,0.95);
        }
        
        .form-label {
            font-weight: 600;
            color: #495057;
            margin-bottom: 0.5rem;
            font-size: 0.9rem;
        }
        
        .form-control {
            border: 2px solid #e9ecef;
            border-radius: 12px;
            padding: 0.75rem 1rem;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: rgba(255,255,255,0.8);
        }
        
        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.25rem rgba(102, 126, 234, 0.15);
            background: white;
            transform: translateY(-1px);
        }
        
        .input-group {
            position: relative;
        }
        
        .input-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #6c757d;
            z-index: 3;
        }
        
        .form-control.with-icon {
            padding-left: 45px;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 12px;
            padding: 0.75rem 1.5rem;
            font-weight: 600;
            font-size: 1rem;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .btn-primary::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s;
        }
        
        .btn-primary:hover::before {
            left: 100%;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
            background: linear-gradient(135deg, #5a6fd8 0%, #6a4190 100%);
        }
        
        .btn-outline-secondary {
            border: 2px solid #6c757d;
            color: #6c757d;
            border-radius: 10px;
            padding: 0.5rem 1rem;
            transition: all 0.3s ease;
            font-weight: 500;
        }
        
        .btn-outline-secondary:hover {
            background: #6c757d;
            color: white;
            transform: translateY(-1px);
        }
        
        .alert-danger {
            background: linear-gradient(135deg, #ff6b6b, #ee5a52);
            color: white;
            border: none;
            border-radius: 12px;
            padding: 1rem;
            font-weight: 500;
            animation: shake 0.5s ease-in-out;
        }
        
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            75% { transform: translateX(5px); }
        }
        
        .default-creds {
            background: linear-gradient(135deg, #f8f9fa, #e9ecef);
            border-radius: 10px;
            padding: 0.75rem;
            font-size: 0.85rem;
            color: #6c757d;
            border-left: 4px solid #667eea;
        }
        
        .logo-icon {
            font-size: 2.5rem;
            margin-bottom: 0.5rem;
            background: linear-gradient(45deg, #ffd700, #ffed4e);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            text-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        .floating-elements {
            position: absolute;
            width: 100%;
            height: 100%;
            overflow: hidden;
            top: 0;
            left: 0;
            pointer-events: none;
        }
        
        .floating-note {
            position: absolute;
            color: rgba(255,255,255,0.1);
            font-size: 1.5rem;
            animation: float 6s ease-in-out infinite;
        }
        
        .floating-note:nth-child(1) { top: 20%; left: 10%; animation-delay: 0s; }
        .floating-note:nth-child(2) { top: 60%; right: 15%; animation-delay: 2s; }
        .floating-note:nth-child(3) { bottom: 30%; left: 20%; animation-delay: 4s; }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(10deg); }
        }
        
        @media (max-width: 768px) {
            .card-body {
                padding: 2rem 1.5rem;
            }
            
            .card-header {
                padding: 1.5rem;
            }
            
            .card-header h4 {
                font-size: 1.5rem;
            }
        }
    </style> 
</head> 
<body> 
    <div class="floating-elements">
        <div class="floating-note">♪</div>
        <div class="floating-note">♫</div>
        <div class="floating-note">♪</div>
    </div>
    
    <div class="container login-container">     
        <div class="row justify-content-center align-items-center" style="min-height: 100vh;">         
            <div class="col-md-4 col-lg-3">             
                <div class="card login-card">                 
                    <div class="card-header">
                        <div class="logo-icon">
                            <i class="fas fa-music"></i>
                        </div>                     
                        <h4 class="mb-0">Swarga Swara</h4>                     
                        <small>Admin Portal</small>                 
                    </div>                 
                    <div class="card-body">                     
                        <?php if ($error): ?>                         
                            <div class="alert alert-danger">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                <?php echo htmlspecialchars($error); ?>
                            </div>                     
                        <?php endif; ?>                      
                        
                        <form method="POST">                         
                            <div class="mb-3">                             
                                <label for="username" class="form-label">
                                    <i class="fas fa-user me-1"></i>
                                    Username
                                </label>
                                <div class="input-group">
                                    <i class="fas fa-user input-icon"></i>                             
                                    <input type="text" class="form-control with-icon" id="username" name="username"                                     
                                           value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>" 
                                           placeholder="Enter your username" required>
                                </div>                         
                            </div>                         
                            <div class="mb-4">                             
                                <label for="password" class="form-label">
                                    <i class="fas fa-lock me-1"></i>
                                    Password
                                </label>
                                <div class="input-group">
                                    <i class="fas fa-lock input-icon"></i>                             
                                    <input type="password" class="form-control with-icon" id="password" name="password" 
                                           placeholder="Enter your password" required>
                                </div>                         
                            </div>                         
                            <button type="submit" class="btn btn-primary w-100 mb-3">
                                <i class="fas fa-sign-in-alt me-2"></i>
                                Sign In
                            </button>                         
                        </form>                      
                        
                        <div class="default-creds mb-3">                         
                            <div class="d-flex align-items-center">
                                <i class="fas fa-info-circle me-2"></i>
                                <small><strong>Default:</strong> admin / admin123</small>
                            </div>                     
                        </div>                      
                        
                        <div class="text-center">                         
                            <a href="../index.php" class="btn btn-outline-secondary btn-sm">
                                <i class="fas fa-arrow-left me-1"></i>
                                Back to Home
                            </a>                         
                        </div>                 
                    </div>             
                </div>         
            </div>     
        </div> 
    </div>  
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Add smooth focus transitions
        document.querySelectorAll('.form-control').forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.style.transform = 'scale(1.02)';
            });
            
            input.addEventListener('blur', function() {
                this.parentElement.style.transform = 'scale(1)';
            });
        });
        
        // Add loading state to login button
        document.querySelector('form').addEventListener('submit', function() {
            const btn = this.querySelector('.btn-primary');
            btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Signing In...';
            btn.disabled = true;
        });
    </script>
</body> 
</html>