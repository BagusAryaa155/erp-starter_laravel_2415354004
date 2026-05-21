<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function search(Request $request)
    {
        $customers = [
            [
                'id' => 1,
                'name' => 'Andi',
                'city' => 'Denpasar'
            ],
            [
                'id' => 2,
                'name' => 'Dono',
                'city' => 'Jakarta'
            ],
            [
                'id' => 3,
                'name' => 'Sinta',
                'city' => 'Bandung'
            ]
        ];

        $city = strtolower($request->city);

        $result = [];

        foreach ($customers as $customer) {

            if (strtolower($customer['city']) == $city) {

                $result[] = $customer;

            }

        }

        return response()->json($result);
    }
}
