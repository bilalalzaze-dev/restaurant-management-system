<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * تنظيف المخرجات لمنع ثغرات XSS
 */
function e($string): string
{
    return htmlspecialchars((string)$string, ENT_QUOTES, 'UTF-8');
}

/**
 * توليد رمز CSRF لحماية النماذج وطلبات AJAX
 */
function generateCsrfToken(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * التحقق من صحة رمز CSRF
 */
function verifyCsrfToken(?string $token): bool
{
    if (empty($_SESSION['csrf_token']) || empty($token)) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * التحقق من تسجيل دخول المشرف
 */
function isAdminLoggedIn(): bool
{
    return isset($_SESSION['admin_id']) && (int)$_SESSION['admin_id'] > 0;
}

/**
 * حماية صفحات الإدارة وإعادة توجيه غير المسجلين إلى صفحة الدخول
 */
function requireAdmin(): void
{
    if (!isAdminLoggedIn()) {
        setFlashMessage('error', 'يرجى تسجيل الدخول كمشرف للوصول إلى لوحة الإدارة.');
        header('Location: login.php');
        exit;
    }
}

/**
 * قائمة الفئات المعتمدة في النظام
 */
function getCategories(): array
{
    return ['أطباق رئيسية', 'مشروبات', 'حلويات'];
}

/**
 * حالات التوفر المعتمدة
 */
function getAvailabilityStatuses(): array
{
    return ['متوفر', 'غير متوفر'];
}

/**
 * التحقق الآمن من الصورة المرفوعة وحفظها في مجلد uploads
 */
function handleImageUpload(array $file): array
{
    if (!isset($file) || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return ['success' => true, 'path' => null, 'error' => null];
    }

    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'path' => null, 'error' => 'حدث خطأ أثناء رفع الصورة. يرجى المحاولة مرة أخرى.'];
    }

    $maxSize = 2 * 1024 * 1024; // 2 ميجابايت
    if ($file['size'] > $maxSize) {
        return ['success' => false, 'path' => null, 'error' => 'حجم الصورة كبير جداً. الحد الأقصى المسموح به هو 2 ميجابايت.'];
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mimeType = $finfo->file($file['tmp_name']);
    $allowedTypes = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
        'image/gif'  => 'gif'
    ];

    if (!array_key_exists($mimeType, $allowedTypes)) {
        return ['success' => false, 'path' => null, 'error' => 'صيغة الصورة غير مدعومة. الصيغ المسموحة: JPG, PNG, WEBP, GIF.'];
    }

    $uploadDir = __DIR__ . '/../uploads/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    $extension = $allowedTypes[$mimeType];
    $newFileName = uniqid('food_', true) . '.' . $extension;
    $destination = $uploadDir . $newFileName;

    if (move_uploaded_file($file['tmp_name'], $destination)) {
        return ['success' => true, 'path' => 'uploads/' . $newFileName, 'error' => null];
    }

    return ['success' => false, 'path' => null, 'error' => 'فشل حفظ الصورة على الخادم. تأكد من صلاحيات مجلد uploads.'];
}

/**
 * حذف الصورة القديمة من الخادم مع حماية الصور الأساسية الثمانية
 */
function deleteImageFile(?string $imagePath): void
{
    $protectedImages = [
        'uploads/assorted-drinks.jpg',
        'uploads/berry-cake.jpg',
        'uploads/cola-drink.jpg',
        'uploads/dessert-cup.jpg',
        'uploads/fruit-juices.jpg',
        'uploads/pasta.jpg',
        'uploads/pizza.jpg',
        'uploads/steak.jpg'
    ];

    if (!empty($imagePath) && !in_array($imagePath, $protectedImages, true)) {
        $fullPath = __DIR__ . '/../' . $imagePath;
        if (file_exists($fullPath) && is_file($fullPath)) {
            unlink($fullPath);
        }
    }
}

/**
 * إرجاع مسار صورة العنصر أو الصورة الافتراضية النظيفة
 */
function getItemImage(?string $imagePath): string
{
    if (!empty($imagePath)) {
        $cleanPath = ltrim($imagePath, '/');
        if (file_exists(__DIR__ . '/../' . $cleanPath)) {
            return e($cleanPath);
        }
    }
    return 'assets/images/default-food.svg';
}

/**
 * حفظ رسالة تنبيه مؤقتة في الجلسة
 */
function setFlashMessage(string $type, string $message): void
{
    $_SESSION['flash'] = [
        'type' => $type,
        'message' => $message
    ];
}

/**
 * عرض رسالة التنبيه المؤقتة وحذفها
 */
function displayFlashMessage(): void
{
    if (isset($_SESSION['flash'])) {
        $type = e($_SESSION['flash']['type']);
        $message = e($_SESSION['flash']['message']);
        echo "<div class='alert alert-{$type}' role='alert'>{$message}</div>";
        unset($_SESSION['flash']);
    }
}

<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 600 400" width="600" height="400">
  <rect width="600" height="400" fill="#f1f5f9"/>
  <circle cx="300" cy="175" r="78" fill="#ffffff" stroke="#cbd5e1" stroke-width="6"/>
  <circle cx="300" cy="175" r="54" fill="none" stroke="#e2e8f0" stroke-width="3" stroke-dasharray="8 6"/>
  <path d="M275 165 Q300 135 325 165 Z" fill="#c2410c"/>
  <rect x="268" y="172" width="64" height="10" rx="5" fill="#1e293b"/>
  <text x="300" y="295" font-family="Tahoma, Arial, sans-serif" font-size="22" font-weight="bold" fill="#475569" text-anchor="middle">Castellina Restaurant</text>
  <text x="300" y="325" font-family="Tahoma, Arial, sans-serif" font-size="16" fill="#94a3b8" text-anchor="middle">صورة الصنف غير متوفرة حالياً</text>
</svg>