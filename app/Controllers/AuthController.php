<?php

namespace App\Controllers;

use League\Plates\Engine;

Class AuthController {
    private Engine $templates;

    public function __construct(Engine $templates)
    {
        $this->templates = $templates;
    }
    public function showLoginForm()
    {
        echo $this->templates->render('page_login', ['name' => 'name']);
    }
    public function login()
    {

    }
}