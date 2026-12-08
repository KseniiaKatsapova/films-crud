<?php

require_once __DIR__ . '/../app/controllers/FilmController.php';

$controller = new FilmController();

$action = $_GET['action'] ?? 'index';

if ($action === 'store') {
    $controller->store();
} elseif ($action === 'create') {
    $controller->create();
} else {
    $controller->index();
}