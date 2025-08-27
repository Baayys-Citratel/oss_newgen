<?php

namespace App\Http\Controllers\oss_module\workorder\IKR;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AssignWoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if($request->isMethod('post')){
          $mode = $request->input('mode');
          if($mode == 'assignWo'){
            return response()->json([
                'status'  => 'success',
                'message' => 'Work order assigned successfully.',
            ], 201);
          } else {
            return response()->json([
                'status'  => 'error',
                'message' => 'Invalid mode specified.',
            ], 400);
          }
        }
        return view('content.oss_module.workorder.IKR.assignTeam.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
