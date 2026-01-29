<?php

namespace App\Controllers;

use Framework\Http\Response;
use Framework\Controller\AbstractController;

class HomeController extends AbstractController
{
    public function index()
    {
        return $this->render('home.html.twig');
    }
}
