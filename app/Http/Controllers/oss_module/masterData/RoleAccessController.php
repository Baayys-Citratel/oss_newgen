<?php

namespace App\Http\Controllers\oss_module\masterData;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Helpers\Helpers;

class RoleAccessController extends Controller
{
  public function index()
  {
    $roles = Helpers::curlGet(config('app.API_BACKEND_OSS') . '/api/v1/role-permissions')['data'];
    return view('content.oss_module.master-data.role-access.index', compact(
      'roles'
    ));
  }
}
