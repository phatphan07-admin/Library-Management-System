<?php
/** @var array<int, string> $errors */
/** @var string|null $success */
/** @var string $csrfToken */
/** @var string $basePath */
/** @var callable $e */
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đổi mật khẩu - Library Management</title>
    <link rel="stylesheet" href="<?= $e($basePath) ?>/assets/css/style.css">
</head>
<body class="auth-page">
    <main class="auth-card">
        <h1>Đổi mật khẩu</h1>
        <p class="auth-subtitle">Cập nhật mật khẩu cho tài khoản của bạn</p>

        <?php if ($success !== null): ?>
            <div class="alert alert-success"><?= $e($success) ?></div>
        <?php endif; ?>

        <?php if ($errors !== []): ?>
            <div class="alert alert-error">
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?= $e($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="post" action="<?= $e($basePath) ?>/change-password" novalidate>
            <input type="hidden" name="csrf_token" value="<?= $e($csrfToken) ?>">

            <div class="form-group">
                <label for="current_password">Mật khẩu hiện tại</label>
                <input
                    type="password"
                    id="current_password"
                    name="current_password"
                    placeholder="Nhập mật khẩu hiện tại"
                    autocomplete="current-password"
                    autofocus
                    required
                >
            </div>

            <div class="form-group">
                <label for="new_password">Mật khẩu mới</label>
                <input
                    type="password"
                    id="new_password"
                    name="new_password"
                    placeholder="Ít nhất 8 ký tự"
                    autocomplete="new-password"
                    required
                >
            </div>

            <div class="form-group">
                <label for="confirm_password">Xác nhận mật khẩu mới</label>
                <input
                    type="password"
                    id="confirm_password"
                    name="confirm_password"
                    placeholder="Nhập lại mật khẩu mới"
                    autocomplete="new-password"
                    required
                >
            </div>

            <button type="submit" class="btn btn-primary btn-block">Lưu mật khẩu mới</button>
        </form>

        <p class="auth-footer">
            <a href="<?= $e($basePath) ?>/home">&larr; Quay lại trang chủ</a>
        </p>
    </main>
</body>
</html>
