<?php

namespace App\Http\Controllers\oss_module\masterData;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use App\Helpers\Helpers;

class MasterDataController extends Controller
{
    protected array $cacheMap = [];

    public function __construct()
    {
        $this->cacheMap = [
            'getWorkType'       => fn($r) => ['key' => 'getWorkType_' . $r->client . '_' . $r->wotype, 'ttl' => 600],
            'getWoTypeClient'   => fn($r) => ['key' => 'getWoTypeClient_' . $r->id . '_' . $r->jenis, 'ttl' => 600],
            'getCabangRegion'   => fn($r) => ['key' => 'getCabangRegion_' . $r->regionId, 'ttl' => 900],
            'getWoType'         => fn($r) => ['key' => 'getWoType_' . $r->jenis, 'ttl' => 900],
            'getRole'           => fn($r) => ['key' => 'getRole_' . $r->id, 'ttl' => 300],
            'getSlotSchedule'   => fn($r) => ['key' => 'getSlotSchedule', 'ttl' => 600],
            'getAreaRegion'     => fn($r) => ['key' => 'getAreaRegion', 'ttl' => 1800],
            'getJenisWo'        => fn($r) => ['key' => 'getJenisWo', 'ttl' => 3600],
            'getRegion'         => fn($r) => ['key' => 'getRegion', 'ttl' => 3600],
            'getClient'         => fn($r) => ['key' => 'getClient', 'ttl' => 1800],
            'getTeam'           => fn($r) => ['key' => 'getTeam', 'ttl' => 10],
        ];
    }

