<?php

declare(strict_types=1);

namespace App\Controllers;

use Framework\TemplateEngine;
use App\Services\{ValidatorService, TransactionService};
use App\Config\Categories;
use DateTime;

class TransactionController
{
    public function __construct(
        private TemplateEngine $view,
        private ValidatorService $validatorService,
        private TransactionService $transactionService
    ) {}

    public function createViewIncome()
    {
        $categories = $this->transactionService->getUserIncomeCategories((int) $_SESSION['user']);

        echo $this->view->render("transactions/income.php", [
            'pageTitle' => 'Dodaj przychód',
            'categories' => $categories,
        ]);
    }

    public function createIncome()
    {
        $categories = $this->transactionService->getUserIncomeCategories((int) $_SESSION['user']);
        $allowedCategoryIds = array_map('intval', array_column($categories, 'id'));

        $this->validatorService->validateIncome($_POST, $allowedCategoryIds);

        $amount = $this->transactionService->createIncome($_POST);
        $formattedAmount = formatAmount($amount);

        $_SESSION['flashMessage'] = "Dodano kwotę przychodu w wysokości: {$formattedAmount} zł";

        redirectTo('/main-menu');
    }

    public function createViewExpense()
    {
        $categories = $this->transactionService->getUserExpenseCategories((int) $_SESSION['user']);
        $paymentMethods = $this->transactionService->getUserPaymentMethods((int) $_SESSION['user']);

        echo $this->view->render("transactions/expense.php", [
            'pageTitle' => 'Dodaj wydatek',
            'categories' => $categories,
            'paymentMethods' => $paymentMethods
        ]);
    }

    public function createExpense()
    {
        $categories = $this->transactionService->getUserExpenseCategories((int) $_SESSION['user']);
        $allowedCategoryIds = array_map('intval', array_column($categories, 'id'));

        $paymentMethods = $this->transactionService->getUserPaymentMethods((int) $_SESSION['user']);
        $allowedPaymentMethodIds = array_map('intval', array_column($paymentMethods, 'id'));

        $this->validatorService->validateExpense($_POST, $allowedCategoryIds, $allowedPaymentMethodIds);

        $amount = $this->transactionService->createExpense($_POST);
        $formattedAmount = formatAmount($amount);

        $_SESSION['flashMessage'] = "Dodano nową kwotę wydatku w wysokości: {$formattedAmount} zł";

        redirectTo('/main-menu');
    }

    public function showBalance()
    {
        $userId = (int) $_SESSION['user'];

        $selectedPeriod = $_GET['chooseDate'] ?? $_SESSION['selected_period'] ?? 'current_month';
        $_SESSION['selected_period'] = $selectedPeriod;

        $customStart = $this->sanitizeDate($_GET['customStartDate'] ?? null);
        $customEnd = $this->sanitizeDate($_GET['customEndDate'] ?? null);

        $dates = $this->transactionService->calculateDates($selectedPeriod, $customStart, $customEnd);
        $incomes = $this->transactionService->getUserIncomes((int) $userId, $dates['start'], $dates['end']);
        $expenses = $this->transactionService->getUserExpenses((int) $userId, $dates['start'], $dates['end']);

        $balance = $this->transactionService->createBalance(
            $incomes['sumIncomes'],
            $expenses['sumExpenses']
        );

        $viewData = [
            'selected_period' => $selectedPeriod,
            'startDate' => $dates['start'],
            'endDate' => $dates['end'],
            'incomes' => $incomes['incomes'],
            'incomesCount' => $incomes['incomesCount'],
            'sumIncomes' => $incomes['sumIncomes'],
            'expenses' => $expenses['expenses'],
            'expensesCount' => $expenses['expensesCount'],
            'sumExpenses' => $expenses['sumExpenses'],
            'balance' => $balance,
            'incomeByCategory' => $incomes['incomeByCategory'],
            'expenseByCategory' => $expenses['expenseByCategory']
        ];

        $viewData['pageTitle'] = 'Bilans';

        echo $this->view->render("transactions/balance.php", $viewData);
    }

    private function sanitizeDate(?string $date): ?string
    {
        if ($date === null || $date === '') {
            return null;
        }

        $parsed = DateTime::createFromFormat('Y-m-d', $date);

        return ($parsed && $parsed->format('Y-m-d') === $date) ? $date : null;
    }
}
