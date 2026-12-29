<?php

namespace App\Facades;

use Illuminate\Support\Facades\Facade;

class ProjectMessage extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return 'project-message';
    }
}