<?php

declare(strict_types=1);

namespace App\Services;

use Framework\Database;

class SettingsService
{
    private const CATEGORY_TABLES = [
        'income' => 'income_categories',
        'expense' => 'expense_categories',
        'payment' => 'expense_payment_methods'
    ];

    public function __construct(private Database $db) {}

    public function categoryExists(string $type, int $userId, string $name, int $excludeId = 0): bool
    {
        if (!isset(self::CATEGORY_TABLES[$type])) {
            return false;
        }

        $table = self::CATEGORY_TABLES[$type];

        $result = $this->db->query(
            "SELECT id FROM {$table} WHERE user_id = :user_id AND LOWER(name) = LOWER(:name) AND id != :id",
            [
                'user_id' => $userId,
                'name'    => $name,
                'id'      => $excludeId
            ]
        )->find();

        return (bool) $result;
    }

    public function editCategory(string $type, int $userId, int $categoryId, string $newName): array
    {
        if (!in_array($type, ['income', 'expense', 'payment'], true) || $categoryId <= 0 || $newName === '') {
            return [
                'alertClass' => 'alert-danger',
                'alertText'  => 'Wypełnij poprawnie wszystkie pola.'
            ];
        }

        if (mb_strlen($newName) > 255) {
            return [
                'alertClass' => 'alert-danger',
                'alertText'  => 'Nazwa kategorii jest zbyt długa.'
            ];
        }

        if ($this->categoryExists($type, $userId, $newName, $categoryId)) {
            return [
                'alertClass' => 'alert-danger',
                'alertText'  => 'Taka nazwa już istnieje na liście.'
            ];
        }

        $this->updateCategory($type, $userId, $categoryId, $newName);

        return [
            'alertClass' => 'alert-success',
            'alertText'  => 'Nazwa została zaktualizowana.'
        ];
    }

    public function updateCategory(string $type, int $userId, int $categoryId, string $newName): void
    {
        if (!isset(self::CATEGORY_TABLES[$type])) {
            throw new \InvalidArgumentException('Nieprawidłowy typ kategorii.');
        }

        $table = self::CATEGORY_TABLES[$type];

        $this->db->query(
            "UPDATE {$table} SET name = :name WHERE id = :id AND user_id = :user_id",
            [
                'name'    => $newName,
                'id'      => $categoryId,
                'user_id' => $userId
            ]
        );
    }

    public function addCategory(string $type, int $userId, string $name): array
    {
        if (!in_array($type, ['income', 'expense', 'payment'], true) || $name === '') {
            return [
                'alertClass' => 'alert-danger',
                'alertText' => 'Wypełnij poprawnie właściwe pola.'
            ];
        }

        if (mb_strlen($name) > 255) {
            return [
                'alertClass' => 'alert-danger',
                'alertText' => 'Zbyt długa nazwa kategorii.'
            ];
        }

        if ($this->categoryExists($type, $userId, $name)) {
            return [
                'alertClass' => 'alert-danger',
                'alertText' => 'Wpisana nazwa już istnieje.'
            ];
        }

        $this->insertCategory($type, $userId, $name);

        return [
            'alertClass' => 'alert-success',
            'alertText' => 'Nowa pozycja została dodana.'
        ];
    }

    public function insertCategory(string $type, int $userId, string $name): void
    {
        if (!isset(self::CATEGORY_TABLES[$type])) {
            throw new \InvalidArgumentException('Nieprawidłowy typ kategorii.');
        }

        $table = self::CATEGORY_TABLES[$type];

        $this->db->query(
            "INSERT INTO {$table} (user_id, name) VALUES (:user_id, :name)",
            [
                'user_id' => $userId,
                'name' => $name
            ]
        );
    }

    public function deleteCategory(string $type, int $userId, int $categoryId): array
    {
        if (!in_array($type, ['income', 'expense', 'payment'], true) || $categoryId <= 0) {
            return [
                'alertClass' => 'alert-danger',
                'alertText' => 'Wybierz poprawną pozycję do usunięcia.'
            ];
        }

        $table = self::CATEGORY_TABLES[$type];

        $category = $this->db->query(
            "SELECT id, name FROM {$table} WHERE id = :id AND user_id = :user_id",
            [
                'id'      => $categoryId,
                'user_id' => $userId
            ]
        )->find();

        if (!$category) {
            return [
                'alertClass' => 'alert-danger',
                'alertText' => 'Nie znaleziono wybranej pozycji.'
            ];
        }

        if (strtolower(trim($category['name'])) === 'inne') {
            return [
                'alertClass' => 'alert-danger',
                'alertText' => 'Kategoria „Inne” jest kategorią domyślną i nie można jej usunąć.'
            ];
        }
        $reassignedCount = $this->reassingTransactionToOther($type, $userId, $categoryId);

        $this->db->query(
            "DELETE FROM {$table} WHERE id = :id AND user_id = :user_id",
            [
                'id' => $categoryId,
                'user_id' => $userId
            ]
        );

        if ($reassignedCount > 0) {
            return [
                'alertClass' => 'alert-success',
                'alertText' => "Pozycja została usunięta, a powiązane z nią wpisy ({$reassignedCount}) przeniesiono do kategorii „Inne”."
            ];
        }

        return [
            'alertClass' => 'alert-success',
            'alertText' => 'Pozycja została usunięta.'
        ];
    }

