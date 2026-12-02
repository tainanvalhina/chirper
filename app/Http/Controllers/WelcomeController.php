<?php

namespace App\Http\Controllers;

use App\Services\WelcomeService;

class WelcomeController extends Controller
{
    public function __construct(
        private WelcomeService $welcomeService
    ) {
    }

    public function index()
    {
        return $this->welcomeService->welcome('Maria');
    }
}