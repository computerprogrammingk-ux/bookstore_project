<?php
session_start();

// إعادة توجيه إذا كان المستخدم مسجل دخوله بالفعل
if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
    header('Location: books.php');
    exit;
}

$error_message = '';
if (isset($_GET['error'])) {
    switch ($_GET['error']) {
        case 'invalid_credentials':
            $error_message = 'اسم المستخدم أو كلمة المرور غير صحيحة';
            break;
        case 'user_not_found':
            $error_message = 'المستخدم غير موجود';
            break;
        default:
            $error_message = 'حدث خطأ أثناء تسجيل الدخول';
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الدخول - كتابي</title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <div class="login-page">
        <div class="login-container">
            <div class="login-header">
                <div class="logo">
                    <img src="../images/logo.jpg" alt="شعار كتابي">
                    <h1>كتابي</h1>
                </div>
                <h2>مرحباً بك مرة أخرى</h2>
                <p>سجل دخولك للوصول إلى حسابك</p>
            </div>

            <?php if (!empty($error_message)): ?>
                <div class="alert alert-error">
                    <?php echo $error_message; ?>
                </div>
            <?php endif; ?>

            <form class="login-form" action="../backend/auth.php" method="POST">
                <div class="form-group">
                    <label for="username">اسم المستخدم</label>
                    <input type="text" id="username" name="username" required placeholder="أدخل اسم المستخدم">
                </div>

                <div class="form-group">
                    <label for="password">كلمة المرور</label>
                    <input type="password" id="password" name="password" required placeholder="أدخل كلمة المرور">
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn-primary">تسجيل الدخول</button>
                </div>
            </form>

            <div class="login-footer">
                <p>ليس لديك حساب؟ <a href="register.php">إنشاء حساب جديد</a></p>
                <p><a href="books.php">تصفح الكتب بدون تسجيل دخول</a></p>
            </div>

            <div class="demo-credentials">
                <h4>بيانات تجريبية:</h4>
                <p><strong>اسم المستخدم:</strong> admin</p>
                <p><strong>كلمة المرور:</strong> password</p>
            </div>
        </div>
    </div>

    <style>
        .login-page {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .login-container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(15px);
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            width: 100%;
            max-width: 400px;
        }

        .login-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .login-header .logo {
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
        }

        .login-header .logo img {
            height: 50px;
            margin-left: 10px;
        }

        .login-header h1 {
            color: #333;
            font-size: 1.8em;
            font-weight: 700;
        }

        .login-header h2 {
            color: #333;
            font-size: 1.4em;
            margin-bottom: 8px;
        }

        .login-header p {
            color: #666;
            font-size: 0.95em;
        }

        .login-footer {
            text-align: center;
            margin-top: 20px;
        }

        .login-footer p {
            margin: 10px 0;
            color: #666;
        }

        .login-footer a {
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
        }

        .login-footer a:hover {
            color: #764ba2;
        }

        .demo-credentials {
            background: rgba(102, 126, 234, 0.1);
            padding: 15px;
            border-radius: 8px;
            margin-top: 20px;
            text-align: center;
        }

        .demo-credentials h4 {
            color: #333;
            margin-bottom: 10px;
        }

        .demo-credentials p {
            margin: 5px 0;
            color: #555;
            font-size: 0.9em;
        }
    </style>
</body>
</html>

