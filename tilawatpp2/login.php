<?php
require_once 'includes/config.php';
require_once 'includes/auth.php';

$error = '';
$success = '';

// Check for logout message
if (isset($_SESSION['logout_message'])) {
    $success = $_SESSION['logout_message'];
    unset($_SESSION['logout_message']);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize_input($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    
    $result = login_user($pdo, $email, $password);
    
    if ($result['success']) {
        $user = $result['user'];
        if ($user['user_type'] === 'admin') {
            redirect('admin/index.php');
        } else {
            redirect('dashboard.php');
        }
    } else {
        $error = $result['message'];
    }
}

// Redirect if already logged in
if (is_logged_in()) {
    $user = get_logged_in_user($pdo);
    if ($user['user_type'] === 'admin') {
        redirect('admin/index.php');
    } else {
        redirect('dashboard.php');
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الدخول - رتل معي</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .auth-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            background: linear-gradient(135deg, var(--cream-bg) 0%, var(--light-blue) 100%);
        }
        
        .auth-card {
            background-color: var(--white);
            border-radius: 20px;
            box-shadow: 0 10px 40px var(--shadow);
            overflow: hidden;
            max-width: 1000px;
            width: 100%;
            display: grid;
            grid-template-columns: 1fr 1fr;
        }
        
        .auth-illustration {
            background: linear-gradient(135deg, var(--muted-blue) 0%, var(--light-blue) 100%);
            padding: 3rem;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }
        
        .illustration-content {
            text-align: center;
            color: var(--white);
        }
        
        .illustration-content h2 {
            color: var(--white);
            font-size: 2rem;
            margin-bottom: 1rem;
        }
        
        .auth-form-section {
            padding: 3rem;
        }
        
        .form-title {
            font-size: 2rem;
            color: var(--dark-blue);
            margin-bottom: 0.5rem;
            text-align: center;
        }
        
        .form-subtitle {
            text-align: center;
            color: var(--text-light);
            margin-bottom: 2rem;
        }
        
        @media (max-width: 768px) {
            .auth-card {
                grid-template-columns: 1fr;
            }
            
            .auth-illustration {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-illustration">
                <div class="illustration-content">
                    <h2>رتل معي</h2>
                    <p style="font-size: 1.2rem;">مرحباً بعودتك</p>
                </div>
            </div>
            <div class="auth-form-section">
                <h1 class="form-title">تسجيل الدخول</h1>
                <p class="form-subtitle">سجل دخولك للوصول إلى حسابك</p>
                
                <?php if ($error): ?>
                    <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>
                
                <?php if ($success): ?>
                    <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
                <?php endif; ?>
                
                <form method="POST" action="">
                    <div class="form-group">
                        <label class="form-label" for="email">البريد الإلكتروني</label>
                        <input type="email" id="email" name="email" class="form-input" required 
                               placeholder="أدخل بريدك الإلكتروني" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="password">كلمة المرور</label>
                        <input type="password" id="password" name="password" class="form-input" required 
                               placeholder="أدخل كلمة المرور">
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-large" style="width: 100%;">تسجيل الدخول</button>
                </form>
                
                <p class="text-center mt-3">
                    ليس لديك حساب؟ <a href="register.php" style="color: var(--muted-blue); text-decoration: none;">انشاء حساب جديد</a>
                </p>
                
                <p class="text-center mt-2">
                    <a href="index.php" style="color: var(--text-light); text-decoration: none;">← العودة للصفحة الرئيسية</a>
                </p>
            </div>
        </div>
    </div>
</body>
</html>

