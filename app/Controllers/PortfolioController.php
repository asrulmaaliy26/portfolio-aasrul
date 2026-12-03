<?php

namespace App\Controllers;

class PortfolioController extends BaseController
{
    public function index(): string
    {
        return view('portfolio/index', [
            'activeBackend'  => 'php',
            'activeFrontend' => 'vanilla',
        ]);
    }
}
