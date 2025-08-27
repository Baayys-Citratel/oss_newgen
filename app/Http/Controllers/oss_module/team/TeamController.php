<?php

namespace App\Http\Controllers\oss_module\team;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class TeamController extends Controller
{
    public function index()
    {
        $teams = [];
        // $teams = \App\Helpers\Helpers::curlGet(config('app.API_BACKEND_SEMENTAUN') . '/api/v1/team')['data'];
        return view('content.oss_module.team.index', compact('teams'));
    }

    public function create()
    {
        return view('content.oss_module.team.create');
    }
}
