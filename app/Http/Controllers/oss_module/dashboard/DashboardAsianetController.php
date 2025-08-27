<?php

namespace App\Http\Controllers\oss_module\dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Cookie;
use App\Helpers\Helpers;

class DashboardAsianetController extends Controller
{
    public function index()
    {
        // Dummy data for the dashboard view
        $dummyData = [
            'klien' => ['ASIANET'],
            'tipe_wo' => ['IKR - MT', 'IKR - IB', 'IKR - DSM'],
            'region' => ['JABODETABEK', 'JAWA BARAT', 'JAWA TENGAH', 'JAWA TIMUR', 'TES NEW RELOKASI', 'BALI', 'SULAWESI', 'KALIMANTAN TIMUR', 'KALIMANTAN SELATAN', 'SUMBAR'],
            'kota' => ['JAKARTA', 'BANDUNG', 'YOGYAKARTA', 'SOLO', 'KLATEN', 'SRAGEN', 'SEMARANG', 'MALANG', 'SURABAYA', 'PURWOKERTO', 'TEST AREA', 'BALI', 'LABUAN BAJO', 'MANGGARAI', 'MAKASSAR', 'BALIKPAPAN', 'BANJARMASIN', 'TANGERANG', 'MEDAN', 'DENPASAR', 'PONOROGO 1'],
            // ...tambahkan data dummy lain sesuai kebutuhan tampilan
        ];
        return view('content.oss_module.dashboard.asianet-dashboard', $dummyData);
    }
}
