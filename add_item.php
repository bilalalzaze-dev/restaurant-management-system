<?php
require_once 'config/db.php';
require_once 'includes/functions.php';
requireAdmin();

$pageTitle = 'إضافة عنصر جديد';
$categories = getCategories();
$statuses = getAvailabilityStatuses();

$presetImages = [
    'uploads/steak.jpg'           => 'ستيك (steak.jpg)',
    'uploads/pizza.jpg'           => 'بيتزا (pizza.jpg)',
    'uploads/pasta.jpg'           => 'باستا (pasta.jpg)',
    'uploads/assorted-drinks.jpg' => 'مشروبات متنوعة (assorted-drinks.jpg)',
    'uploads/fruit-juices.jpg'    => 'عصائر فواكه (fruit-juices.jpg)',
    'uploads/cola-drink.jpg'      => 'كولا (cola-drink.jpg)',
    'uploads/berry-cake.jpg'      => 'كيك بالتوت (berry-cake.jpg)',
    'uploads/dessert-cup.jpg'     => 'حلى كاسات (dessert-cup.jpg)'
];

$errors = [];
$old = [
    'name'         => '',
    'description'  => '',
    'category'     => '',
    'price'        => '',
    'availability' => 'متوفر',
    'preset_image' => ''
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
    $old['preset_image'] = trim($_POST['preset_image'] ?? '');

    if ($old['name'] === '') {
        $errors[] = 'اسم الصنف مطلوب.';
    } elseif (mb_strlen($old['name']) > 150) {
        $errors[] = 'اسم الصنف يجب ألا يتجاوز 150 حرفاً.';
    }

    if (!in_array($old['category'], $categories, true)) {
        $errors[] = 'يرجى اختيار فئة صحيحة من القائمة.';
    }

    if ($old['price'] === '' || !is_numeric($old['price']) || (float)$old['price'] <= 0) {
        $errors[] = 'يرجى إدخال سعر صحيح (رقم أكبر من الصفر).';
    }

    if (!in_array($old['availability'], $statuses, true)) {
        $errors[] = 'حالة التوفر المختارة غير صحيحة.';
    }

    $imagePath = null;
    if (empty($errors) && isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
        $uploadResult = handleImageUpload($_FILES['image']);
        if (!$uploadResult['success']) {
            $errors[] = $uploadResult['error'];
        } else {
            $imagePath = $uploadResult['path'];
        }
    } elseif (empty($errors) && $old['preset_image'] !== '' && array_key_exists($old['preset_image'], $presetImages)) {
        $imagePath = $old['preset_image'];
    }

    if (empty($errors)) {
        $sql = "INSERT INTO menu_items (name, description, category, price, availability, image)
                VALUES (:name, :description, :category, :price, :availability, :image)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':name'         => $old['name'],
            ':description'  => $old['description'] !== '' ? $old['description'] : null,
            ':category'     => $old['category'],
            ':price'        => number_format((float)$old['price'], 2, '.', ''),
            ':availability' => $old['availability'],
            ':image'        => $imagePath
        ]);

        setFlashMessage('success', 'تمت إضافة العنصر "' . $old['name'] . '" إلى قائمة المطعم بنجاح!');
        header('Location: manage_menu.php');
        exit;
    }
}

require_once 'includes/header.php';
?>

<div class="form-wrapper">
    <div class="page-header">
        <h2>إضافة عنصر جديد إلى القائمة</h2>
        <a href="manage_menu.php" class="btn btn-secondary">العودة لإدارة القائمة</a>
    </div>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-error">
            <strong>يرجى تصحيح الأخطاء التالية:</strong>
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?= e($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form action="add_item.php" method="POST" enctype="multipart/form-data" class="styled-form" id="itemForm"
        novalidate>
        <input type="hidden" name="csrf_token" value="<?= e(generateCsrfToken()) ?>">

        <div class="form-group">
            <label for="name">اسم الصنف <span class="required">*</span></label>
            <input type="text" id="name" name="name" value="<?= e($old['name']) ?>" placeholder="مثال: ستيك لحم مشوي"
                required>
            <small class="error-msg" id="nameError"></small>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="category">الفئة <span class="required">*</span></label>
                <select id="category" name="category" required>
                    <option value="">-- اختر الفئة --</option>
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
                <input type="number" id="price" name="price" step="0.01" min="0.01" value="<?= e($old['price']) ?>"
                    placeholder="0.00" required>
                <small class="error-msg" id="priceError"></small>
            </div>
        </div>

        <div class="form-group">
            <label for="description">وصف الصنف</label>
            <textarea id="description" name="description" rows="3"
                placeholder="اكتب وصفاً مختصراً للصنف..."><?= e($old['description']) ?></textarea>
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
                <label for="image">رفع صورة جديدة (اختياري)</label>
                <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp,image/gif">
                <small class="help-text">الصيغ المدعومة: JPG, PNG, WEBP, GIF (الحد الأقصى 2MB)</small>
                <small class="error-msg" id="imageError"></small>
            </div>
        </div>

        <div class="form-group">
            <label for="preset_image">أو اختر من الصور الجاهزة في مجلد uploads (اختياري)</label>
            <select id="preset_image" name="preset_image">
                <option value="">-- بدون صورة جاهزة --</option>
                <?php foreach ($presetImages as $path => $label): ?>
                    <option value="<?= e($path) ?>" <?= $old['preset_image'] === $path ? 'selected' : '' ?>>
                        <?= e($label) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">حفظ العنصر</button>
            <button type="reset" class="btn btn-outline" id="resetFormBtn">إعادة تعيين</button>
        </div>
    </form>
</div>

<?php require_once 'includes/footer.php'; ?>