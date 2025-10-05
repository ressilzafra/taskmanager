<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function fetch()
    {
        $data = Project::get();

        return response()->json($data);
    }
}
