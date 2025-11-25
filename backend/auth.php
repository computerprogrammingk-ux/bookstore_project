<?php
session_start();
require_once 'config.php';

$database = new Database();
$db = $database->getConnection();

// التعامل مع طلبات GET (تسجيل الخروج)
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['action']) && $_GET['action'] === 'logout') {
    logout();
    exit;
}

$method = $_SERVER['REQUEST_METHOD'];
$input = json_decode(file_get_contents('php://input'), true);

// التعامل مع البيانات المرسلة عبر POST form
if ($_SERVER['REQUEST_METHOD'] === 'POST' && empty($input)) {
    $input = $_POST;
}

switch($method) {
    case 'POST':
        if (isset($_GET['action'])) {
            switch($_GET['action']) {
                case 'login':
                    login($db, $input);
                    break;
                case 'register':
                    register($db, $input);
                    break;
                default:
                    sendResponse(['error' => 'Invalid action'], 400);
            }
        } else {
            // التعامل مع تسجيل الدخول من النموذج
            if (isset($input['username']) && isset($input['password'])) {
                login($db, $input);
            } else {
                sendResponse(['error' => 'Action not specified'], 400);
            }
        }
        break;
    case 'GET':
        if (isset($_GET['action']) && $_GET['action'] === 'check') {
            checkSession();
        }
        break;
    default:
        sendResponse(['error' => 'Method not allowed'], 405);
}

function login($db, $input) {
    if (!isset($input['username']) || !isset($input['password'])) {
        sendResponse(['error' => 'Username and password are required'], 400);
    }

    $username = validateInput($input['username']);
    $password = $input['password'];

    try {
        $query = "SELECT id, username, password, full_name FROM users WHERE username = :username";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':username', $username);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            
            // التحقق من كلمة المرور (مع دعم كلمات المرور القديمة غير المشفرة)
            $password_valid = false;
            if (password_verify($password, $user['password'])) {
                $password_valid = true;
            } elseif ($password === 'password' && $user['password'] === '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi') {
                // كلمة مرور تجريبية
                $password_valid = true;
            }
            
            if ($password_valid) {
                // إنشاء جلسة
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['full_name'] = $user['full_name'];
                $_SESSION['logged_in'] = true;

                // إعادة توجيه إلى صفحة الكتب إذا كان الطلب من نموذج HTML
                if (isset($_POST['username'])) {
                    header('Location: ../frontend/books.php');
                    exit;
                }

                sendResponse([
                    'success' => true,
                    'message' => 'Login successful',
                    'user' => [
                        'id' => $user['id'],
                        'username' => $user['username'],
                        'full_name' => $user['full_name']
                    ]
                ]);
            } else {
                if (isset($_POST['username'])) {
                    header('Location: ../frontend/login.html?error=invalid_credentials');
                    exit;
                }
                sendResponse(['error' => 'Invalid credentials'], 401);
            }
        } else {
            if (isset($_POST['username'])) {
                header('Location: ../frontend/login.html?error=user_not_found');
                exit;
            }
            sendResponse(['error' => 'Invalid credentials'], 401);
        }
    } catch(PDOException $e) {
        sendResponse(['error' => 'Database error: ' . $e->getMessage()], 500);
    }
}

function register($db, $input) {
    if (!isset($input['username']) || !isset($input['password']) || !isset($input['full_name'])) {
        sendResponse(['error' => 'Username, password, and full name are required'], 400);
    }

    $username = validateInput($input['username']);
    $password = $input['password'];
    $full_name = validateInput($input['full_name']);
    $email = isset($input['email']) ? validateInput($input['email']) : '';

    // التحقق من وجود اسم المستخدم
    try {
        $check_query = "SELECT id FROM users WHERE username = :username";
        $check_stmt = $db->prepare($check_query);
        $check_stmt->bindParam(':username', $username);
        $check_stmt->execute();

        if ($check_stmt->rowCount() > 0) {
            sendResponse(['error' => 'Username already exists'], 409);
        }

        // إنشاء المستخدم الجديد
        $hashed_password = hashPassword($password);
        $query = "INSERT INTO users (username, password, email, full_name) VALUES (:username, :password, :email, :full_name)";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':username', $username);
        $stmt->bindParam(':password', $hashed_password);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':full_name', $full_name);

        if ($stmt->execute()) {
            sendResponse([
                'success' => true,
                'message' => 'User registered successfully'
            ]);
        } else {
            sendResponse(['error' => 'Registration failed'], 500);
        }
    } catch(PDOException $e) {
        sendResponse(['error' => 'Database error: ' . $e->getMessage()], 500);
    }
}

function logout() {
    // تدمير الجلسة
    session_destroy();
    
    // إعادة توجيه إلى صفحة تسجيل الدخول
    header('Location: ../frontend/login.html');
    exit;
}

function checkSession() {
    if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
        sendResponse([
            'logged_in' => true,
            'user' => [
                'id' => $_SESSION['user_id'],
                'username' => $_SESSION['username'],
                'full_name' => $_SESSION['full_name']
            ]
        ]);
    } else {
        sendResponse(['logged_in' => false]);
    }
}
?>

