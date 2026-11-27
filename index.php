<?php
require_once 'config/db.php';
require_once 'includes/functions.php';

$pageTitle = 'قائمة المطعم';

$stmt = $pdo->query("SELECT * FROM menu_items ORDER BY id ASC");
$items = $stmt->fetchAll();

$categories = getCategories();
require_once 'includes/header.php';
?>

<section class="welcome-banner">
    <div class="banner-content">
        <h2>أهلاً بكم في مطعم Castellina</h2>
        <p>تصفح قائمتنا المتنوعة التي تضم أطباق الستيك والبيتزا والباستا، والمشروبات والعصائر الطازجة، والحلويات الفاخرة.</p>
    </div>
</section>

<section class="filter-section">
    <div class="category-tabs" id="menuCategoryTabs">
        <button type="button" class="tab-btn active" data-category="all">الكل (<?= count($items) ?>)</button>
        <?php foreach ($categories as $cat): ?>
            <?php $count = count(array_filter($items, fn($item) => $item['category'] === $cat)); ?>
            <button type="button" class="tab-btn" data-category="<?= e($cat) ?>">
                <?= e($cat) ?> (<?= $count ?>)
            </button>
        <?php endforeach; ?>
    </div>
</section>

<section class="menu-grid" id="menuCardsGrid">
    <?php if (empty($items)): ?>
        <div class="empty-state">
            <p>لا توجد عناصر مضافة في القائمة حالياً.</p>
            <?php if (isAdminLoggedIn()): ?>
                <a href="add_item.php" class="btn btn-primary">إضافة أول عنصر</a>
            <?php endif; ?>
        </div>
    <?php else: ?>
        <?php foreach ($items as $item): ?>
            <?php
            $isAvailable = ($item['availability'] === 'متوفر');
            $imgSrc = getItemImage($item['image']);
            $formattedPrice = number_format((float)$item['price'], 2) . ' ر.س';
            $descText = !empty($item['description']) ? $item['description'] : 'لا يوجد وصف إضافي لهذا الصنف.';
            ?>
            <article class="menu-card <?= !$isAvailable ? 'card-unavailable' : '' ?>"
                data-category="<?= e($item['category']) ?>"
                data-name="<?= e($item['name']) ?>"
                data-price="<?= e($formattedPrice) ?>"
                data-status="<?= e($item['availability']) ?>"
                data-image="<?= e($imgSrc) ?>"
                data-description="<?= e($descText) ?>"
                tabindex="0"
                role="button"
                aria-label="عرض تفاصيل <?= e($item['name']) ?>">
                <div class="card-image-wrapper">
                    <img src="<?= e($imgSrc) ?>" alt="<?= e($item['name']) ?>" loading="lazy">
                    <span class="badge-category"><?= e($item['category']) ?></span>
                    <span class="badge-status <?= $isAvailable ? 'status-available' : 'status-unavailable' ?>">
                        <?= e($item['availability']) ?>
                    </span>
                </div>
                <div class="card-body">
                    <div class="card-header">
                        <h3 class="card-title"><?= e($item['name']) ?></h3>
                        <span class="card-price"><?= e($formattedPrice) ?></span>
                    </div>
                    <p class="card-desc"><?= e($descText) ?></p>
                </div>
            </article>
        <?php endforeach; ?>
    <?php endif; ?>
</section>

<div id="noFilterResults" class="empty-state" style="display: none;">
    <p>لا توجد عناصر ضمن هذه الفئة حالياً.</p>
</div>

<!-- نافذة معاينة سريعة للصنف -->
<div class="modal-overlay" id="itemModal" aria-hidden="true">
    <div class="modal-card" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
        <button type="button" class="modal-close" id="modalCloseBtn" aria-label="إغلاق النافذة">✕</button>
        <div class="modal-image-box">
            <img id="modalImage" src="" alt="">
        </div>
        <div class="modal-content-box">
            <div class="modal-meta">
                <span class="pill-category" id="modalCategory"></span>
                <span class="badge-status" id="modalStatus"></span>
            </div>
            <h3 id="modalTitle"></h3>
            <p class="modal-price" id="modalPrice"></p>
            <p class="modal-desc" id="modalDescription"></p>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>