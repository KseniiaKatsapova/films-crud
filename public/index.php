<?php

require_once __DIR__ . '/../app/controllers/FilmController.php';

$controller = new FilmController();

$action = $_GET['action'] ?? 'create';

if ($action === 'store') {
    $controller->store();
} else {
    $controller->create();
}