<?php
// Changes an order's status. Admins only.
require_once 'config.php';
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['admin_id'])) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Please log in as an admin.']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
    exit();
}

$order_id = filter_input(INPUT_POST, 'order_id', FILTER_VALIDATE_INT);
$status   = $_POST['status'] ?? '';
$allowed  = ['pending', 'delivered', 'cancelled'];

if (!$order_id || !in_array($status, $allowed, true)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid order ID or status.']);
    exit();
}

$stmt = $conn->prepare("UPDATE orders SET status = ? WHERE id = ?");
$stmt->bind_param("si", $status, $order_id);
$ok = $stmt->execute();
$stmt->close();

echo json_encode($ok ? ['success' => true] : ['success' => false, 'message' => 'Failed to update the order status.']);
