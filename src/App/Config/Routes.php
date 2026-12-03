<?php

declare(strict_types=1);

namespace App\Config;

use Framework\App;
use App\Controllers\{
    HomeController,
    AboutController,
    AuthController,
    TransactionController,
    ErrorController,
    SettingsController
};
use App\Middleware\{AuthRequiredMiddleware, GuestOnlyMiddleware};

function registerRoutes(App $app)
{
    $app->get('/', [HomeController::class, 'home'])->add(AuthRequiredMiddleware::class);
    $app->get('/about', [AboutController::class, 'about']);
    $app->get('/register', [AuthController::class, 'registerView'])->add(GuestOnlyMiddleware::class);
    $app->post('/register', [AuthController::class, 'register'])->add(GuestOnlyMiddleware::class);
    $app->get('/login', [AuthController::class, 'loginView'])->add(GuestOnlyMiddleware::class);
    $app->post('/login', [AuthController::class, 'login'])->add(GuestOnlyMiddleware::class);
    $app->get('/main-menu', [AuthController::class, 'mainMenuView'])->add(AuthRequiredMiddleware::class);
    $app->get('/logout', [AuthController::class, 'logout'])->add(AuthRequiredMiddleware::class);
    $app->get('/income', [TransactionController::class, 'createViewIncome'])->add(AuthRequiredMiddleware::class);
    $app->post('/income', [TransactionController::class, 'createIncome'])->add(AuthRequiredMiddleware::class);
    $app->get('/expense', [TransactionController::class, 'createViewExpense'])->add(AuthRequiredMiddleware::class);
    $app->post('/expense', [TransactionController::class, 'createExpense'])->add(AuthRequiredMiddleware::class);
    $app->get('/balance', [TransactionController::class, 'showBalance'])->add(AuthRequiredMiddleware::class);
    $app->get('/settings', [SettingsController::class, 'editView'])->add(AuthRequiredMiddleware::class);
    $app->post('/settings/edit-category', [SettingsController::class, 'editCategory'])->add(AuthRequiredMiddleware::class);
    $app->post('/settings/add-category', [SettingsController::class, 'addCategory'])->add(AuthRequiredMiddleware::class);
    $app->delete('/settings/delete-category', [SettingsController::class, 'deleteCategory'])->add(AuthRequiredMiddleware::class);
    $app->post('/settings/update-user', [SettingsController::class, 'updateUser'])->add(AuthRequiredMiddleware::class);
    $app->delete('/settings/delete-account', [SettingsController::class, 'deleteAccount'])->add(AuthRequiredMiddleware::class);

    $app->setErrorHandler([ErrorController::class, 'notFound']);
}
