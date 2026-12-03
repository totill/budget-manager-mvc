<?php

declare(strict_types=1);

namespace App\Services;

use Framework\Database;
use Framework\Exceptions\ValidationException;
use App\Config\Categories;

class UserService
{
    public function __construct(private Database $db) {}

    public function isEmailTaken(string $email)
    {
        $emailCount = $this->db->query(
            "SELECT COUNT(*) FROM users WHERE email = :email",
            [
                'email' => $email
            ]
        )->count();

        if ($emailCount > 0) {
            throw new ValidationException(['email' => ['Email taken']]);
        }
    }

    public function create(array $formData)
    {
        $password = password_hash($formData['password'], PASSWORD_BCRYPT, ['cost' => 12]);

        $this->db->query(
            "INSERT INTO users(name,email,password)
      VALUES(:name, :email, :password)",
            [
                'name' => $formData['name'],
                'email' => $formData['email'],
                'password' => $password
            ]
        );

        $userId = (int) $this->db->id();

        $this->assignDefaultCategories($userId);

        session_regenerate_id();

        $_SESSION['user'] = $userId;
        $_SESSION['name'] = $formData['name'];
    }

    private function assignDefaultCategories(int $userId): void
    {
        foreach (Categories::INCOME as $category) {
            $this->db->query(
                "INSERT INTO income_categories (user_id, name) VALUES (:user_id, :name)",
                [
                    'user_id' => $userId,
                    'name' => $category
                ]
            );
        }

        foreach (Categories::EXPENSE as $category) {
            $this->db->query(
                "INSERT INTO expense_categories (user_id, name) VALUES (:user_id, :name)",
                [
                    'user_id' => $userId,
                    'name' => $category
                ]
            );
        }

        foreach (Categories::PAYMENT as $method) {
            $this->db->query(
                "INSERT INTO expense_payment_methods (user_id, name) VALUES (:user_id, :name)",
                [
                    'user_id' => $userId,
                    'name' => $method
                ]
            );
        }
    }

    public function login(array $formData)
    {
        $user = $this->db->query("SELECT * FROM users WHERE email = :email", [
            'email' => $formData['email']
        ])->find();

        $passwordsMatch = password_verify(
            $formData['password'],
            $user['password'] ?? ''
        );

        if (!$user || !$passwordsMatch) {
            throw new ValidationException(['password' => ['Nieprawidłowe dane logowania']]);
        }

        session_regenerate_id();

        $_SESSION['user'] = $user['id'];
        $_SESSION['name'] = $user['name'];
    }

    public function logout()
    {
        // unset($_SESSION['user']);
        session_destroy();

        // session_regenerate_id();
        $params = session_get_cookie_params();
        setcookie(
            'PHPSESSID',
            '',
            time() - 3600,
            $params['path'],
            $params['domain'],
            $params['secure'],
            $params['httponly']
        );
    }
}
