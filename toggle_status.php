<?php
require_once 'config/db.php';
require_once 'includes/functions.php';

header('Content-Type: application/json; charset=utf-8');

if (!isAdminLoggedIn()) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'غير مصرح لك بإجراء هذا التحديث.']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'طريقة الطلب غير مسموحة.']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
$id = isset($data['id']) ? (int)$data['id'] : 0;
$csrfToken = $data['csrf_token'] ?? '';

if (!verifyCsrfToken($csrfToken)) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'رمز التحقق غير صالح.']);
    exit;
}

if ($id <= 0) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'معرف غير صالح.']);
    exit;
}

$stmt = $pdo->prepare("SELECT availability FROM menu_items WHERE id = :id");
$stmt->execute([':id' => $id]);
$item = $stmt->fetch();

if (!$item) {
    http_response_code(404);
    echo json_encode(['success' => false, 'message' => 'العنصر غير موجود.']);
    exit;
}

$newStatus = ($item['availability'] === 'متوفر') ? 'غير متوفر' : 'متوفر';

$updateStmt = $pdo->prepare("UPDATE menu_items SET availability = :status WHERE id = :id");
$updateStmt->execute([
    ':status' => $newStatus,
    ':id'     => $id
]);

echo json_encode([
    'success'   => true,
    'newStatus' => $newStatus
]);
