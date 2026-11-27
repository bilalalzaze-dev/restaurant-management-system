<?php
require_once 'config/db.php';
require_once 'includes/functions.php';

if (isAdminLoggedIn()) {
    header('Location: manage_menu.php');
    exit;
}

$pageTitle = 'تسجيل دخول المشرف';
$errors = [];
$usernameInput = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $csrfSubmitted = $_POST['csrf_token'] ?? '';
    if (!verifyCsrfToken($csrfSubmitted)) {
        $errors[] = 'انتهت صلاحية الجلسة أو رمز التحقق غير صالح. يرجى إعادة المحاولة.';
    }

    $usernameInput = trim($_POST['username'] ?? '');
    $passwordInput = $_POST['password'] ?? '';

    if ($usernameInput === '') {
        $errors[] = 'يرجى إدخال اسم المستخدم.';
    }
    if ($passwordInput === '') {
        $errors[] = 'يرجى إدخال كلمة المرور.';
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare("SELECT id, username, password_hash, full_name FROM admins WHERE username = :username LIMIT 1");
        $stmt->execute([':username' => $usernameInput]);
        $admin = $stmt->fetch();

        if ($admin && password_verify($passwordInput, $admin['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['admin_id'] = (int)$admin['id'];
            $_SESSION['admin_username'] = $admin['username'];
            $_SESSION['admin_name'] = $admin['full_name'];

            setFlashMessage('success', 'مرحباً بك ' . $admin['full_name'] . '، تم تسجيل الدخول بنجاح.');
            header('Location: manage_menu.php');
            exit;
        } else {
            $errors[] = 'بيانات الدخول غير صحيحة. يرجى التحقق من اسم المستخدم وكلمة المرور.';
        }
    }
}

require_once 'includes/header.php';
?>

<div class="form-wrapper auth-wrapper">
    <div class="page-header">
        <h2>تسجيل دخول المشرف</h2>
        <a href="index.php" class="btn btn-outline">العودة للقائمة</a>
    </div>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-error">
            <strong>تعذر تسجيل الدخول:</strong>
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?= e($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form action="login.php" method="POST" class="styled-form" id="loginForm" novalidate>
        <input type="hidden" name="csrf_token" value="<?= e(generateCsrfToken()) ?>">

        <div class="form-group">
            <label for="username">اسم المستخدم <span class="required">*</span></label>
            <input type="text" id="username" name="username" value="<?= e($usernameInput) ?>" placeholder="admin" required>
            <small class="error-msg" id="usernameError"></small>
        </div>

        <div class="form-group">
            <label for="password">كلمة المرور <span class="required">*</span></label>
            <input type="password" id="password" name="password" placeholder="••••••••" required>
            <small class="error-msg" id="passwordError"></small>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">تسجيل الدخول</button>
        </div>
    </form>
</div>

<?php require_once 'includes/footer.php'; ?>