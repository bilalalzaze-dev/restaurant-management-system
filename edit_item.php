<?php
require_once 'config/db.php';
require_once 'includes/functions.php';
requireAdmin();

$pageTitle = 'تعديل عنصر';
$categories = getCategories();
$statuses = getAvailabilityStatuses();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    setFlashMessage('error', 'معرف العنصر غير صحيح.');
    header('Location: manage_menu.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM menu_items WHERE id = :id");
$stmt->execute([':id' => $id]);
$item = $stmt->fetch();

if (!$item) {
    setFlashMessage('error', 'العنصر المطلوب تعديله غير موجود.');
    header('Location: manage_menu.php');
    exit;
}

$errors = [];
$old = [
    'name'         => $item['name'],
    'description'  => $item['description'] ?? '',
    'category'     => $item['category'],
    'price'        => $item['price'],
    'availability' => $item['availability'],
    'image'        => $item['image']
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        $errors[] = 'انتهت صلاحية الجلسة أو رمز التحقق غير صالح.';
    }

    $old['name'] = trim($_POST['name'] ?? '');
    $old['description'] = trim($_POST['description'] ?? '');
    $old['category'] = trim($_POST['category'] ?? '');
    $old['price'] = trim($_POST['price'] ?? '');
    $old['availability'] = trim($_POST['availability'] ?? 'متوفر');

    if ($old['name'] === '') {
        $errors[] = 'اسم الصنف مطلوب.';
    } elseif (mb_strlen($old['name']) > 150) {
        $errors[] = 'اسم الصنف يجب ألا يتجاوز 150 حرفاً.';
    }
    if (!in_array($old['category'], $categories, true)) {
        $errors[] = 'يرجى اختيار فئة صحيحة.';
    }
    if ($old['price'] === '' || !is_numeric($old['price']) || (float)$old['price'] <= 0) {
        $errors[] = 'يرجى إدخال سعر صحيح أكبر من الصفر.';
    }
    if (!in_array($old['availability'], $statuses, true)) {
        $errors[] = 'حالة التوفر غير صحيحة.';
    }

    $newImagePath = $item['image'];
    if (empty($errors) && isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
        $uploadResult = handleImageUpload($_FILES['image']);
        if (!$uploadResult['success']) {
            $errors[] = $uploadResult['error'];
        } else {
            deleteImageFile($item['image']);
            $newImagePath = $uploadResult['path'];
        }
    }

    if (empty($errors)) {
        $sql = "UPDATE menu_items
                SET name = :name,
                    description = :description,
                    category = :category,
                    price = :price,
                    availability = :availability,
                    image = :image
                WHERE id = :id";
        $updateStmt = $pdo->prepare($sql);
        $updateStmt->execute([
            ':name'         => $old['name'],
            ':description'  => $old['description'] !== '' ? $old['description'] : null,
            ':category'     => $old['category'],
            ':price'        => number_format((float)$old['price'], 2, '.', ''),
            ':availability' => $old['availability'],
            ':image'        => $newImagePath,
            ':id'           => $id
        ]);

        setFlashMessage('success', 'تم تحديث بيانات "' . $old['name'] . '" بنجاح.');
        header('Location: manage_menu.php');
        exit;
    }
}

require_once 'includes/header.php';
?>

<div class="form-wrapper">
    <div class="page-header">
        <h2>تعديل العنصر: <?= e($item['name']) ?></h2>
        <a href="manage_menu.php" class="btn btn-secondary">العودة لإدارة القائمة</a>
    </div>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-error">
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?= e($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form action="edit_item.php?id=<?= $id ?>" method="POST" enctype="multipart/form-data" class="styled-form" id="itemForm" novalidate>
        <input type="hidden" name="csrf_token" value="<?= e(generateCsrfToken()) ?>">

        <div class="form-group">
            <label for="name">اسم الصنف <span class="required">*</span></label>
            <input type="text" id="name" name="name" value="<?= e($old['name']) ?>" required>
            <small class="error-msg" id="nameError"></small>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="category">الفئة <span class="required">*</span></label>
                <select id="category" name="category" required>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= e($cat) ?>" <?= $old['category'] === $cat ? 'selected' : '' ?>>
                            <?= e($cat) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <small class="error-msg" id="categoryError"></small>
            </div>

            <div class="form-group">
                <label for="price">السعر (ر.س) <span class="required">*</span></label>
                <input type="number" id="price" name="price" step="0.01" min="0.01" value="<?= e($old['price']) ?>" required>
                <small class="error-msg" id="priceError"></small>
            </div>
        </div>

        <div class="form-group">
            <label for="description">وصف الصنف</label>
            <textarea id="description" name="description" rows="3"><?= e($old['description']) ?></textarea>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="availability">حالة التوفر <span class="required">*</span></label>
                <select id="availability" name="availability" required>
                    <?php foreach ($statuses as $status): ?>
                        <option value="<?= e($status) ?>" <?= $old['availability'] === $status ? 'selected' : '' ?>>
                            <?= e($status) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="image">تغيير الصورة (اختياري)</label>
                <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp,image/gif">
                <div class="current-image-preview">
                    <span>الصورة الحالية:</span>
                    <img src="<?= e(getItemImage($old['image'])) ?>" alt="معاينة" class="table-thumb">
                </div>
                <small class="error-msg" id="imageError"></small>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">حفظ التعديلات</button>
            <a href="manage_menu.php" class="btn btn-outline">إلغاء</a>
        </div>
    </form>
</div>

<?php require_once 'includes/footer.php'; ?>