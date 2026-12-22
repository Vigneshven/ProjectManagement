<?php

namespace App\Services;


class ExportConfiguration
{
    public function __construct(
        public array $formats,
        public string $defaultFormat,
        public string $filenamePrefix
    ) {

    }
}