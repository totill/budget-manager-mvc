<?php

declare(strict_types=1);

namespace App\Controllers;

use Framework\TemplateEngine;
use App\Services\{ValidatorService, SettingsService, TransactionService};

class SettingsController
{
    public function __construct(
        private TemplateEngine $view,
        private ValidatorService $validatorService,
        private SettingsService $settingsService,
        private TransactionService $transactionService
    ) {}

    public function editView()
    {
        $userId = (int) $_SESSION['user'];

        echo $this->view->render("settings.php", [
            'pageTitle' => 'Ustawienia',
            'user' => $this->settingsService->getUserById($userId),
            'incomeCategories' => $this->transactionService->getUserIncomeCategories($userId),
            'expenseCategories' => $this->transactionService->getUserExpenseCategories($userId),
            'paymentMethods' => $this->transactionService->getUserPaymentMethods($userId),
        ]);
    }

    public function updateUser()
    {
        $userId = (int) $_SESSION['user'];
        $result = $this->settingsService->updateUser($userId, $_POST);

        $_SESSION['flashMessage'] = $result;
        $_SESSION['alertClass']   = $result['alertClass'];

        redirectTo('/settings');
    }

    public function settings(): void
    {
        $userId = (int) $_SESSION['user'];

        $incomeCategories  = $this->transactionService->getUserIncomeCategories($userId);
        $expenseCategories = $this->transactionService->getUserExpenseCategories($userId);
        $paymentMethods    = $this->transactionService->getUserPaymentMethods($userId);

        echo $this->view->render('/settings.php', [
            'incomeCategories'  => $incomeCategories,
            'expenseCategories' => $expenseCategories,
            'paymentMethods'    => $paymentMethods
        ]);
    }

    public function editCategory(): void
    {
        $userId     = (int) $_SESSION['user'];
        $type       = $_POST['category_type'] ?? '';
        $categoryId = (int) ($_POST['category_id'] ?? 0);
        $newName    = trim($_POST['new_name'] ?? '');

        $result = $this->settingsService->editCategory($type, $userId, $categoryId, $newName);

        $_SESSION['flashMessage'] = $result['alertText'];
        $_SESSION['alertClass']   = $result['alertClass'];

        redirectTo('/settings');
    }

    public function addCategory(): void
    {
        $userId     = (int) $_SESSION['user'];
        $type       = $_POST['category_type'] ?? '';
        $name    = trim($_POST['category_name'] ?? '');

        $result = $this->settingsService->addCategory($type, $userId, $name);

        $_SESSION['flashMessage'] = $result['alertText'];
        $_SESSION['alertClass'] = $result['alertClass'];

        redirectTo('/settings');
    }

    public function deleteCategory(): void
    {
        $userId     = (int) $_SESSION['user'];
        $type       = $_POST['category_type'] ?? '';
        $categoryId = (int) ($_POST['category_id'] ?? 0);

        $result = $this->settingsService->deleteCategory($type, $userId, $categoryId);

        $_SESSION['flashMessage'] = $result['alertText'];
        $_SESSION['alertClass'] = $result['alertClass'];

        redirectTo('/settings');
    }

    public function deleteAccount(): void
    {
        $userId = (int) $_SESSION['user'];
        $password = $_POST['password'] ?? '';

        $result = $this->settingsService->deleteAccount($userId, $password);

        if ($result['success']) {
            unset($_SESSION['user'], $_SESSION['name']);
            session_regenerate_id(true);

            $_SESSION['flashMessage'] = $result['alertText'];
            $_SESSION['alertClass'] = $result['alertClass'];

            redirectTo('/login');
        }

        $_SESSION['flashMessage'] = $result['alertText'];
        $_SESSION['alertClass'] = $result['alertClass'];

        redirectTo('/settings');
    }
}