    public function getData(Request $request)
    {
        $request->validate([
            'mode' => 'required|string',
        ]);

        $mode = $request->mode;

        if (!isset($this->cacheMap[$mode])) {
            return response()->json(['message' => 'Invalid mode'], 400);
        }

        // Ambil cache info berdasarkan mode & parameter dari request
        $cacheInfo = ($this->cacheMap[$mode])($request);
        $cacheKey = $cacheInfo['key'];
        $ttl = $cacheInfo['ttl'];

        // Simpan ke cache jika belum ada
        $data = Cache::remember($cacheKey, $ttl, function () use ($mode, $request) {
            $apiOss = config('app.API_BACKEND_OSS');
            $apiSementaun = config('app.API_BACKEND_SEMENTAUN');

            return match ($mode) {
                'getRegion'       => Helpers::curlGet("$apiOss/api/v1/wo/region"),
                'getClient'       => Helpers::curlGet("$apiOss/api/v1/wo/klien"),
                'getAreaRegion'   => Helpers::curlGet("$apiOss/api/v1/wo/area-region"),
                'getSlotSchedule' => Helpers::curlGet("$apiOss/api/v1/wo/slot"),
                'getJenisWo'      => Helpers::curlGet("$apiOss/api/v1/wo/jeniswo"),
                'getTeam'         => Helpers::curlPost("$apiOss/api/v1/wo/team", [
                    'team_date'   => $request->team_date ?? date('Y-m-d')
                ]),
                'getRole'         => Helpers::curlPost("$apiOss/api/v1/role-permissions/details", [
                    'id'          => $request->id
                ]),
                'getWoTypeClient' => Helpers::curlPost("$apiOss/api/v1/wo/rel-tipewo-klien", [
                    'klienId'     => $request->id,
                    'jenisTipeWo' => $request->jenis
                ]),
                'getWorkType'     => Helpers::curlPost("$apiOss/api/v1/wo/tipe-pekerjaan", [
                    'klienId'     => $request->client,
                    'TipeWoId'    => $request->wotype
                ]),
                'getCabangRegion' => Helpers::curlPost("$apiOss/api/v1/wo/cabang-region", [
                    'RegionId'    => $request->regionId ?? null
                ]),
                'getWoType'       => Helpers::curlPost("$apiOss/api/v1/wo/tipewo", [
                    'jenisTipeWo' => $request->jenis
                ]),
                'getSlotSchedule' => [
                    'data' => [
                        [
                            'id'           => 1,
                            'slot_name'    => 'Slot 1',
                            'time_1'       => '08:00',
                            'time_2'       => '10:00',
                            'flag_special' => 0,
                        ],
                        [
                            'id'           => 2,
                            'slot_name'    => 'Slot khusus',
                            'time_1'       => '00:00',
                            'time_2'       => '23:59',
                            'flag_special' => 1,
                        ],
                        [
                            'id'           => 3,
                            'slot_name'    => 'Slot 2',
                            'time_1'       => '10:00',
                            'time_2'       => '12:00',
                            'flag_special' => 0,
                        ],
                        [
                            'id'           => 4,
                            'slot_name'    => 'Slot 3',
                            'time_1'       => '12:00',
                            'time_2'       => '14:00',
                            'flag_special' => 0,
                        ],
                        [
                            'id'           => 5,
                            'slot_name'    => 'Slot 4',
                            'time_1'       => '14:00',
                            'time_2'       => '16:00',
                            'flag_special' => 0,
                        ],
                        [
                            'id'           => 6,
                            'slot_name'    => 'Slot 5',
                            'time_1'       => '16:00',
                            'time_2'       => '18:00',
                            'flag_special' => 0,
                        ],
                        [
                            'id'           => 7,
                            'slot_name'    => 'Slot 6',
                            'time_1'       => '18:00',
                            'time_2'       => '20:00',
                            'flag_special' => 0,
                        ],
                        [
                            'id'           => 8,
                            'slot_name'    => 'Slot 7',
                            'time_1'       => '20:00',
                            'time_2'       => '22:00',
                            'flag_special' => 0,
                        ],
                        [
                            'id'           => 9,
                            'slot_name'    => 'Slot 8',
                            'time_1'       => '22:00',
                            'time_2'       => '23:59',
                            'flag_special' => 0,
                        ],
                    ],
                ],
                'getTeam' => [
                    'data' => [
                      [
                          'id' => 1,
                          'label_name' => 'BGR 1-1-250705 | C2302003 - ASEP HADIANSYAH - LEADER | C2302014 - IRWAN SOPHIAN - ENGINEERING',
                      ],
                      [
                          'id' => 2,
                          'label_name' => 'BGR 2-1-250705 | C2302023 - MUHAMMAD KHOIRUL IQBAL - ENGINEERING',
                      ],
                      [
                          'id' => 3,
                          'label_name' => 'BGR 3-1-250705 | C2302017 - M BENI FAJAR - ENGINEERING',
                      ],
                      [
                          'id' => 4,
                          'label_name' => 'BJM-1-250705 | C2411033 - MUHAMMAD HUJONO | C2501041 - AHMAD NASIR',
                      ],
                      [
                          'id' => 5,
                          'label_name' => 'BJM-2-250705 | C2501203 - M BADARUDDIN',
                      ],
                      [
                          'id' => 6,
                          'label_name' => 'BJM-3-250705 | C2010030 - IMAM SHOLEHIN - TEKNISI | C2403038 - AHMAD JAYADI - TEKNISI',
                      ],
                      [
                          'id' => 7,
                          'label_name' => 'BJM-4-250705 | C2103040 - M KHAIR - TEKNISI | C2103041 - MUHAMMAD RIANNOR - TEKNISI',
                      ],
                      [
                          'id' => 8,
                          'label_name' => 'BJM-5-250705 | C2110024 - MUHAMMAD SUBUR - TEKNISI | C2303047 - DANI AKBAR - TEKNISI',
                      ],
                      [
                          'id' => 9,
                          'label_name' => 'BJM-6-250705 | C2207062 - MUHAMMAD ZAINUDDIN - TEKNISI | C2311011 - MUHAMMAD ZAKY FAHMI - TEKNISI',
                      ],
                      [
                          'id' => 10,
                          'label_name' => 'BPN1-1-250705 | C2404177 - SURYA LESMANA - TEKNISI | C2407950 - MUHAMMAD HILWAN MIYAZAKI I.A',
                      ],
                      [
                          'id' => 11,
                          'label_name' => 'BPN2-1-250705 | C2411173 - ANANDA ARYA ATMAJA | C2412170 - HANNAN MUSHAWIR',
                      ],
                      [
                          'id' => 12,
                          'label_name' => 'BPN3-1-250705 | C2404068 - RONI GUNAWAN PURBA',
                      ],
                      [
                          'id' => 13,
                          'label_name' => 'BPN4-1-250705 | C2502167 - ANGGA RISHARD LEONARD B.ADOE',
                      ],
                      [
                          'id' => 14,
                          'label_name' => 'BPN5-1-250705 | C2504048 - AHMAD DJENAL',
                      ],
                      [
                          'id' => 15,
                          'label_name' => 'BPN6-1-250705 | C2411172 - AGUNG WIDODO | C2504130 - FAREL',
                      ],
                    ]
                ],
            };
        });

        return $data;
    }

    public function clearCache(Request $request)
    {
      foreach ($this->cacheMap as $modeKey => $keyResolver) {
          // Gunakan request sekarang sebagai dummy param
          $cacheInfo = $keyResolver($request);
          $cacheKey = $cacheInfo['key'];

          Cache::forget($cacheKey);
      }

      return response()->json([
          'message' => 'Master data cache cleared successfully',
      ], 200);
    }

    public function getCache(Request $request){
      $files = new \Illuminate\Filesystem\Filesystem();
      $cachePath = storage_path('framework/cache/data');

      function formatBytes($bytes, $precision = 2)
      {
          $units = ['B', 'KB', 'MB', 'GB', 'TB'];

          $bytes = max($bytes, 0);
          $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
          $pow = min($pow, count($units) - 1);

          $bytes /= (1 << (10 * $pow));

          return round($bytes, $precision) . ' ' . $units[$pow];
      }

      $allKeys = 0;
      $totalSize = 0;

      foreach ($files->allFiles($cachePath) as $file) {
          $size = $file->getSize();
          $totalSize += $size;

          $allKeys++;
      }

      return response()->json([
        'total_files' => $allKeys,
        'total_size'  => formatBytes($totalSize),
      ]);
    }
}
