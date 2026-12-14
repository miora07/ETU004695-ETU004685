<?php

require_once __DIR__ . '/../app/controllers/userController.php';

$controller = new UserController();

$controller->index();
