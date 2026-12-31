<?php

namespace App\Controllers;

use App\Models\User;
use Core\Database;
use Core\Middleware;

class AuthController
{
    private User $user;

    public function __construct()
    {
        $this->user = new User(Database::getConnection());
    }

    /**
     * Trang chủ sau khi đăng nhập (GET /).
     */
    public function index(): void
    {
        Middleware::auth();

        $user = $this->user->findById((int) $_SESSION['user_id']);

        if ($user === false) {
            $this->destroySession();
            Middleware::redirect('login');
        }

        $this->render('index', [
            'user' => $user,
            'csrfToken' => $this->csrfToken(),
            'basePath' => Middleware::basePath(),
        ]);
    }

    /**
     * Hiển thị form đăng nhập (GET /login).
     */
    public function showLogin(): void
    {
        Middleware::guest();

        $success = $_SESSION['flash_success'] ?? null;
        unset($_SESSION['flash_success']);

        $this->render('auth/login', [
            'errors' => [],
            'success' => is_string($success) ? $success : null,
            'email' => '',
            'csrfToken' => $this->csrfToken(),
            'basePath' => Middleware::basePath(),
        ]);
    }

    /**
     * Xử lý đăng nhập (POST /login).
     */
    public function login(): void
    {
        Middleware::guest();

        $email = trim((string) ($_POST['email'] ?? ''));  //sangsang939303@
        $password = (string) ($_POST['password'] ?? '');
        $errors = [];

     

        if ($email === '') {
            $errors[] = 'Vui lòng nhập email.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Email không hợp lệ.';
        }

        if ($password === '') {
            $errors[] = 'Vui lòng nhập mật khẩu.';
        }

        $user = false;

        if ($errors === []) {
            $user = $this->user->findByEmail($email);

            if ($user === false || !password_verify($password, (string) $user['password'])) {
                $errors[] = 'Email hoặc mật khẩu không đúng.';
            } 
        }

        if ($errors !== []) {
            http_response_code(422);

            $this->render('auth/login', [
                'errors' => $errors,
                'success' => null,
                'email' => $email,
                'csrfToken' => $this->csrfToken(),
                'basePath' => Middleware::basePath(),
            ]);

            return;
        }

        session_regenerate_id(true);
        $_SESSION['user_id'] = (int) $user['user_id'];

        Middleware::redirect('/home');
    }

    /**
     * Hiển thị form đăng ký (GET /register).
     */
    public function showRegister(): void
    {
        Middleware::guest();

        $this->render('auth/register', [
            'errors' => [],
            'fullName' => '',
            'email' => '',
            'csrfToken' => $this->csrfToken(),
            'basePath' => Middleware::basePath(),
        ]);
    }

