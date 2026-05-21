<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;

class TransactionController extends Controller
{
    // STUDI KASUS 3
    // Transaction Summary
    public function summary()
    {
        $transactions = [
            [
                'invoice' => 'INV001',
                'customer' => 'Andi',
                'total' => 500000
            ],
            [
                'invoice' => 'INV002',
                'customer' => 'Budi',
                'total' => 750000
            ],
            [
                'invoice' => 'INV003',
                'customer' => 'Sinta',
                'total' => 250000
            ]
        ];

        $totalTransactions = count($transactions);

        $totalNominal = 0;

        foreach ($transactions as $transaction) {

            $totalNominal += $transaction['total'];

        }

        $average = $totalNominal / $totalTransactions;

        return response()->json([
            'total_transactions' => $totalTransactions,
            'total_nominal' => $totalNominal,
            'average_transaction' => $average
        ]);
    }

    // TUGAS 4
    // Transaction Berdasarkan Nama Customer
    public function customer($name)
    {
        $transactions = [
            [
                'invoice' => 'INV001',
                'customer' => 'Andi',
                'total' => 500000
            ],
            [
                'invoice' => 'INV002',
                'customer' => 'Budi',
                'total' => 750000
            ],
            [
                'invoice' => 'INV003',
                'customer' => 'Andi',
                'total' => 250000
            ]
        ];

        $result = [];

        foreach ($transactions as $transaction) {

            if (
                strtolower($transaction['customer']) == strtolower($name)
            ) {

                $result[] = $transaction;

            }

        }

        return response()->json($result);
    }
}