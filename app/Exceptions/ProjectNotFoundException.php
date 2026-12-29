<?php

namespace App\Exceptions;

use Exception;

class ProjectNotFoundException extends Exception
{
    protected int $projectId;

    public function __construct(int $projectId, string $message = 'Project not found')
    {
        $this->projectId = $projectId;

        parent::__construct($message);
    }

    public function getProjectId(): int
    {
        return $this->projectId;
    }
}