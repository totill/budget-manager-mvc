<?php

declare(strict_types=1);

namespace App\Middleware;

use Framework\Contracts\MiddlewareInterface;
use Framework\TemplateEngine;

class FlashMiddleware implements MiddlewareInterface
{
    public function __construct(private TemplateEngine $view) {}

    public function process(callable $next)
    {
        $this->view->addGlobal('errors', $_SESSION['errors'] ?? []);

        unset($_SESSION['errors']);

        $this->view->addGlobal('oldFormData', $_SESSION['oldFormData'] ?? []);

        unset($_SESSION['oldFormData']);

        $this->view->addGlobal('flashMessage', $_SESSION['flashMessage'] ?? null);

        unset($_SESSION['flashMessage']);

        $this->view->addGlobal('alertClass', $_SESSION['alertClass'] ?? '');

        unset($_SESSION['alertClass']);

        $next();
    }
}
