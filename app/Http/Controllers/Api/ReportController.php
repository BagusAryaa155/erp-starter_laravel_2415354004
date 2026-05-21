<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;

class ReportController extends Controller
{
    public function report($year, $month)
    {
        $reports = [
            [
                'year' => 2025,
                'month' => 10,
                'total_transactions' => 15,
                'total_income' => 5000000
            ],
            [
                'year' => 2025,
                'month' => 11,
                'total_transactions' => 20,
                'total_income' => 7500000
            ],
            [
                'year' => 2026,
                'month' => 1,
                'total_transactions' => 10,
                'total_income' => 3000000
            ]
        ];

        foreach ($reports as $report) {

            if (
                $report['year'] == $year &&
                $report['month'] == $month
            ) {

                return response()->json($report);

            }

        }

        return response()->json([
            'message' => 'Report tidak ditemukan'
        ], 404);
    }
}