    private function reassingTransactionToOther(string $type, int $userId, int $oldCategoryId): int
    {
        $transactionMap = [
            'income' => ['table' => 'income',  'column' => 'income_category_id'],
            'expense' => ['table' => 'expense',  'column' => 'expense_category_id'],
            'payment' => ['table' => 'expense',  'column' => 'expense_payment_method_id']
        ];

        $txTable = $transactionMap[$type]['table'];
        $txColumn = $transactionMap[$type]['column'];

        $countResult = $this->db->query(
            "SELECT COUNT(*) AS total FROM {$txTable} WHERE user_id = :user_id AND {$txColumn} = :old_id",
            [
                'user_id' => $userId,
                'old_id' => $oldCategoryId
            ]
        )->find();

        $total = (int) ($countResult['total'] ?? 0);

        if ($total === 0) {
            return 0;
        }

        $otherCategoryId = $this->getOrCreateOtherCategoryId($type, $userId);

        $this->db->query(
            "UPDATE {$txTable} SET {$txColumn} = :new_id WHERE user_id = :user_id AND {$txColumn} = :old_id",
            [
                'new_id' => $otherCategoryId,
                'user_id' => $userId,
                'old_id' => $oldCategoryId
            ]
        );

        return $total;
    }

    private function getOrCreateOtherCategoryId(string $type, int $userId): int
    {
        $table = self::CATEGORY_TABLES[$type];

        $other = $this->db->query(
            "SELECT id FROM {$table} WHERE user_id = :user_id AND LOWER(name) = 'inne' LIMIT 1",
            ['user_id' => $userId]
        )->find();

        if ($other) {
            return (int) $other['id'];
        }

        $this->insertCategory($type, $userId, 'Inne');

        $created = $this->db->query(
            "SELECT id FROM {$table} WHERE user_id = :user_id AND LOWER(name) = 'inne' LIMIT 1",
            ['user_id' => $userId]
        )->find();

        return (int) $created['id'];
    }

    public function getUserById(int $userId): ?array
    {
        $user = $this->db->query(
            "SELECT id, name, email FROM users WHERE id = :id",
            ['id' => $userId]
        )->find();

        return $user ?: null;
    }

    public function updateUser(int $userId, array $formData): array
    {
        $name = trim($formData['name'] ?? '');
        $email = trim($formData['email'] ?? '');
        $password = $formData['password'] ?? '';
        $confirmPassword = $formData['confirm_password'] ?? '';

        if ($name === '' || mb_strlen($name) < 2) {
            return [
                'alertClass' => 'alert-danger',
                'alertText' => 'Imię musi zawierać co najmniej 2 znaki.'
            ];
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return [
                'alertClass' => 'alert-danger',
                'alertText' => 'Podaj poprawny adres e-mail.'
            ];
        }

        $existingUser = $this->db->query(
            "SELECT id FROM users WHERE email = :email AND id != :id",
            [
                'email' => $email,
                'id' => $userId
            ]
        )->find();

        if ($existingUser) {
            return [
                'alertClass' => 'alert-danger',
                'alertText' => 'Podany adres e-mail jest już przypisany dla innego konta.'
            ];
        }

        if ($password !== '' || $confirmPassword !== '') {
            if (mb_strlen($password) < 6) {
                return [
                    'alertClass' => 'alert-danger',
                    'alertText' => 'Nowe hasło musi liczyć co najmniej 6 znaków.'
                ];
            }

            if ($password !== $confirmPassword) {
                return [
                    'alertClass' => 'alert-danger',
                    'alertText' => 'Wpisane hasła nie są identyczne.'
                ];
            }

            $hashedPassword = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);

            $this->db->query(
                "UPDATE users 
             SET name = :name, email = :email, password = :password, updated_at = NOW() 
             WHERE id = :id",
                [
                    'name' => $name,
                    'email' => $email,
                    'password' => $hashedPassword,
                    'id' => $userId
                ]
            );
        } else {
            $this->db->query(
                "UPDATE users 
             SET name = :name, email = :email, updated_at = NOW() 
             WHERE id = :id",
                [
                    'name' => $name,
                    'email' => $email,
                    'id' => $userId
                ]
            );
        }

        $_SESSION['name'] = $name;

        return [
            'alertClass' => 'alert-success',
            'alertText' => 'Dane użytkownika zostały pomyślnie zaktualizowane.'
        ];
    }

    public function deleteAccount(int $userId, string $password): array
    {
        if ($password === '') {
            return [
                'success' => false,
                'alertClass' => 'alert-danger',
                'alertText' => 'Podaj hasło, aby potwierdzić usunięcie konta'
            ];
        }

        $user = $this->db->query(
            "SELECT password FROM users WHERE id = :id",
            ['id' => $userId]
        )->find();

        if (!$user || !password_verify($password, $user['password'])) {
            return [
                'success' => false,
                'alertClass' => 'alert-danger',
                'alertText' => 'Podane hasło jest nieprawidłowe. Konto nie zostało usunięte.'
            ];
        }

        try {
            $this->db->beginTransaction();

            $this->db->query("DELETE FROM income WHERE user_id = :id", ['id' => $userId]);
            $this->db->query("DELETE FROM expense WHERE user_id = :id", ['id' => $userId]);
            $this->db->query("DELETE FROM users WHERE id = :id", ['id' => $userId]);

            $this->db->commit();

            return [
                'success' => true,
                'alertClass' => 'alert-success',
                'alertText' => 'Konto zostało pomyślnie usunięte.'
            ];
        } catch (\Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }

            return [
                'success' => false,
                'alertClass' => 'alert-danger',
                'alertText' => 'Wystąpił błąd podczas usuwania konta. Spróbuj ponownie.'
            ];
        }
    }
}
