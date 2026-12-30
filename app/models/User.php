<?php

namespace App\Models;

use PDO;

class User
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    /**
     * Tìm người dùng theo email (dùng cho đăng nhập).
     */
    public function findByEmail(string $email): array|false
    {
        $sql = 'SELECT user_id, full_name, email, password, phone, address, role, status, created_at
                FROM users
                WHERE email = :email
                LIMIT 1';

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['email' => $email]);

        return $stmt->fetch();
    }

    /**
     * Tìm người dùng theo ID (dùng để lấy thông tin sau khi đăng nhập).
     */
    public function findById(int $userId): array|false
    {
        $sql = 'SELECT user_id, full_name, email, phone, address, role, status, created_at
                FROM users
                WHERE user_id = :user_id
                LIMIT 1';

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['user_id' => $userId]);

        return $stmt->fetch();
    }


    /**
     * Lấy mật khẩu đã băm của người dùng theo ID (dùng khi đổi mật khẩu).
     */
    public function findPasswordHashById(int $userId): string|false
    {
        $sql = 'SELECT password
                FROM users
                WHERE user_id = :user_id
                LIMIT 1';

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['user_id' => $userId]);

        $hash = $stmt->fetchColumn();

        return $hash === false ? false : (string) $hash;
    }

    /**
     * Cập nhật mật khẩu mới cho người dùng.
     */
    public function updatePassword(int $userId, string $newPassword): bool
    {
        $sql = 'UPDATE users
                SET password = :password
                WHERE user_id = :user_id';

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'password' => password_hash($newPassword, PASSWORD_DEFAULT),
            'user_id' => $userId,
        ]);
    }

    public function create(array $data): bool
    {
        $sql = 'INSERT INTO users (full_name, email, password, phone, address, role, status, created_at)
                VALUES (:full_name, :email, :password, :phone, :address, :role, :status, NOW())';

        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'full_name' => $data['full_name'],
            'email' => $data['email'],
            'password' => password_hash($data['password'], PASSWORD_DEFAULT),
            'phone' => $data['phone'],
            'address' => $data['address'],
            'role' => $data['role'] ?? 'user',
            'status' => $data['status'] ?? 1,
        ]);
    }
}


