<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class UserDashboardController extends Controller
{
    public function index(Request $request)
    {
        $projects = $request->user()->projects();

        return response()->json([
            'summary' => [
                'total_projects' => (clone $projects)->count(),
                'pending_projects' => (clone $projects)->where('status', 'pending')->count(),
                'in_progress_projects' => (clone $projects)->where('status', 'in_progress')->count(),
                'completed_projects' => (clone $projects)->where('status', 'completed')->count(),
            ],
            'projects' => (clone $projects)->latest()->get()
        ]);
    }
}
