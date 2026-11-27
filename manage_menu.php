<?php
require_once 'config/db.php';
require_once 'includes/functions.php';
requireAdmin();

$pageTitle = 'إدارة القائمة';
$categories = getCategories();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        setFlashMessage('error', 'رمز التحقق غير صالح. تعذر إتمام عملية الحذف.');
        header('Location: manage_menu.php');
        exit;
    }

    $deleteId = (int)$_POST['delete_id'];

    $stmt = $pdo->prepare("SELECT name, image FROM menu_items WHERE id = :id");
    $stmt->execute([':id' => $deleteId]);
    $itemToDelete = $stmt->fetch();

    if ($itemToDelete) {
        deleteImageFile($itemToDelete['image']);
        $delStmt = $pdo->prepare("DELETE FROM menu_items WHERE id = :id");
        $delStmt->execute([':id' => $deleteId]);
        setFlashMessage('success', 'تم حذف العنصر "' . $itemToDelete['name'] . '" بنجاح.');
    } else {
        setFlashMessage('error', 'العنصر المطلوب حذفه غير موجود.');
    }

    header('Location: manage_menu.php');
    exit;
}

$selectedCategory = $_GET['category'] ?? 'all';
if ($selectedCategory !== 'all' && in_array($selectedCategory, $categories, true)) {
    $stmt = $pdo->prepare("SELECT * FROM menu_items WHERE category = :category ORDER BY id DESC");
    $stmt->execute([':category' => $selectedCategory]);
} else {
    $selectedCategory = 'all';
    $stmt = $pdo->query("SELECT * FROM menu_items ORDER BY id DESC");
}
$items = $stmt->fetchAll();

require_once 'includes/header.php';
?>

<div class="manage-header">
    <div>
        <h2>إدارة عناصر القائمة</h2>
        <p class="subtitle">تعديل الأسعار، تحديث حالة التوفر بضغطة زر، أو حذف الأصناف.</p>
    </div>
    <a href="add_item.php" class="btn btn-primary">+ إضافة عنصر جديد</a>
</div>

<div class="manage-controls">
    <div class="filter-group">
        <label for="adminCategoryFilter">تصفية حسب الفئة:</label>
        <select id="adminCategoryFilter" class="form-control-inline">
            <option value="all" <?= $selectedCategory === 'all' ? 'selected' : '' ?>>جميع الفئات</option>
            <?php foreach ($categories as $cat): ?>
                <option value="<?= e($cat) ?>" <?= $selectedCategory === $cat ? 'selected' : '' ?>>
                    <?= e($cat) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="search-group">
        <input type="text" id="adminSearchInput" class="form-control-inline" placeholder="بحث سريع باسم الصنف...">
    </div>
</div>

<div class="table-responsive">
    <table class="data-table" id="menuTable">
        <thead>
            <tr>
                <th>#</th>
                <th>الصورة</th>
                <th>اسم الصنف</th>
                <th>الفئة</th>
                <th>السعر</th>
                <th>حالة التوفر (تحديث سريع)</th>
                <th>الإجراءات</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($items)): ?>
                <tr>
                    <td colspan="7" class="text-center">لا توجد عناصر مسجلة في قاعدة البيانات.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($items as $index => $item): ?>
                    <?php $isAvailable = ($item['availability'] === 'متوفر'); ?>
                    <tr data-category="<?= e($item['category']) ?>" data-name="<?= e(mb_strtolower($item['name'])) ?>">
                        <td><?= $index + 1 ?></td>
                        <td>
                            <img src="<?= e(getItemImage($item['image'])) ?>" alt="<?= e($item['name']) ?>" class="table-thumb">
                        </td>
                        <td>
                            <strong><?= e($item['name']) ?></strong>
                            <?php if (!empty($item['description'])): ?>
                                <div class="table-desc"><?= e(mb_strimwidth($item['description'], 0, 60, '...')) ?></div>
                            <?php endif; ?>
                        </td>
                        <td><span class="pill-category"><?= e($item['category']) ?></span></td>
                        <td class="price-cell"><?= number_format((float)$item['price'], 2) ?> ر.س</td>
                        <td>
                            <button type="button"
                                class="status-toggle-btn <?= $isAvailable ? 'btn-avail' : 'btn-unavail' ?>"
                                data-id="<?= (int)$item['id'] ?>"
                                title="انقر لتبديل حالة التوفر فوراً">
                                <?= e($item['availability']) ?>
                            </button>
                        </td>
                        <td class="actions-cell">
                            <a href="edit_item.php?id=<?= (int)$item['id'] ?>" class="btn btn-sm btn-edit">تعديل</a>

                            <form action="manage_menu.php" method="POST" class="inline-form delete-form" data-item-name="<?= e($item['name']) ?>">
                                <input type="hidden" name="csrf_token" value="<?= e(generateCsrfToken()) ?>">
                                <input type="hidden" name="delete_id" value="<?= (int)$item['id'] ?>">
                                <button type="submit" class="btn btn-sm btn-delete">حذف</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<div id="emptyTableFilterMsg" class="empty-state" style="display: none;">
    <p>لا توجد نتائج مطابقة لخيارات التصفية الحالية.</p>
</div>

<?php require_once 'includes/footer.php'; ?>