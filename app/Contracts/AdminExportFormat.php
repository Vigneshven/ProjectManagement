<?php

namespace App\Contracts;

interface AdminExportFormat
{
    public function format();
    public function name();
}