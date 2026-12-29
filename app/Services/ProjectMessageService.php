<?php

namespace App\Services;

class ProjectMessageService
{
    public function welcome(string $name): string
    {
        return "Welcome to Project Management, {$name}!";
    }
}