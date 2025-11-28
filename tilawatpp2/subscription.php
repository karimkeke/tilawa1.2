<?php
require_once 'includes/config.php';
require_once 'includes/auth.php';

require_login();
$user = get_logged_in_user($pdo);

if (!$user) {
    redirect('login.php');
}

// Get all subscription packages
$stmt = $pdo->prepare("SELECT * FROM subscriptions ORDER BY price ASC");
$stmt->execute();
$packages = $stmt->fetchAll();

// Get current subscription
$current_subscription = get_subscription_status($pdo, $user['id']);

$message = '';
if (isset($_SESSION['subscription_message'])) {
    $message = $_SESSION['subscription_message'];
    unset($_SESSION['subscription_message']);
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>الاشتراكات - رتل معي</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/dashboard.css">
    <link rel="stylesheet" href="assets/css/animations.css">
    <style>
        .subscription-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem;
        }
        
        .packages-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 2rem;
            margin-top: 2rem;
        }
        
        .package-card {
            background-color: var(--white);
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 4px 15px var(--shadow);
            text-align: center;
            transition: all 0.3s ease;
            position: relative;
        }
        
        .package-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px var(--shadow);
        }
        
        .package-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
        }
        
        .package-name {
            font-size: 1.5rem;
            color: var(--dark-blue);
            margin-bottom: 1rem;
            font-weight: 600;
        }
        
        .package-duration {
            color: var(--text-light);
            margin-bottom: 1.5rem;
        }
        
        .package-price {
            font-size: 2rem;
            color: var(--primary-green);
            font-weight: 700;
            margin-bottom: 0.5rem;
        }
        
        .package-features {
            text-align: right;
            margin: 1.5rem 0;
            min-height: 150px;
        }
        
        .package-features ul {
            list-style: none;
            padding: 0;
        }
        
        .package-features li {
            padding: 0.5rem 0;
            color: var(--text-light);
        }
        
        .package-features li:before {
            content: "✓ ";
            color: var(--secondary-green);
            font-weight: bold;
            margin-left: 0.5rem;
        }
        
        .subscribe-btn {
            width: 100%;
            padding: 1rem;
            margin-top: 1rem;
        }
        
        .current-badge {
            position: absolute;
            top: 1rem;
            left: 1rem;
            background-color: var(--secondary-green);
            color: var(--white);
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
        }
        
        .payment-form {
            background-color: var(--white);
            border-radius: 15px;
            padding: 2rem;
            margin-top: 2rem;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
            display: none;
        }
        
        .payment-form.active {
            display: block;
        }
        
        @media (max-width: 968px) {
            .packages-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="dashboard-header">
        <div class="header-left">
            <a href="dashboard.php" class="brand">
                <img src="assets/logo.svg" alt="رتل معي" class="brand-logo">
                <span class="brand-name"><?php echo $user['user_type'] === 'teacher' ? 'لوحة المعلم' : 'لوحة الطالب'; ?></span>
            </a>
        </div>
        <div class="header-center">
            <nav class="header-nav">
                <a href="dashboard.php" class="nav-link">الرئيسية</a>
                <?php if ($user['user_type'] === 'teacher'): ?>
                    <a href="recitation.php?view=students" class="nav-link">الطلبة</a>
                    <a href="groups.php" class="nav-link">المجموعات</a>
                    <a href="progress.php?view=reports" class="nav-link">التقارير</a>
                <?php else: ?>
                    <a href="recitation.php" class="nav-link">التلاوة</a>
                    <a href="progress.php" class="nav-link">التقدم</a>
                    <a href="my_groups.php" class="nav-link">مجموعاتي</a>
                    <a href="resources.php" class="nav-link">الموارد</a>
                <?php endif; ?>
            </nav>
        </div>
        <div class="header-right">
            <div class="notifications-container" style="position: relative; z-index: 1002;">
                <button class="icon-btn bell-icon" id="notificationsBtn" title="الإشعارات" aria-label="الإشعارات"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 8a6 6 0 0 1 12 0v5l2 2H4l2-2V8"/><path d="M10 21h4"/></svg></button>
                <div class="notifications-dropdown" id="notificationsDropdown">
                    <div class="notifications-header">الإشعارات</div>
                    <div class="notifications-list" id="notificationsList">
                        <div class="notification-item">لا توجد إشعارات جديدة</div>
                    </div>
                </div>
            </div>
            <div class="user-menu-container">
                <button class="icon-btn user-icon" id="userMenuBtn" title="الملف الشخصي" aria-label="الملف الشخصي"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M5 20c0-4 3-7 7-7s7 3 7 7"/></svg></button>
                <div class="user-menu-dropdown" id="userMenuDropdown">
                    <a href="dashboard.php" class="dropdown-item">الملف الشخصي</a>
                    <a href="subscription.php" class="dropdown-item">الاشتراكات</a>
                    <a href="includes/auth.php?logout=1" class="dropdown-item logout-link">تسجيل الخروج</a>
                </div>
            </div>
            <a href="includes/auth.php?logout=1" class="logout-btn" title="تسجيل الخروج" onclick="return confirm('هل أنت متأكد من تسجيل الخروج؟')" aria-label="تسجيل الخروج"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 17l5-5-5-5"/><path d="M15 12H3"/><path d="M19 21V3"/></svg></a>
        </div>
    </div>
    
    <div class="subscription-container">
        <div style="text-align: center; margin-bottom: 2rem;">
            <h1 style="color: var(--dark-blue); margin-bottom: 0.5rem;">رتل معي</h1>
            <p style="font-size: 1.2rem; color: var(--text-light);">اختر نظام الاشتراك المناسب لك</p>
        </div>
        
        <?php 
        // Check if subscription is required
        $subscription_required = isset($_GET['required']) || isset($_SESSION['subscription_required']);
        if ($subscription_required) {
            unset($_SESSION['subscription_required']);
        }
        ?>
        
        <?php if ($subscription_required): ?>
            <div class="alert alert-error" style="background: #f8d7da; color: #721c24; border: 2px solid #f5c6cb; padding: 1.5rem; border-radius: 10px; margin-bottom: 2rem; text-align: center;">
                <h3 style="margin-bottom: 0.5rem; color: #721c24;">⚠️ انتهت فترة التجربة</h3>
                <p style="font-size: 1.1rem; font-weight: 600; margin: 0;">
                    يجب الاشتراك في إحدى الباقات للمتابعة في استخدام المنصة
                </p>
            </div>
        <?php endif; ?>
        
        <?php if ($message): ?>
            <div class="alert alert-<?php echo strpos($message, 'نجاح') !== false ? 'success' : 'info'; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>
        
        <div class="packages-grid">
            <?php 
            $icons = ['💎', '🍃', '🌙'];
            foreach ($packages as $index => $package): 
                $is_current = $current_subscription && $current_subscription['subscription_id'] == $package['id'];
                $durations = [
                    30 => 'شهري - 30 يوم',
                    90 => 'فصلي - 3 أشهر',
                    365 => 'سنوي - 12 شهر'
                ];
                $duration_text = $durations[$package['duration_days']] ?? $package['duration_days'] . ' يوم';
            ?>
            <div class="package-card">
                <?php if ($is_current): ?>
                    <span class="current-badge">اشتراكك الحالي</span>
                <?php endif; ?>
                
                <div class="package-icon"><?php echo $icons[$index % 3]; ?></div>
                <div class="package-name"><?php echo htmlspecialchars($package['name_ar']); ?></div>
                <div class="package-duration"><?php echo $duration_text; ?></div>
                <div class="package-price"><?php echo number_format($package['price'], 2); ?> دج</div>
                
                <div class="package-features">
                    <?php if ($package['features']): ?>
                        <ul>
                            <?php 
                            $features = explode(',', $package['features']);
                            foreach ($features as $feature): 
                            ?>
                                <li><?php echo htmlspecialchars(trim($feature)); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                </div>
                
                <?php if (!$is_current): ?>
                    <button class="btn btn-primary subscribe-btn" onclick="showPaymentForm(<?php echo $package['id']; ?>, '<?php echo htmlspecialchars($package['name_ar']); ?>', <?php echo $package['price']; ?>)">
                        اشترك الآن
                    </button>
                <?php else: ?>
                    <button class="btn btn-outline subscribe-btn" disabled>
                        مشترك حالياً
                    </button>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        </div>
        
        <div id="paymentForm" class="payment-form">
            <h2 style="margin-bottom: 1.5rem; color: var(--dark-blue);">تفعيل الاشتراك</h2>
            <form method="POST" action="api/subscribe.php">
                <input type="hidden" id="subscription_id" name="subscription_id" value="">
                
                <div class="form-group">
                    <label class="form-label">الباقة المختارة</label>
                    <div id="selectedPackage" style="padding: 1rem; background-color: var(--cream-bg); border-radius: 10px; font-weight: 600;"></div>
                </div>
                
                <div class="form-group">
                    <label class="form-label">طريقة الدفع (تجريبي)</label>
                    <select name="payment_method" class="form-select" required>
                        <option value="mock">دفع تجريبي (لا يوجد دفع حقيقي)</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label class="form-label">رقم البطاقة (تجريبي)</label>
                    <input type="text" name="card_number" class="form-input" placeholder="1234 5678 9012 3456" 
                           pattern="[0-9\s]{13,19}" required>
                </div>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div class="form-group">
                        <label class="form-label">تاريخ الانتهاء</label>
                        <input type="text" name="expiry" class="form-input" placeholder="MM/YY" 
                               pattern="[0-9]{2}/[0-9]{2}" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">CVV</label>
                        <input type="text" name="cvv" class="form-input" placeholder="123" 
                               pattern="[0-9]{3}" required>
                    </div>
                </div>
                
                <div class="alert alert-info" style="margin-bottom: 1rem;">
                    <strong>ملاحظة:</strong> هذا نظام دفع تجريبي. لن يتم خصم أي مبلغ حقيقي من بطاقتك.
                </div>
                
                <div style="display: flex; gap: 1rem;">
                    <button type="submit" class="btn btn-primary btn-large" style="flex: 1;">تأكيد الاشتراك</button>
                    <button type="button" class="btn btn-outline btn-large" onclick="hidePaymentForm()" style="flex: 1;">إلغاء</button>
                </div>
            </form>
        </div>
        
        <div style="text-align: center; margin-top: 3rem; padding: 1.5rem; background-color: var(--cream-bg); border-radius: 10px;">
            <p style="color: var(--text-light);">
                سيتم تفعيل اشتراكك خلال 24 ساعة من تأكيد الدفع
            </p>
        </div>
    </div>
    
    <script>
        function showPaymentForm(subscriptionId, packageName, price) {
            document.getElementById('subscription_id').value = subscriptionId;
            document.getElementById('selectedPackage').textContent = packageName + ' - ' + price.toFixed(2) + ' دج';
            document.getElementById('paymentForm').classList.add('active');
            document.getElementById('paymentForm').scrollIntoView({ behavior: 'smooth' });
        }
        
        function hidePaymentForm() {
            document.getElementById('paymentForm').classList.remove('active');
        }
    </script>
    <script src="assets/js/main.js"></script>
    <script src="assets/js/dashboard.js"></script>
</body>
</html>

