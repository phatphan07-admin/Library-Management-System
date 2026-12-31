<?php
/** @var array<int, string> $errors */
/** @var string $fullName */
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
    <title>Create an account - LibraryHub</title>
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
                <p class="login-eyebrow">LIBRARYHUB MEMBER PORTAL</p>
                <h2 class="login-feature-title">Your next chapter<br>starts here.</h2>
                <p class="login-feature-desc">Discover books and keep track of what you borrow.</p>
            </div>
        </aside>

        <main class="login-panel-wrap">
            <div class="login-panel register-panel">
                <div class="brand-lockup register-brand">
                    <span class="brand-mark">L</span>
                    <span class="brand-name">LibraryHub</span>
                </div>

                <div class="login-header register-header">
                    <h1>Create an account</h1>
                    <p class="login-subtitle register-subtitle">Browse the catalog and track your library loans.</p>
                </div>

                <?php if ($errors !== []): ?>
                    <div class="alert alert-error">
                        <ul>
                            <?php foreach ($errors as $error): ?>
                                <li><?= $e($error) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form method="post" action="<?= $e($basePath) ?>/register" class="login-form register-form" novalidate>
                    <input type="hidden" name="csrf_token" value="<?= $e($csrfToken) ?>">

                    <div class="form-group">
                        <label for="full_name">Full name</label>
                        <input
                            type="text"
                            id="full_name"
                            name="full_name"
                            value="<?= $e($fullName) ?>"
                            placeholder="e.g. Nguyen Minh Anh"
                            autocomplete="name"
                            autofocus
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="email">Email address</label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="<?= $e($email) ?>"
                            placeholder="e.g. name@example.com"
                            autocomplete="email"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="password">Password</label>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="••••••••••"
                            autocomplete="new-password"
                            required
                        >
                        <p class="form-hint">Use at least 8 characters.</p>
                    </div>

                    <div class="form-group">
                        <label for="confirm_password">Confirm password</label>
                        <input
                            type="password"
                            id="confirm_password"
                            name="confirm_password"
                            placeholder="••••••••••••"
                            autocomplete="new-password"
                            required
                        >
                    </div>

                    <button type="submit" class="btn-login">Create account</button>
                </form>

                <p class="login-footer-note register-footer-note">
                    Already have an account? <a href="<?= $e($basePath) ?>/login">Log in</a>
                </p>
            </div>
        </main>
    </div>
</body>
</html>
