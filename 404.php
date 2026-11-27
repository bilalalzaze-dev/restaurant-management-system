<?php
http_response_code(404);
require_once 'includes/functions.php';
$pageTitle = 'الصفحة غير موجودة';
require_once 'includes/header.php';
?>

<div class="empty-state error-page-box">
    <h2>404 — الصفحة غير موجودة</h2>
    <p>عذراً، الصفحة التي تحاول الوصول إليها غير متوفرة أو تم نقلها.</p>
    <a href="index.php" class="btn btn-primary">العودة إلى قائمة Castellina</a>
</div>

<?php require_once 'includes/footer.php'; ?>