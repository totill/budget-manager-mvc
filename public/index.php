<?php

include __DIR__ . "/../src/App/functions.php";

$app = include __DIR__ . '/../src/App/bootstrap.php';

if (str_starts_with($_SERVER['REQUEST_URI'], '/public')) {
    $_SERVER['REQUEST_URI'] = substr($_SERVER['REQUEST_URI'], 7) ?: '/';
}

$app->run();
