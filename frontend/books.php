<?php
require_once '../backend/config.php';

// الاتصال بقاعدة البيانات
$database = new Database();
$conn = $database->getConnection();

// التقاط عوامل التصفية
$search   = isset($_GET['search'])   ? validateInput($_GET['search'])   : '';
$category = isset($_GET['category']) ? validateInput($_GET['category']) : '';

// بناء الاستعلام
$query  = "SELECT * FROM books WHERE 1=1";
$params = [];

if (!empty($search)) {
    $query .= " AND (title LIKE :search OR author LIKE :search)";
    $params[':search'] = "%$search%";
}

if (!empty($category)) {
    $query .= " AND category = :category";
    $params[':category'] = $category;
}

// استخدم created_at إن كان موجوداً، وإلا id
$query .= " ORDER BY id DESC";

try {
    $stmt = $conn->prepare($query);
    foreach ($params as $key => $value) {
        $stmt->bindValue($key, $value);
    }
    $stmt->execute();
    $books = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $books = [];
    $error_message = "خطأ في جلب البيانات: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>الكتب - كتابي</title>
  <link rel="stylesheet" href="css/style.css"/>
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700&display=swap" rel="stylesheet">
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
        <li><a href="books.php" class="active">الكتب</a></li>
        <li><a href="add-book.php">إضافة كتاب</a></li>
        <li><a href="cart.html">سلة التسوق</a></li>
        <li><a href="login.html">تسجيل الدخول</a></li>
      </ul>
    </nav>
  </div>
</header>

<main>
  <section class="books-page container">
    <div class="page-header">
      <h1>جميع الكتب</h1>
      <p>اكتشف مجموعتنا الواسعة من الكتب المستعملة بأسعار رمزية</p>
    </div>

    <div class="search-filters">
      <form method="GET" class="search-form">
        <div class="search-bar">
          <input type="text" name="search" id="searchInput" placeholder="ابحث عن كتاب أو مؤلف..." value="<?php echo htmlspecialchars($search); ?>">
          <button type="submit">بحث</button>
        </div>

        <div class="filters">
          <div class="filter-group">
            <label for="categoryFilter">الفئة:</label>
            <select name="category" id="categoryFilter" onchange="this.form.submit()">
              <option value="">جميع الفئات</option>
              <option value="روايات"           <?php echo $category === 'روايات' ? 'selected' : ''; ?>>روايات</option>
              <option value="تنمية بشرية"       <?php echo $category === 'تنمية بشرية' ? 'selected' : ''; ?>>تنمية بشرية</option>
              <option value="كتب أطفال"         <?php echo $category === 'كتب أطفال' ? 'selected' : ''; ?>>كتب أطفال</option>
              <option value="كتب تاريخ"         <?php echo $category === 'كتب تاريخ' ? 'selected' : ''; ?>>كتب تاريخ</option>
              <option value="خيال علمي"         <?php echo $category === 'خيال علمي' ? 'selected' : ''; ?>>خيال علمي</option>
              <option value="كلاسيكيات"         <?php echo $category === 'كلاسيكيات' ? 'selected' : ''; ?>>كلاسيكيات</option>
              <option value="روايات مترجمة"     <?php echo $category === 'روايات مترجمة' ? 'selected' : ''; ?>>روايات مترجمة</option>
              <option value="روايات تاريخية"    <?php echo $category === 'روايات تاريخية' ? 'selected' : ''; ?>>روايات تاريخية</option>
              <option value="كتب دينية"         <?php echo $category === 'كتب دينية' ? 'selected' : ''; ?>>كتب دينية</option>
              <option value="كتب تعليمية"       <?php echo $category === 'كتب تعليمية' ? 'selected' : ''; ?>>كتب تعليمية</option>
            </select>
          </div>
        </div>
      </form>
    </div>

    <?php if (isset($error_message)): ?>
      <div class="alert alert-error">
        <?php echo $error_message; ?>
      </div>
    <?php endif; ?>

    <div class="books-grid" id="booksGrid">
      <?php if (empty($books)): ?>
        <div class="no-books">
          <h3>لا توجد كتب متاحة</h3>
          <p>جرب البحث بكلمات مختلفة أو تصفح جميع الفئات</p>
        </div>
      <?php else: ?>
        <?php foreach ($books as $book): ?>
          <?php
            // مسار الصورة من قاعدة البيانات (أو الافتراضي عند العرض فقط)
            $rawImg = !empty($book['image']) ? $book['image'] : 'images/books/default-book.jpg';
            // مسار جذري يبدأ من جذر الموقع (يتجنب مشاكل ../)
            $imgSrc = (preg_match('~^https?://|^/~', $rawImg)) ? $rawImg : '/' . ltrim($rawImg, '/');
          ?>
          <div class="book-card" data-category="<?php echo htmlspecialchars($book['category']); ?>">
            <div class="book-image">
              <img
                src="<?php echo htmlspecialchars($imgSrc); ?>"
                alt="<?php echo htmlspecialchars($book['title']); ?>"
                onerror="this.onerror=null; this.src='/images/books/default-book.jpg';"
              />
            </div>
            <div class="book-info">
              <h3 class="book-title"><?php echo htmlspecialchars($book['title']); ?></h3>
              <p class="book-author"><?php echo htmlspecialchars($book['author']); ?></p>
              <p class="book-category"><?php echo htmlspecialchars($book['category']); ?></p>
              <?php if (!empty($book['description'])): ?>
                <p class="book-description">
                  <?php echo htmlspecialchars(mb_substr($book['description'], 0, 100, 'UTF-8')) . '...'; ?>
                </p>
              <?php endif; ?>
              <div class="book-price">
                <span class="price"><?php echo number_format((float)$book['price'], 2); ?> ريال</span>
              </div>
              <div class="book-actions">
                <button class="btn-primary" onclick="addToCart(<?php echo (int)$book['id']; ?>)">أضف إلى السلة</button>
                <button class="btn-secondary" onclick="viewBookDetails(<?php echo (int)$book['id']; ?>)">التفاصيل</button>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </section>
</main>

<footer>
  <div class="container">
    <p>&copy; 2025 كتابي. جميع الحقوق محفوظة.</p>
  </div>
</footer>

<script>
function addToCart(bookId) {
  fetch('../backend/cart.php', {
    method: 'POST',
    headers: {'Content-Type': 'application/json'},
    body: JSON.stringify({ action: 'add', book_id: bookId, quantity: 1 })
  })
  .then(r => r.json())
  .then(data => {
    if (data.success) alert('تم إضافة الكتاب إلى السلة بنجاح!');
    else alert('حدث خطأ: ' + (data.message || 'غير معروف'));
  })
  .catch(err => {
    console.error(err);
    alert('حدث خطأ في الاتصال');
  });
}

function viewBookDetails(bookId) {
  alert('عرض تفاصيل الكتاب رقم: ' + bookId);
}
</script>
</body>
</html>
