<?php
require_once __DIR__ . '/functions.php';
$currentPage = basename($_SERVER['PHP_SELF']);
$csrfToken = generateCsrfToken();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?= e($csrfToken) ?>">
    <title><?= isset($pageTitle) ? e($pageTitle) . ' | ' : '' ?>Castellina - نظام إدارة قائمة الطعام</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css?v=16">
</head>

<body>
    <header class="navbar">
        <div class="container nav-container">
            <a href="index.php" class="brand">
                <span class="brand-icon">🍽️</span>
                <div class="brand-text">
                    <h1>Castellina</h1>
                    <span>نظام إدارة قائمة الطعام</span>
                </div>
            </a>

            <button class="nav-toggle" id="navToggle" aria-label="فتح القائمة">☰</button>

            <nav class="nav-links" id="navLinks">
                <a href="index.php" class="<?= $currentPage === 'index.php' ? 'active' : '' ?>">
                    قائمة المطعم
                </a>

                <?php if (isAdminLoggedIn()): ?>
                    <a href="add_item.php" class="<?= $currentPage === 'add_item.php' ? 'active' : '' ?>">
                        + إضافة عنصر جديد
                    </a>
                    <a href="manage_menu.php"
                        class="<?= in_array($currentPage, ['manage_menu.php', 'edit_item.php'], true) ? 'active' : '' ?>">
                        إدارة القائمة
                    </a>
                    <a href="logout.php" class="nav-logout">
                        تسجيل الخروج
                    </a>
                <?php else: ?>
                    <a href="login.php" class="<?= $currentPage === 'login.php' ? 'active' : '' ?>">
                        دخول المشرف
                    </a>
                <?php endif; ?>
            </nav>
        </div>
    </header>

    <main class="main-content">
        <div class="container">
            <?php displayFlashMessage(); ?>