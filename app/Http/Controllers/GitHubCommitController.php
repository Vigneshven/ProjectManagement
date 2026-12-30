<?php

namespace App\Http\Controllers;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class GitHubCommitController extends Controller
{
    public function index()
    {
        try {
            $response = Http::timeout(5)->get(
                'https://api.github.com/repos/Vigneshven/ProjectManagement/commits',
                [
                    'per_page' => 5
                ]
            );
        } catch (ConnectionException $e) {
            return response()->json([
                'message' => 'GitHub is currently unreachable'
            ], 503);
        }

        if ($response->failed()) {
            return response()->json([
                'message' => 'Unable to fetch GitHub commits.',
            ], 502);
        }

        $commits = collect($response->json())->map(function ($items) {
            return [
                'message' => $items['commit']['message'],
                'author' => $items['commit']['author']['name'],
                'date' => $items['commit']['author']['date'],
                'url' => $items['html_url'],
            ];
        });

        return response()->json($commits);
    }
}
