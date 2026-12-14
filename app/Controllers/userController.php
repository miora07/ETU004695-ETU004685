<?php

require_once __DIR__ . '/../Models/users.php';

class userController
{
    public function index()
    {
        $user = new User();

        $users = $user->getAllUsers();

        require_once __DIR__ . '/../views/users/index.php';
    }
}
