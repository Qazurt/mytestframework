<?php

namespace App\Controllers;

use Framework\Http\Response;

class HomeController
{
    public function index()
    {
        return new Response('Hello from HomeController');
    }
}
