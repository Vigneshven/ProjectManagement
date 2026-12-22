<?php

namespace App\Contracts;

use App\Models\User;

interface ProjectExporter
{
    public function export(User $user);
}