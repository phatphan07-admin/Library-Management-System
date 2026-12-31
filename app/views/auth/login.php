<?php
/** @var array<int, string> $errors */
/** @var ?string $success */
/** @var string $email */
/** @var string $csrfToken */
/** @var string $basePath */
/** @var callable $e */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log in - LibraryHub</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&family=Lora:wght@400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= $e($basePath) ?>/assets/css/style.css">
</head>
<body class="login-page">
    <div class="login-layout">
        <aside class="login-feature" aria-hidden="true">
            <img
                src="<?= $e($basePath) ?>/assets/uploads/login-library.png"
                alt=""
                class="login-feature-img"
            >
            <div class="login-feature-overlay"></div>
            <div class="login-feature-content">
                <p class="login-eyebrow">LIBRARYHUB WORKSPACE</p>
                <h2 class="login-feature-title">Your library,<br>in one place.</h2>
                <p class="login-feature-desc">A workspace for books, members, and borrowing.</p>
            </div>
        </aside>

        <main class="login-panel-wrap">
            <div class="login-panel">
                <div class="brand-lockup">
                    <span class="brand-mark">L</span>
                    <span class="brand-name">LibraryHub</span>
                </div>

                <div class="login-header">
                    <h1>Log in</h1>
                    <p class="login-subtitle">Enter your account details to continue.</p>
                </div>

                <?php if (!empty($success)): ?>
                    <div class="alert alert-success">
                        <?= $e($success) ?>
                    </div>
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

                <form method="post" action="<?= $e($basePath) ?>/login" class="login-form" novalidate>
                    <input type="hidden" name="csrf_token" value="<?= $e($csrfToken) ?>">

                    <div class="form-group">
                        <label for="email">Email address</label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="<?= $e($email) ?>"
                            placeholder="ten@thuvien.vn"
                            autocomplete="email"
                            autofocus
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="password">Password</label>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="••••••••"
                            autocomplete="current-password"
                            required
                        >
                    </div>

                    <button type="submit" class="btn-login">Log in</button>
                </form>

                <p class="login-footer-note">
                    Don't have an account? <a href="<?= $e($basePath) ?>/register">Register</a>
                </p>
            </div>
        </main>
    </div>
</body>
</html>
