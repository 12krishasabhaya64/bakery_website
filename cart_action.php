<?php
require_once 'includes/db.php';

header('Content-Type: application/json');

$action = $_POST['action'] ?? '';

switch ($action) {
    case 'add':
        $id = (int)$_POST['id'];
        $name = strip_tags($_POST['name'] ?? '');
        $price = (float)$_POST['price'];
        $emoji = strip_tags($_POST['image'] ?? '');
        $qty = max(1, (int)($_POST['qty'] ?? 1));
        addToCartSession($id, $name, $price, $emoji, $qty);
        echo json_encode(['success' => true, 'count' => getCartCount(), 'total' => getCartTotal()]);
        break;

    case 'update':
        $id = (int)$_POST['id'];
        $qty = max(1, (int)$_POST['qty']);
        updateCartQuantity($id, $qty);
        echo json_encode(['success' => true, 'count' => getCartCount(), 'total' => getCartTotal()]);
        break;

    case 'remove':
        $id = (int)$_POST['id'];
        removeFromCart($id);
        echo json_encode(['success' => true, 'count' => getCartCount(), 'total' => getCartTotal()]);
        break;

    case 'clear':
        clearCart();
        echo json_encode(['success' => true, 'count' => 0, 'total' => 0]);
        break;

    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
}
?>
