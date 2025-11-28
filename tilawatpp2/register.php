<?php
require_once 'includes/config.php';
require_once 'includes/auth.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'email' => sanitize_input($_POST['email'] ?? ''),
        'password' => $_POST['password'] ?? '',
        'confirm_password' => $_POST['confirm_password'] ?? '',
        'full_name' => sanitize_input($_POST['full_name'] ?? ''),
        'user_type' => sanitize_input($_POST['user_type'] ?? 'student'),
        'phone' => sanitize_input($_POST['phone'] ?? ''),
        'gender' => sanitize_input($_POST['gender'] ?? ''),
        'quran_certificate' => $_FILES['quran_certificate'] ?? null
    ];
    
    $result = register_user($pdo, $data);
    
    if ($result['success']) {
        redirect('dashboard.php');
    } else {
        $error = $result['message'];
    }
}

// Redirect if already logged in
if (is_logged_in()) {
    redirect('dashboard.php');
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>انشاء حساب - رتل معي</title>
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
            background-color: var(--muted-blue);
        }
        
        .form-title {
            font-size: 2rem;
            color: var(--white);
            margin-bottom: 0.5rem;
            text-align: center;
        }
        
        .form-subtitle {
            text-align: center;
            color: rgba(255, 255, 255, 0.9);
            margin-bottom: 2rem;
        }
        
        .form-label {
            color: var(--white);
        }
        
        .form-input,
        .form-select {
            background-color: var(--white);
        }
        
        .radio-group {
            display: flex;
            gap: 1rem;
            margin-top: 0.5rem;
        }
        
        .radio-option {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .radio-option input[type="radio"] {
            width: auto;
        }
        
        .radio-option label {
            margin: 0;
            color: var(--white);
            font-weight: normal;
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
                    <p style="font-size: 1.2rem;">انضم إلينا اليوم</p>
                </div>
            </div>
            <div class="auth-form-section">
                <h1 class="form-title">انشاء حساب جديد</h1>
                <p class="form-subtitle">املأ البيانات التالية للتسجيل</p>
                
                <?php if ($error): ?>
                    <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>
                
                <form method="POST" action="" enctype="multipart/form-data">
                    <div class="form-group">
                        <label class="form-label" for="full_name">الاسم واللقب</label>
                        <input type="text" id="full_name" name="full_name" class="form-input" required 
                               placeholder="أدخل اسمك الكامل" value="<?php echo htmlspecialchars($_POST['full_name'] ?? ''); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="email">البريد الإلكتروني</label>
                        <input type="email" id="email" name="email" class="form-input" required 
                               placeholder="أدخل بريدك الإلكتروني" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="phone">رقم الهاتف</label>
                        <input type="tel" id="phone" name="phone" class="form-input" 
                               placeholder="أدخل رقم هاتفك" value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="password">كلمة المرور</label>
                        <input type="password" id="password" name="password" class="form-input" required 
                               placeholder="أدخل كلمة المرور (6 أحرف على الأقل)" minlength="6">
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="confirm_password">تأكيد كلمة المرور</label>
                        <input type="password" id="confirm_password" name="confirm_password" class="form-input" required 
                               placeholder="أعد إدخال كلمة المرور" minlength="6">
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">الصفة: معلم / طالب</label>
                        <div class="radio-group">
                            <div class="radio-option">
                                <input type="radio" id="user_type_student" name="user_type" value="student" 
                                       <?php echo (!isset($_POST['user_type']) || $_POST['user_type'] === 'student') ? 'checked' : ''; ?>>
                                <label for="user_type_student">طالب</label>
                            </div>
                            <div class="radio-option">
                                <input type="radio" id="user_type_teacher" name="user_type" value="teacher"
                                       <?php echo (isset($_POST['user_type']) && $_POST['user_type'] === 'teacher') ? 'checked' : ''; ?>>
                                <label for="user_type_teacher">معلم</label>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="gender">الجنس <span style="color: #ff6b6b;">*</span></label>
                        <select id="gender" name="gender" class="form-select" required>
                            <option value="">اختر الجنس</option>
                            <option value="male" <?php echo (isset($_POST['gender']) && $_POST['gender'] === 'male') ? 'selected' : ''; ?>>ذكر</option>
                            <option value="female" <?php echo (isset($_POST['gender']) && $_POST['gender'] === 'female') ? 'selected' : ''; ?>>أنثى</option>
                        </select>
                    </div>
                    
                    <div class="form-group" id="certificate-group" style="display: none;">
                        <label class="form-label" for="quran_certificate">شهادة القرآن الكريم <span style="color: #ff6b6b;">*</span></label>
                        <input type="file" id="quran_certificate" name="quran_certificate" class="form-input" 
                               accept="image/*,.pdf" 
                               style="padding: 0.75rem; background-color: var(--white);">
                        <small style="color: rgba(255, 255, 255, 0.8); display: block; margin-top: 0.5rem;">
                            يُسمح برفع ملفات الصور (JPG, PNG, GIF) أو PDF. الحد الأقصى للحجم: 10 ميجابايت
                        </small>
                    </div>
                    
                    <button type="submit" class="btn btn-secondary btn-large" style="width: 100%; background-color: var(--white); color: var(--muted-blue);">انشاء الحساب</button>
                </form>
                
                <p class="text-center mt-3" style="color: var(--white);">
                    لديك حساب بالفعل؟ <a href="login.php" style="color: var(--white); text-decoration: underline;">تسجيل الدخول</a>
                </p>
                
                <p class="text-center mt-2">
                    <a href="index.php" style="color: rgba(255, 255, 255, 0.8); text-decoration: none;">← العودة للصفحة الرئيسية</a>
                </p>
            </div>
        </div>
    </div>
    <script>
        // Show/hide certificate field based on user type
        document.addEventListener('DOMContentLoaded', function() {
            const userTypeRadios = document.querySelectorAll('input[name="user_type"]');
            const certificateGroup = document.getElementById('certificate-group');
            const certificateInput = document.getElementById('quran_certificate');
            
            function toggleCertificateField() {
                const selectedType = document.querySelector('input[name="user_type"]:checked');
                if (selectedType && selectedType.value === 'teacher') {
                    certificateGroup.style.display = 'block';
                    certificateInput.setAttribute('required', 'required');
                } else {
                    certificateGroup.style.display = 'none';
                    certificateInput.removeAttribute('required');
                }
            }
            
            // Check initial state
            toggleCertificateField();
            
            // Add event listeners
            userTypeRadios.forEach(radio => {
                radio.addEventListener('change', toggleCertificateField);
            });
        });
    </script>
</body>
</html>


