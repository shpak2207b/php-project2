<?php

namespace App\Controllers;

use Delight\Auth\Auth;

Class HomeController {
    private Auth $auth;

    public function __construct(Auth $auth)
    {
        $this->auth = $auth;
    }

    function index()
    {
        if ($this->auth->isLoggedIn()) {
            $userId = $this->auth->getUserId();
            echo "Привет, пользователь с ID $userId";
        } else {
            redirect("/login");
        }
    }
}
