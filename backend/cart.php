<?php
require_once 'config.php';
session_start();

$database = new Database();
$db = $database->getConnection();

$method = $_SERVER['REQUEST_METHOD'];
$input = json_decode(file_get_contents('php://input'), true);

// التحقق من تسجيل الدخول
if (!isset($_SESSION['user_id'])) {
    sendResponse(['error' => 'User not logged in'], 401);
}

$user_id = $_SESSION['user_id'];

switch($method) {
    case 'GET':
        getCart($db, $user_id);
        break;
    case 'POST':
        addToCart($db, $user_id, $input);
        break;
    case 'PUT':
        updateCartItem($db, $user_id, $input);
        break;
    case 'DELETE':
        if (isset($_GET['book_id'])) {
            removeFromCart($db, $user_id, $_GET['book_id']);
        } else {
            clearCart($db, $user_id);
        }
        break;
    default:
        sendResponse(['error' => 'Method not allowed'], 405);
}

function getCart($db, $user_id) {
    try {
        $query = "SELECT c.id, c.quantity, b.id as book_id, b.title, b.author, b.price, b.image 
                  FROM cart c 
                  JOIN books b ON c.book_id = b.id 
                  WHERE c.user_id = :user_id 
                  ORDER BY c.created_at DESC";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':user_id', $user_id);
        $stmt->execute();
        
        $cart_items = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        $total = 0;
        foreach ($cart_items as &$item) {
            $item['subtotal'] = $item['price'] * $item['quantity'];
            $total += $item['subtotal'];
        }
        
        sendResponse([
            'cart_items' => $cart_items,
            'total' => $total
        ]);
    } catch(PDOException $e) {
        sendResponse(['error' => 'Database error: ' . $e->getMessage()], 500);
    }
}

function addToCart($db, $user_id, $input) {
    if (!isset($input['book_id'])) {
        sendResponse(['error' => 'Book ID is required'], 400);
    }

    $book_id = intval($input['book_id']);
    $quantity = isset($input['quantity']) ? intval($input['quantity']) : 1;

    try {
        // التحقق من وجود الكتاب
        $book_query = "SELECT id FROM books WHERE id = :book_id";
        $book_stmt = $db->prepare($book_query);
        $book_stmt->bindParam(':book_id', $book_id);
        $book_stmt->execute();
        
        if ($book_stmt->rowCount() == 0) {
            sendResponse(['error' => 'Book not found'], 404);
        }

        // التحقق من وجود العنصر في السلة
        $check_query = "SELECT id, quantity FROM cart WHERE user_id = :user_id AND book_id = :book_id";
        $check_stmt = $db->prepare($check_query);
        $check_stmt->bindParam(':user_id', $user_id);
        $check_stmt->bindParam(':book_id', $book_id);
        $check_stmt->execute();

        if ($check_stmt->rowCount() > 0) {
            // تحديث الكمية
            $existing_item = $check_stmt->fetch(PDO::FETCH_ASSOC);
            $new_quantity = $existing_item['quantity'] + $quantity;
            
            $update_query = "UPDATE cart SET quantity = :quantity WHERE id = :id";
            $update_stmt = $db->prepare($update_query);
            $update_stmt->bindParam(':quantity', $new_quantity);
            $update_stmt->bindParam(':id', $existing_item['id']);
            $update_stmt->execute();
        } else {
            // إضافة عنصر جديد
            $insert_query = "INSERT INTO cart (user_id, book_id, quantity) VALUES (:user_id, :book_id, :quantity)";
            $insert_stmt = $db->prepare($insert_query);
            $insert_stmt->bindParam(':user_id', $user_id);
            $insert_stmt->bindParam(':book_id', $book_id);
            $insert_stmt->bindParam(':quantity', $quantity);
            $insert_stmt->execute();
        }

        sendResponse(['success' => true, 'message' => 'Item added to cart']);
    } catch(PDOException $e) {
        sendResponse(['error' => 'Database error: ' . $e->getMessage()], 500);
    }
}

function updateCartItem($db, $user_id, $input) {
    if (!isset($input['book_id']) || !isset($input['quantity'])) {
        sendResponse(['error' => 'Book ID and quantity are required'], 400);
    }

    $book_id = intval($input['book_id']);
    $quantity = intval($input['quantity']);

    if ($quantity <= 0) {
        removeFromCart($db, $user_id, $book_id);
        return;
    }

    try {
        $query = "UPDATE cart SET quantity = :quantity WHERE user_id = :user_id AND book_id = :book_id";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':quantity', $quantity);
        $stmt->bindParam(':user_id', $user_id);
        $stmt->bindParam(':book_id', $book_id);

        if ($stmt->execute()) {
            sendResponse(['success' => true, 'message' => 'Cart item updated']);
        } else {
            sendResponse(['error' => 'Failed to update cart item'], 500);
        }
    } catch(PDOException $e) {
        sendResponse(['error' => 'Database error: ' . $e->getMessage()], 500);
    }
}

function removeFromCart($db, $user_id, $book_id) {
    try {
        $query = "DELETE FROM cart WHERE user_id = :user_id AND book_id = :book_id";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':user_id', $user_id);
        $stmt->bindParam(':book_id', $book_id);

        if ($stmt->execute()) {
            sendResponse(['success' => true, 'message' => 'Item removed from cart']);
        } else {
            sendResponse(['error' => 'Failed to remove item from cart'], 500);
        }
    } catch(PDOException $e) {
        sendResponse(['error' => 'Database error: ' . $e->getMessage()], 500);
    }
}

function clearCart($db, $user_id) {
    try {
        $query = "DELETE FROM cart WHERE user_id = :user_id";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':user_id', $user_id);

        if ($stmt->execute()) {
            sendResponse(['success' => true, 'message' => 'Cart cleared']);
        } else {
            sendResponse(['error' => 'Failed to clear cart'], 500);
        }
    } catch(PDOException $e) {
        sendResponse(['error' => 'Database error: ' . $e->getMessage()], 500);
    }
}
?>
