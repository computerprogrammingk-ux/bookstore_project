<?php
session_start();

// التحقق من تسجيل الدخول
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: login.php?error=not_logged_in');
    exit;
}

// رسائل النجاح/الخطأ من كويري سترنغ
$success_message = '';
$error_message   = '';

if (isset($_GET['success'])) {
    if ($_GET['success'] === 'book_added') {
        $success_message = 'تم إضافة الكتاب بنجاح!';
    }
}

if (isset($_GET['error'])) {
    $map = [
        'missing_fields'      => 'يرجى ملء جميع الحقول المطلوبة',
        'image_required'      => 'يرجى اختيار صورة للكتاب',
        'image_upload_failed' => 'فشل في رفع الصورة. تأكد من أن الملف صورة صحيحة وحجمه أقل من 5MB',
        'database_error'      => 'حدث خطأ في قاعدة البيانات. حاول مرة أخرى',
        'not_logged_in'       => 'يجب تسجيل الدخول أولاً لإضافة كتاب',
    ];
    $error_message = $map[$_GET['error']] ?? 'حدث خطأ غير معروف.';
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إضافة كتاب جديد - كتابي</title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        .add-book-container{max-width:900px;margin:32px auto;padding:24px;background:#fff;border-radius:16px;box-shadow:0 8px 30px rgba(0,0,0,.08)}
        .form-row{display:grid;grid-template-columns:1fr 1fr;gap:16px}
        .form-group{display:flex;flex-direction:column;margin-bottom:16px}
        .form-group label{margin-bottom:8px;font-weight:600}
        .form-group input,.form-group select,.form-group textarea{padding:12px;border:1px solid #ddd;border-radius:12px}
        .form-actions{display:flex;gap:12px;justify-content:flex-start;margin-top:12px}
        .btn-primary{background:#1e88e5;color:#fff;border:0;padding:12px 18px;border-radius:12px;cursor:pointer}
        .btn-secondary{background:#e0e0e0;color:#111;border:0;padding:12px 18px;border-radius:12px;cursor:pointer}
        .alert{padding:12px 16px;border-radius:12px;margin-bottom:16px}
        .alert-success{background:#e8f5e9;color:#2e7d32}
        .alert-error{background:#ffebee;color:#c62828}
        .image-preview{display:none;margin-top:8px}
        .image-preview img{max-width:200px;border-radius:12px;border:1px solid #eee}
        @media (max-width:720px){.form-row{grid-template-columns:1fr}}
    </style>
</head>
<body>
<header>
    <div class="container">
        <div class="logo">
            <img src="../images/logo.jpg" alt="شعار كتابي">
            <h1>كتابي</h1>
        </div>
        <nav>
            <ul>
                <li><a href="index.html">الرئيسية</a></li>
                <li><a href="books.html">الكتب</a></li>
                <li><a href="add-book.php" class="active">إضافة كتاب</a></li>
                <li><a href="cart.html">سلة التسوق</a></li>
                <li><a href="../backend/auth.php?action=logout">تسجيل الخروج</a></li>
            </ul>
        </nav>
    </div>
</header>

<main>
    <section class="add-book-page container">
        <div class="page-header">
            <h1>إضافة كتاب جديد</h1>
            <p>شارك كتابك المستعمل مع المجتمع</p>
        </div>

        <?php if (!empty($success_message)): ?>
            <div class="alert alert-success"><?php echo $success_message; ?></div>
        <?php endif; ?>

        <?php if (!empty($error_message)): ?>
            <div class="alert alert-error"><?php echo $error_message; ?></div>
        <?php endif; ?>

        <div class="add-book-container">
            <!-- مهم: enctype لرفع الملفات -->
            <form class="add-book-form" action="../backend/books.php" method="POST" enctype="multipart/form-data" id="addBookForm">
                <!-- تحديد حجم أقصى (طرف العميل) 5MB -->
                <input type="hidden" name="MAX_FILE_SIZE" value="<?php echo 5 * 1024 * 1024; ?>">

                <div class="form-row">
                    <div class="form-group">
                        <label for="title">عنوان الكتاب *</label>
                        <input type="text" id="title" name="title" required placeholder="ثلاثية غرناطة">
                    </div>

                    <div class="form-group">
                        <label for="author">المؤلف *</label>
                        <input type="text" id="author" name="author" required placeholder="رضوى عاشور">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="price">السعر (شيكل) *</label>
                        <input type="number" id="price" name="price" step="0.01" min="0" required placeholder="25.00">
                    </div>

                    <div class="form-group">
                        <label for="category">الفئة *</label>
                        <select id="category" name="category" required>
                            <option value="">اختر الفئة</option>
                            <option value="روايات">روايات</option>
                            <option value="تنمية بشرية">تنمية بشرية</option>
                            <option value="كتب أطفال">كتب أطفال</option>
                            <option value="كتب تاريخ">كتب تاريخ</option>
                            <option value="خيال علمي">خيال علمي</option>
                            <option value="كلاسيكيات">كلاسيكيات</option>
                            <option value="روايات مترجمة">روايات مترجمة</option>
                            <option value="روايات تاريخية">روايات تاريخية</option>
                            <option value="كتب دينية">كتب دينية</option>
                            <option value="كتب تعليمية">كتب تعليمية</option>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label for="description">وصف الكتاب</label>
                    <textarea id="description" name="description" placeholder="رواية تحكي قصة سقوط الأندلس..."></textarea>
                    <small>اكتب وصفاً واضحاً عن حالة الكتاب (جديد، مستعمل، إلخ)</small>
                </div>

                <!-- رفع صورة من الملفات فقط -->
                <div class="form-group">
                    <label for="book_image">صورة الكتاب (ملف) *</label>
                    <input type="file" id="book_image" name="book_image" accept="image/*" required>
                    <div class="image-preview" id="imagePreview">
                        <img id="previewImg" alt="معاينة الصورة">
                    </div>
                </div>

                <div class="form-group">
                    <label for="stock_quantity">الكمية المتاحة</label>
                    <input type="number" id="stock_quantity" name="stock_quantity" min="1" value="1">
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn-primary">إضافة الكتاب</button>
                    <button type="reset" class="btn-secondary" id="resetBtn">إعادة تعيين</button>
                </div>
            </form>
        </div>
    </section>
</main>

<footer>
    <div class="container">
        <p>&copy; 2025 كتابي. جميع الحقوق محفوظة.</p>
    </div>
</footer>

<script>
  // معاينة صورة من "ملف" فقط باستخدام Object URL
  const input = document.getElementById('book_image');
  const previewWrap = document.getElementById('imagePreview');
  const previewImg = document.getElementById('previewImg');
  const resetBtn = document.getElementById('resetBtn');

  input.addEventListener('change', (e) => {
    const file = e.target.files && e.target.files[0];
    if (!file) { previewWrap.style.display = 'none'; previewImg.removeAttribute('src'); return; }
    const url = URL.createObjectURL(file);
    previewImg.src = url;
    previewImg.onload = () => URL.revokeObjectURL(url); // تنظيف بعد التحميل
    previewImg.onerror = () => {
      previewWrap.style.display = 'none';
      previewImg.removeAttribute('src');
      alert('تعذّرت معاينة الصورة. جرّب ملفًا آخر.');
    };
    previewWrap.style.display = 'block';
  });

  resetBtn.addEventListener('click', () => {
    previewWrap.style.display = 'none';
    previewImg.removeAttribute('src');
  });

  // تحقق أساسي قبل الإرسال
  document.getElementById('addBookForm').addEventListener('submit', function(e) {
    const title = document.getElementById('title').value.trim();
    const author = document.getElementById('author').value.trim();
    const price = document.getElementById('price').value;
    const category = document.getElementById('category').value;
    const file = document.getElementById('book_image').files[0];

    if (!title || !author || !price || !category) {
      e.preventDefault(); alert('يرجى ملء جميع الحقول المطلوبة'); return false;
    }
    if (parseFloat(price) <= 0) {
      e.preventDefault(); alert('يرجى إدخال سعر صحيح'); return false;
    }
    if (!file) {
      e.preventDefault(); alert('يرجى اختيار صورة للكتاب'); return false;
    }
    return true;
  });
</script>
</body>
</html>
