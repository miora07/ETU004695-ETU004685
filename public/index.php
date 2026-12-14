<?php

require_once __DIR__ . '/../app/Controllers/userController.php';

$controller = new UserController();

$controller->index();
