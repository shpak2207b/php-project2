<?php

namespace App\Controllers;

use App\Models\User ;
use League\Plates\Engine;

Class RegisterController {
    private Engine $templates;

    public function __construct(Engine $templates)
    {
        $this->templates = $templates;
    }

    public function showRegisterForm()
    {
        echo $this->templates->render('page_register', ['name' => 'name']);
    }

    public function register()
    {
        $email = $_POST['email'];
        $password = $_POST['password'];

        $user = User::create(null, $email, $password);

        //ТУТ ОСТАНОВИЛСЯ
    }
}