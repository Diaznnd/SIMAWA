<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Contoh data statistik - sesuaikan dengan model dan database Anda
        $statistics = [
            'total_workshop_aktif' => 14,
            'total_peserta_terdaftar' => 204,
            'total_request' => 40,
            'total_user' => 8840
        ];

        // Data untuk chart department
        $departmentData = [
            ['name' => 'Kedokteran', 'count' => 67],
            ['name' => 'Pertanian', 'count' => 53],
            ['name' => 'Sistem Informasi', 'count' => 44],
            ['name' => 'Teknik Sipil', 'count' => 27],
            ['name' => 'Farmasi', 'count' => 15],
        ];

        // Data untuk trend chart (contoh data bulanan)
        $trendData = $this->getTrendData();

        return view('admin/dashboard', compact('statistics', 'departmentData', 'trendData'));
    }

    private function getTrendData()
    {
        // Contoh implementasi untuk mendapatkan data trend
        // Sesuaikan dengan struktur database Anda
        $months = [];
        $data = [];
        
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $months[] = $date->format('M Y');
            
            // Simulasi data - ganti dengan query database yang sebenarnya
            $data[] = rand(50, 150);
        }

        return [
            'labels' => $months,
            'data' => $data
        ];
    }

    public function filterData(Request $request)
    {
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $faculty = $request->input('faculty');
        $department = $request->input('department');

        // Implementasi filter logic
        // Query database berdasarkan filter yang dipilih
        
        return response()->json([
            'status' => 'success',
            'data' => [
                // Data hasil filter
            ]
        ]);
    }
}