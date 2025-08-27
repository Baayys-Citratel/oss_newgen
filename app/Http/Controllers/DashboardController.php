<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function asianetDashboard()
    {
        // Dummy data for the dashboard view
        $dummyData = [
            'from' => '2025-07-09',
            'to' => '2025-08-08',
            'klien' => ['ASIANET'],
            'tipe_wo' => ['IKR - MT', 'IKR - IB', 'IKR - DSM'],
            'region' => ['JABODETABEK', 'JAWA BARAT', 'JAWA TENGAH', 'JAWA TIMUR', 'TES NEW RELOKASI', 'BALI', 'SULAWESI', 'KALIMANTAN TIMUR', 'KALIMANTAN SELATAN', 'SUMBAR'],
            'kota' => ['JAKARTA', 'BANDUNG', 'YOGYAKARTA', 'SOLO', 'KLATEN', 'SRAGEN', 'SEMARANG', 'MALANG', 'SURABAYA', 'PURWOKERTO', 'TEST AREA', 'BALI', 'LABUAN BAJO', 'MANGGARAI', 'MAKASSAR', 'BALIKPAPAN', 'BANJARMASIN', 'TANGERANG', 'MEDAN', 'DENPASAR', 'PONOROGO 1'],
            // ...tambahkan data dummy lain sesuai kebutuhan tampilan
        ];
        return view('content.dashboard.asianet-dashboard', $dummyData);
    }
}
