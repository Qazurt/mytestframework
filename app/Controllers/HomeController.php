<?php

namespace App\Controllers;

use Framework\Http\Response;
use Framework\Controller\AbstractController;

class HomeController extends AbstractController
{
    public function index()
    {
        $twig = $this->container->get('twig');
        dd($twig);
        return new Response('Hello from HomeController');
    }
}
