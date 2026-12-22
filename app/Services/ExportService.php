<?php


namespace App\Services;

class ExportService
{
    public function __construct(
        private string $format,
        private int $maxRecords,
    ) {

    }

    public function getConfiguration(): array
    {
        return [
            'format' => $this->format,
            'max_records' => $this->maxRecords,
        ];
    }
}