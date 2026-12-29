<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Http\Request;
use Throwable;

class Handler extends ExceptionHandler
{
    /**
     * The list of the inputs that are never flashed to the session on validation exceptions.
     *
     * @var array<int, string>
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Register the exception handling callbacks for the application.
     */
    public function register(): void
    {
        $this->reportable(function (Throwable $e) {
            logger()->warning('Project not found', [
                'project_id' => $e->getProjectId(),
                'error' => $e->getMessage(),
            ]);

            return false;
        });

        $this->renderable(function (ProjectNotFoundException $e, Request $request) {
            return response()->json([
                'message' => $e->getMessage(),
            ]);
        });
    }
}
