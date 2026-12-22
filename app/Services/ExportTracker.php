<?php

namespace App\Services;

class ExportTracker
{
    public string $exportId;

    public function __construct()
    {
        $this->exportId = uniqid('export_');
    }

}