<?php

require_once __DIR__ . '/../models/User.php';

class UserController
{
    public function index()
    {
        $user = new User();

        $users = $user->getAllUsers();

        require_once __DIR__ . '/../views/users/index.php';
    }
}
