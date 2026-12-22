<?php

namespace App\Http\Controllers;

use App\Contracts\ProjectExporter;
use Illuminate\Http\Request;

class AdminProjectController extends Controller
{
    //

    public function __construct(private ProjectExporter $projectExporter)
    {

    }

    public function testBinding()
    {
        return get_class($this->projectExporter);
    }

    public function export()
    {
        return $this->projectExporter->export(auth()->user());
    }
}
