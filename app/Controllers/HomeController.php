<?php

namespace App\Controllers;

use Framework\Http\Response;

class HomeController
{

    public function __construct(
        private \Twig\Environment $twig) {}

    public function index()
    {
        dd($this->twig);
        return new Response('Hello from HomeController');
    }
}