    /**
     * Xử lý đăng ký tài khoản mới (POST /register).
     */
    public function register(): void
    {
        Middleware::guest();

        if (!$this->verifyCsrf($_POST['csrf_token'] ?? null)) {
            http_response_code(403);
            echo '403 Forbidden';
            return;
        }

        $fullName = trim((string) ($_POST['full_name'] ?? ''));
        $email = trim((string) ($_POST['email'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');
        $confirmPassword = (string) ($_POST['confirm_password'] ?? '');
        $errors = [];

        if ($fullName === '') {
            $errors[] = 'Please enter your full name.';
        }

        if ($email === '') {
            $errors[] = 'Please enter your email address.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Please enter a valid email address.';
        } elseif ($this->user->findByEmail($email) !== false) {
            $errors[] = 'This email address is already registered.';
        }

        if ($password === '') {
            $errors[] = 'Please enter a password.';
        } elseif (strlen($password) < 8) {
            $errors[] = 'Password must be at least 8 characters.';
        }

        if ($confirmPassword === '') {
            $errors[] = 'Please confirm your password.';
        } elseif ($password !== '' && !hash_equals($password, $confirmPassword)) {
            $errors[] = 'Passwords do not match.';
        }

        if ($errors === []) {
            $created = $this->user->create([
                'full_name' => $fullName,
                'email' => $email,
                'password' => $password,
                'phone' => '',
                'address' => '',
                'role' => 'user',
                'status' => 1,
            ]);

            if ($created) {
                $_SESSION['flash_success'] = 'Account created successfully. Please log in.';
                Middleware::redirect('login');
            }

            $errors[] = 'Could not create account. Please try again.';
        }

        http_response_code(422);

        $this->render('auth/register', [
            'errors' => $errors,
            'fullName' => $fullName,
            'email' => $email,
            'csrfToken' => $this->csrfToken(),
            'basePath' => Middleware::basePath(),
        ]);
    }

    /**
     * Hiển thị form đổi mật khẩu của người dùng hiện tại (GET /change-password).
     */
    public function showChangePassword(): void
    {
        Middleware::auth();

        $success = $_SESSION['flash_success'] ?? null;
        unset($_SESSION['flash_success']);

        $this->render('auth/change-password', [
            'errors' => [],
            'success' => is_string($success) ? $success : null,
            'csrfToken' => $this->csrfToken(),
            'basePath' => Middleware::basePath(),
        ]);
    }

    /**
     * Xử lý đổi mật khẩu (POST /change-password).
     */
    public function changePassword(): void
    {
        Middleware::auth();

        if (!$this->verifyCsrf($_POST['csrf_token'] ?? null)) {
            http_response_code(403);
            echo '403 Forbidden';
            return;
        }

        $currentPassword = (string) ($_POST['current_password'] ?? '');
        $newPassword = (string) ($_POST['new_password'] ?? '');
        $confirmPassword = (string) ($_POST['confirm_password'] ?? '');
        $errors = [];

        $userId = (int) $_SESSION['user_id'];
        $passwordHash = $this->user->findPasswordHashById($userId);

        if ($passwordHash === false) {
            $this->destroySession();
            Middleware::redirect('login');
        }

        if ($currentPassword === '') {
            $errors[] = 'Vui lòng nhập mật khẩu hiện tại.';
        } elseif (!password_verify($currentPassword, $passwordHash)) {
            $errors[] = 'Mật khẩu hiện tại không đúng.';
        }

        if ($newPassword === '') {
            $errors[] = 'Vui lòng nhập mật khẩu mới.';
        } elseif (strlen($newPassword) < 8) {
            $errors[] = 'Mật khẩu mới phải có ít nhất 8 ký tự.';
        } elseif ($currentPassword !== '' && hash_equals($currentPassword, $newPassword)) {
            $errors[] = 'Mật khẩu mới phải khác mật khẩu hiện tại.';
        }

        if ($confirmPassword === '') {
            $errors[] = 'Vui lòng xác nhận mật khẩu mới.';
        } elseif ($newPassword !== '' && !hash_equals($newPassword, $confirmPassword)) {
            $errors[] = 'Xác nhận mật khẩu mới không khớp.';
        }

        if ($errors === []) {
            if ($this->user->updatePassword($userId, $newPassword)) {
                session_regenerate_id(true);
                $_SESSION['flash_success'] = 'Đổi mật khẩu thành công.';
                Middleware::redirect('/change-password');
            }

            $errors[] = 'Không thể cập nhật mật khẩu. Vui lòng thử lại.';
        }

        http_response_code(422);

        $this->render('auth/change-password', [
            'errors' => $errors,
            'success' => null,
            'csrfToken' => $this->csrfToken(),
            'basePath' => Middleware::basePath(),
        ]);
    }

    /**
     * Đăng xuất (POST /logout).
     */
    public function logout(): void
    {
        if (!$this->verifyCsrf($_POST['csrf_token'] ?? null)) {
            http_response_code(403);
            echo '403 Forbidden';
            return;
        }

        $this->destroySession();

        Middleware::redirect('login');
    }

    private function csrfToken(): string
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['csrf_token'];
    }

    private function verifyCsrf(mixed $token): bool
    {
        return is_string($token)
            && !empty($_SESSION['csrf_token'])
            && hash_equals($_SESSION['csrf_token'], $token);
    }

    private function destroySession(): void
    {
        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }

        session_destroy();
    }

    /**
     * Render view trong app/views.
     */
    private function render(string $view, array $data = []): void
    {
        $viewFile = dirname(__DIR__) . '/views/' . $view . '.php';

        if (!is_file($viewFile)) {
            throw new \RuntimeException("View not found: {$view}");
        }

        $e = static fn (mixed $value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');

        extract($data, EXTR_SKIP);

        require $viewFile;
    }
    
}
