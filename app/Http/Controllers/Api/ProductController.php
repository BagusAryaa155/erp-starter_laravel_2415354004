<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // BAGIAN A
    // Search Product By ID
    public function show(string $id)
    {
        $products = [
            [
                'id' => 1,
                'name' => 'Laptop',
                'stock' => 10,
                'price' => 12000000
            ],
            [
                'id' => 2,
                'name' => 'Mouse',
                'stock' => 40,
                'price' => 150000
            ],
            [
                'id' => 3,
                'name' => 'Keyboard',
                'stock' => 15,
                'price' => 350000
            ]
        ];

        foreach ($products as $product) {

            if ($product['id'] == $id) {

                return response()->json($product);

            }

        }

        return response()->json([
            'message' => 'Product tidak ditemukan'
        ], 404);
    }

    // BAGIAN B
    // Search Product By Name
    public function search(Request $request)
    {
        $products = [
            [
                'id' => 1,
                'name' => 'Laptop',
                'stock' => 10,
                'price' => 12000000
            ],
            [
                'id' => 2,
                'name' => 'Mouse',
                'stock' => 40,
                'price' => 150000
            ],
            [
                'id' => 3,
                'name' => 'Keyboard',
                'stock' => 15,
                'price' => 350000
            ]
        ];

        $name = strtolower($request->name);

        $result = [];

        foreach ($products as $product) {

            if (
                strtolower($product['name']) == $name
            ) {

                $result[] = $product;

            }

        }

        return response()->json($result);
    }

       // BAGIAN C - STUDI KASUS 1
    // Filter Product By Stock
    public function filterStock(Request $request)
    {
        $products = [
            [
                'id' => 1,
                'name' => 'Laptop',
                'stock' => 10,
                'price' => 12000000
            ],
            [
                'id' => 2,
                'name' => 'Mouse',
                'stock' => 40,
                'price' => 150000
            ],
            [
                'id' => 3,
                'name' => 'Keyboard',
                'stock' => 15,
                'price' => 350000
            ]
        ];

        $stock = $request->stock;

        $result = [];

        foreach ($products as $product) {

            if ($product['stock'] > $stock) {

                $result[] = $product;

            }

        }

        return response()->json($result);
    }

        // BAGIAN C - STUDI KASUS 5
    // Filter Product By Category dan Min Price
    public function category($category, Request $request)
    {
        $products = [
            [
                'id' => 1,
                'name' => 'Laptop',
                'category' => 'electronic',
                'stock' => 10,
                'price' => 12000000
            ],
            [
                'id' => 2,
                'name' => 'Mouse',
                'category' => 'electronic',
                'stock' => 40,
                'price' => 150000
            ],
            [
                'id' => 3,
                'name' => 'Keyboard',
                'category' => 'electronic',
                'stock' => 15,
                'price' => 350000
            ],
            [
                'id' => 4,
                'name' => 'Book',
                'category' => 'education',
                'stock' => 20,
                'price' => 100000
            ]
        ];

        $minPrice = $request->min_price;

        $result = [];

        foreach ($products as $product) {

            if (
                strtolower($product['category']) == strtolower($category)
                &&
                $product['price'] >= $minPrice
            ) {

                $result[] = $product;

            }

        }

        return response()->json($result);
    }

    // TUGAS 1
    // Product Harga Paling Mahal
    public function maxPrice()
    {
        $products = [
            [
                'id' => 1,
                'name' => 'Laptop',
                'price' => 12000000
            ],
            [
                'id' => 2,
                'name' => 'Mouse',
                'price' => 150000
            ],
            [
                'id' => 3,
                'name' => 'Keyboard',
                'price' => 350000
            ]
        ];

        $max = $products[0];

        foreach ($products as $product) {

            if ($product['price'] > $max['price']) {

                $max = $product;

            }

        }

        return response()->json($max);
    }

    // TUGAS 2
    // Product Stock Paling Sedikit
    public function minStock()
    {
        $products = [
            [
                'id' => 1,
                'name' => 'Laptop',
                'stock' => 10
            ],
            [
                'id' => 2,
                'name' => 'Mouse',
                'stock' => 40
            ],
            [
                'id' => 3,
                'name' => 'Keyboard',
                'stock' => 15
            ]
        ];

        $min = $products[0];

        foreach ($products as $product) {

            if ($product['stock'] < $min['stock']) {

                $min = $product;

            }

        }

        return response()->json($min);
    }
}