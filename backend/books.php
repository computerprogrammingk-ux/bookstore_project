<?php
session_start();
require_once 'config.php';

$database = new Database();
$db = $database->getConnection();

$method = $_SERVER['REQUEST_METHOD'];

// التعامل مع رفع الملفات والبيانات من النماذج
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['title'])) {
    // التعامل مع البيانات من النموذج
    addBookFromForm($db, $_POST, $_FILES);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);

switch($method) {
    case 'GET':
        if (isset($_GET['id'])) {
            getBook($db, $_GET['id']);
        } else {
            getAllBooks($db);
        }
        break;
    case 'POST':
        addBook($db, $input);
        break;
    case 'PUT':
        if (isset($_GET['id'])) {
            updateBook($db, $_GET['id'], $input);
        } else {
            sendResponse(['error' => 'Book ID is required'], 400);
        }
        break;
    case 'DELETE':
        if (isset($_GET['id'])) {
            deleteBook($db, $_GET['id']);
        } else {
            sendResponse(['error' => 'Book ID is required'], 400);
        }
        break;
    default:
        sendResponse(['error' => 'Method not allowed'], 405);
}

function getAllBooks($db) {
    try {
        $search = isset($_GET['search']) ? validateInput($_GET['search']) : '';
        $category = isset($_GET['category']) ? validateInput($_GET['category']) : '';
        
        $query = "SELECT * FROM books WHERE 1=1";
        $params = [];
        
        if (!empty($search)) {
            $query .= " AND (title LIKE :search OR author LIKE :search)";
            $params[':search'] = "%$search%";
        }
        
        if (!empty($category)) {
            $query .= " AND category = :category";
            $params[':category'] = $category;
        }
        
        $query .= " ORDER BY created_at DESC";
        
        $stmt = $db->prepare($query);
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        $stmt->execute();
        
        $books = $stmt->fetchAll(PDO::FETCH_ASSOC);
        sendResponse(['books' => $books]);
    } catch(PDOException $e) {
        sendResponse(['error' => 'Database error: ' . $e->getMessage()], 500);
    }
}

function getBook($db, $id) {
    try {
        $query = "SELECT * FROM books WHERE id = :id";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        
        if ($stmt->rowCount() > 0) {
            $book = $stmt->fetch(PDO::FETCH_ASSOC);
            sendResponse(['book' => $book]);
        } else {
            sendResponse(['error' => 'Book not found'], 404);
        }
    } catch(PDOException $e) {
        sendResponse(['error' => 'Database error: ' . $e->getMessage()], 500);
    }
}

function addBookFromForm($db, $post_data, $files) {
    // التحقق من تسجيل الدخول
    if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
        header('Location: ../frontend/login.php?error=not_logged_in');
        exit;
    }

    // التحقق من البيانات المطلوبة
    if (empty($post_data['title']) || empty($post_data['author']) || empty($post_data['price'])) {
        header('Location: ../frontend/add-book.php?error=missing_fields');
        exit;
    }

    $title = validateInput($post_data['title']);
    $author = validateInput($post_data['author']);
    $price = floatval($post_data['price']);
    $category = isset($post_data['category']) ? validateInput($post_data['category']) : '';
    $description = isset($post_data['description']) ? validateInput($post_data['description']) : '';
    $stock_quantity = isset($post_data['stock_quantity']) ? intval($post_data['stock_quantity']) : 1;
    
    // معالجة الصورة
    $image_path = '';
    
    // إذا تم رفع ملف صورة
    if (isset($files['book_image']) && $files['book_image']['error'] === UPLOAD_ERR_OK) {
        $image_path = handleImageUpload($files['book_image']);
        if ($image_path === false) {
            header('Location: ../frontend/add-book.php?error=image_upload_failed');
            exit;
        }
    }
    // إذا تم إدخال رابط صورة
    elseif (!empty($post_data['image_url'])) {
        $image_path = validateInput($post_data['image_url']);
    }
    // استخدام الصورة الافتراضية
    else {
        $image_path = 'images/books/default-book.jpg';
    }

    try {
        $query = "INSERT INTO books (title, author, price, category, description, image, stock_quantity) 
                  VALUES (:title, :author, :price, :category, :description, :image, :stock_quantity)";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':title', $title);
        $stmt->bindParam(':author', $author);
        $stmt->bindParam(':price', $price);
        $stmt->bindParam(':category', $category);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':image', $image_path);
        $stmt->bindParam(':stock_quantity', $stock_quantity);

        if ($stmt->execute()) {
            header('Location: ../frontend/add-book.php?success=book_added');
        } else {
            header('Location: ../frontend/add-book.php?error=database_error');
        }
    } catch(PDOException $e) {
        error_log('Database error: ' . $e->getMessage());
        header('Location: ../frontend/add-book.php?error=database_error');
    }
}

