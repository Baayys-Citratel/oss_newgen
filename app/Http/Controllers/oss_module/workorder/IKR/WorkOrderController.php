<?php

namespace App\Http\Controllers\oss_module\workorder\IKR;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Cookie;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Helpers\Helpers;

class WorkOrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if($request->isMethod('POST')){
          if(isset($request->mode)){
            if($request->mode == 'dataWo'){
              $search = collect($request->columns)
                          ->filter(fn($col) => !empty($col['search']['value']))
                          ->map(fn($col) => [
                              'field' => $col['data'],
                              'value' => $col['search']['value'],
                          ])
                          ->values()
                          ->all();

              $datas =  Helpers::curlPost(config('app.API_BACKEND_OSS') . '/api/v1/wo/list', [
                  "dateFrom"    => $request->dateFrom ?? date('Y-m-d'),
                  "dateTo"      => $request->dateTo ?? date('Y-m-d'),
                  "regionId"    => $request->region ?? null,
                  "klienId"     => $request->client ?? null,
                  "jenisTipeWo" => "IKR",
                  "start"       => $request->start ?? 0,
                  "length"      => $request->length ?? 10,
                  "search"      => $request->search['value'] ?? '',
                  "searches"    => $search,
                  "orderField"  => isset($request->columns) ? ($request->columns[$request->order[0]['column']]['data'] ?? 'no_wo') : 'no_wo',
                  "orderDir"    => $request->order[0]['dir'] ?? 'desc',
              ]);

              $datas = [
                  'draw'            => $request->draw,
                  'recordsTotal'    => $datas['meta']['recordsTotal'],
                  'recordsFiltered' => $datas['meta']['recordsFiltered'],
                  'data'            => $datas['data'],
              ];
            } else if($request->mode == 'detailWo'){
              $datas =  Helpers::curlPost(config('app.API_BACKEND_OSS') . '/api/v1/wo/list', [
                "woId"      => $request->woId,
                "dateFrom"  => $request->dateFrom,
                "dateTo"    => $request->dateTo,
              ]);
              // dd($datas);
              $datas = $datas['data'][0];
            } else if($request->mode == 'activeOrDelete'){
              $datas =  Helpers::curlPatch(config('app.API_BACKEND_OSS') . '/api/v1/wo/status', [
                "woId"    => $request->woId,
                "flag"    => $request->flag
              ]);
            } else {
              $res = [
                'status'  => 'forbidden',
                'message' => 'Invalid request '. (isset($request->mode) ? $request->mode : ''),
              ];

              return response()->json($res, 403);
            }

            return response()->json($datas, 200);
          }
        }

        return view('content.oss_module.workorder.IKR.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('content.oss_module.workorder.IKR.create');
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
