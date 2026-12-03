<?php

declare(strict_types=1);

namespace App\Services;

use Framework\Database;
// use App\Exceptions\ValidationException;
use Framework\Exceptions\ValidationException;

class TransactionService
{
    public function __construct(private Database $db) {}

    public function getUserIncomeCategories(int $userId): array
    {
        return $this->db->query(
            "SELECT id, name FROM income_categories WHERE user_id = :user_id ORDER BY id ASC",
            [
                'user_id' => $userId
            ]
        )->findAll();
    }

    public function getUserExpenseCategories(int $userId): array
    {
        return $this->db->query(
            "SELECT id, name FROM expense_categories WHERE user_id = :user_id ORDER BY id ASC",
            [
                'user_id' => $userId
            ]
        )->findAll();
    }

    public function getUserPaymentMethods(int $userId): array
    {
        return $this->db->query(
            "SELECT id, name FROM expense_payment_methods WHERE user_id = :user_id ORDER BY id ASC",
            [
                'user_id' => $userId
            ]
        )->findAll();
    }

    public function createIncome(array $formData): string
    {
        $formattedDate = "{$formData['date']} 00:00:00";
        $amount = $this->normalizeAmount($formData['amount']);

        $this->db->query(
            "INSERT INTO income(user_id, amount, date, income_category_id, description)
            VALUES(:user_id, :amount, :date, :income_category_id, :description)",
            [
                'user_id' => $_SESSION['user'],
                'amount' => $amount,
                'date' => $formattedDate,
                'income_category_id' => (int) $formData['category'],
                'description' => $formData['description']
            ]
        );

        return $amount;
    }

    public function createExpense(array $formData): string
    {
        $formattedDate = "{$formData['date']} 00:00:00";
        $amount = $this->normalizeAmount($formData['amount']);

        $this->db->query(
            "INSERT INTO expense(user_id, amount, date, expense_category_id, expense_payment_method_id, description)
            VALUES(:user_id, :amount, :date, :expense_category_id, :expense_payment_method_id, :description)",
            [
                'user_id' => $_SESSION['user'],
                'amount' => $amount,
                'date' => $formattedDate,
                'expense_category_id' => (int) $formData['category'],
                'expense_payment_method_id' => (int) $formData['payment_method'],
                'description' => $formData['description']
            ]
        );

        return $amount;
    }

    public function calculateDates(string $period, ?string $customStart = null, ?string $customEnd = null): array
    {
        $currentDay = date('Y-m-d');
        $startDate = $currentDay;
        $endDate = $currentDay;

        switch ($period) {
            case 'current_month':
                $startDate = date('Y-m-01');
                $endDate = date('Y-m-t');
                break;

            case 'last_month':
                $lastMonthTimestamp = strtotime('first day of last month');
                $startDate = date('Y-m-01', $lastMonthTimestamp);
                $endDate = date('Y-m-t', $lastMonthTimestamp);
                break;

            case 'current_year':
                $startDate = date('Y-01-01');
                $endDate = date('Y-12-31');
                break;

            case 'custom':
                $startDate = !empty($customStart) ? $customStart : $currentDay;
                $endDate = !empty($customEnd) ? $customEnd : $currentDay;

                if ($startDate > $endDate) {
                    [$startDate, $endDate] = [$endDate, $startDate];
                }
                break;
        }

        return [
            'start' => $startDate,
            'end' => $endDate
        ];
    }

    public function getUserIncomes(int $userId,  string $startDate, string $endDate): array
    {
        $params = [
            'user_id' => $userId,
            'start_date' => $startDate . ' 00:00:00',
            'end_date' => $endDate . ' 23:59:59'
        ];

        $incomes = $this->db->query(
            "SELECT i.id, i.amount, DATE_FORMAT(i.date, '%Y-%m-%d') as date, ic.name AS category, i.description 
            FROM income i
            LEFT JOIN income_categories ic ON i.income_category_id = ic.id
            WHERE i.user_id = :user_id 
            AND i.date BETWEEN :start_date AND :end_date 
            ORDER BY i.date DESC",
            $params
        )->findAll();

        $incomeByCategory = $this->sumByCategory('income', $userId, $startDate, $endDate);

        return [
            'incomes' => $incomes,
            'incomesCount' => count($incomes),
            'sumIncomes' => array_sum($incomeByCategory),
            'incomeByCategory' => $incomeByCategory
        ];
    }

    public function getUserExpenses(int $userId,  string $startDate, string $endDate): array
    {
        $params =             [
            'user_id' => $userId,
            'start_date' => $startDate . ' 00:00:00',
            'end_date' => $endDate . ' 23:59:59'
        ];

        $expenses = $this->db->query(
            "SELECT e.id, e.amount, DATE_FORMAT(e.date, '%Y-%m-%d') as date, epm.name AS payment_method, ec.name AS category, e.description 
            FROM expense e
            LEFT JOIN expense_categories ec ON e.expense_category_id = ec.id
            LEFT JOIN expense_payment_methods epm ON e.expense_payment_method_id = epm.id
            WHERE e.user_id = :user_id 
            AND e.date BETWEEN :start_date AND :end_date 
            ORDER BY e.date DESC",
            $params
        )->findAll();

        $expenseByCategory = $this->sumByCategory('expense', $userId, $startDate, $endDate);

        return [
            'expenses' => $expenses,
            'expensesCount' => count($expenses),
            'sumExpenses' => array_sum($expenseByCategory),
            'expenseByCategory' => $expenseByCategory
        ];
    }

    public function createBalance(float $sumIncomes, float $sumExpenses): array
    {
        $balance = $sumIncomes - $sumExpenses;
        $formattedAmount = formatAmount($balance);

        if ($balance > 0) {
            return [
                'amount' => $formattedAmount,
                'balanceClass' => 'balance-positive',
                'alertClass' => 'alert-success',
                'alertText' => 'Świetnie! Bardzo dobrze zarządzasz finansami.'
            ];
        }

        if ($balance < 0) {
            return [
                'amount' => $formattedAmount,
                'balanceClass' => 'balance-negative',
                'alertClass' => 'alert-danger',
                'alertText' => 'Uwaga! Wpadasz w długi.'
            ];
        }

        return [
            'amount' => $formattedAmount,
            'balanceClass' => 'balance-zero',
            'alertClass' => 'alert-warning',
            'alertText' => 'Bilans zerowy.'
        ];
    }

    private function normalizeAmount(string $amount): string
    {
        $amount = str_replace([' ', ','], ['', '.'], trim($amount));

        if (!is_numeric($amount) || (float) $amount <= 0) {
            throw new ValidationException(['amount' => ['Kwota musi być liczbą większą od 0']]);
        }

        return number_format((float) $amount, 2, '.', '');
    }

    private function sumByCategory(string $table, int $userId, string $start, string $end): array
    {
        $allowed = ['income', 'expense'];
        if (!in_array($table, $allowed, true)) {
            throw new \InvalidArgumentException('Invalid table');
        }

        $categoryTable = "{$table}_categories";
        $foreignKey = "{$table}_category_id";

        $rows = $this->db->query(
            "SELECT COALESCE(c.name, 'Bez kategorii') AS category, SUM(t.amount) AS total
         FROM {$table} t
         LEFT JOIN {$categoryTable} c ON t.{$foreignKey} = c.id
         WHERE t.user_id = :user_id AND t.date BETWEEN :start AND :end
         GROUP BY category
         ORDER BY total DESC",
            ['user_id' => $userId, 'start' => "$start 00:00:00", 'end' => "$end 23:59:59"]
        )->findAll();

        return array_column($rows, 'total', 'category');
    }
}