function handleImageUpload($file) {
    $upload_dir = '../images/books/';
    
    // التحقق من وجود المجلد وإنشاؤه إذا لم يكن موجوداً
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0755, true);
    }
    
    // التحقق من نوع الملف
    $allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
    if (!in_array($file['type'], $allowed_types)) {
        return false;
    }
    
    // التحقق من حجم الملف (5MB كحد أقصى)
    if ($file['size'] > 5 * 1024 * 1024) {
        return false;
    }
    
    // إنشاء اسم فريد للملف
    $file_extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $new_filename = 'book_' . time() . '_' . rand(1000, 9999) . '.' . $file_extension;
    $target_path = $upload_dir . $new_filename;
    
    // نقل الملف
    if (move_uploaded_file($file['tmp_name'], $target_path)) {
        return 'images/books/' . $new_filename;
    }
    
    return false;
}

function addBook($db, $input) {
    if (!isset($input['title']) || !isset($input['author']) || !isset($input['price'])) {
        sendResponse(['error' => 'Title, author, and price are required'], 400);
    }

    $title = validateInput($input['title']);
    $author = validateInput($input['author']);
    $price = floatval($input['price']);
    $category = isset($input['category']) ? validateInput($input['category']) : '';
    $description = isset($input['description']) ? validateInput($input['description']) : '';
    $image = isset($input['image']) ? validateInput($input['image']) : 'images/books/default-book.jpg';
    $stock_quantity = isset($input['stock_quantity']) ? intval($input['stock_quantity']) : 1;

    try {
        $query = "INSERT INTO books (title, author, price, category, description, image, stock_quantity) 
                  VALUES (:title, :author, :price, :category, :description, :image, :stock_quantity)";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':title', $title);
        $stmt->bindParam(':author', $author);
        $stmt->bindParam(':price', $price);
        $stmt->bindParam(':category', $category);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':image', $image);
        $stmt->bindParam(':stock_quantity', $stock_quantity);

        if ($stmt->execute()) {
            $book_id = $db->lastInsertId();
            sendResponse([
                'success' => true,
                'message' => 'Book added successfully',
                'book_id' => $book_id
            ]);
        } else {
            sendResponse(['error' => 'Failed to add book'], 500);
        }
    } catch(PDOException $e) {
        sendResponse(['error' => 'Database error: ' . $e->getMessage()], 500);
    }
}

function updateBook($db, $id, $input) {
    try {
        $fields = [];
        $params = [':id' => $id];
        
        if (isset($input['title'])) {
            $fields[] = "title = :title";
            $params[':title'] = validateInput($input['title']);
        }
        if (isset($input['author'])) {
            $fields[] = "author = :author";
            $params[':author'] = validateInput($input['author']);
        }
        if (isset($input['price'])) {
            $fields[] = "price = :price";
            $params[':price'] = floatval($input['price']);
        }
        if (isset($input['category'])) {
            $fields[] = "category = :category";
            $params[':category'] = validateInput($input['category']);
        }
        if (isset($input['description'])) {
            $fields[] = "description = :description";
            $params[':description'] = validateInput($input['description']);
        }
        if (isset($input['image'])) {
            $fields[] = "image = :image";
            $params[':image'] = validateInput($input['image']);
        }
        if (isset($input['stock_quantity'])) {
            $fields[] = "stock_quantity = :stock_quantity";
            $params[':stock_quantity'] = intval($input['stock_quantity']);
        }
        
        if (empty($fields)) {
            sendResponse(['error' => 'No fields to update'], 400);
        }
        
        $query = "UPDATE books SET " . implode(', ', $fields) . " WHERE id = :id";
        $stmt = $db->prepare($query);
        
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        
        if ($stmt->execute()) {
            sendResponse(['success' => true, 'message' => 'Book updated successfully']);
        } else {
            sendResponse(['error' => 'Failed to update book'], 500);
        }
    } catch(PDOException $e) {
        sendResponse(['error' => 'Database error: ' . $e->getMessage()], 500);
    }
}

function deleteBook($db, $id) {
    try {
        $query = "DELETE FROM books WHERE id = :id";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':id', $id);
        
        if ($stmt->execute()) {
            sendResponse(['success' => true, 'message' => 'Book deleted successfully']);
        } else {
            sendResponse(['error' => 'Failed to delete book'], 500);
        }
    } catch(PDOException $e) {
        sendResponse(['error' => 'Database error: ' . $e->getMessage()], 500);
    }
}
?>

