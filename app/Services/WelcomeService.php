<?php

namespace App\Services;

class WelcomeService
{
    public function welcome(string $name): string
    {
        return "Olá, {$name}! Seja bem-vindo ao Chirper!";
    }
}