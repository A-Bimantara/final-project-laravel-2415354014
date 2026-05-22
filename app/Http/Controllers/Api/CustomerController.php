<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Customer;
use Illuminate\Http\JsonResponse;

class CustomerController extends Controller
{
    public function index(): JsonResponse
    {
        $customers = Customer::query()->latest()->get();

        return response()->json([
            "success" => true,
            "message" => "Customers retrieved successfully",
            "data" => $customers,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            "name" => ["required", "string"],
            "email" => ["required", "email", "unique:customers,email"],
            "phone" => ["required", "string"],
            "address" => ["nullable", "string"],
        ]);

        $customer = Customer::query()->create($data);

        return response()->json([
            "success" => true,
            "message" => "Customer created successfully",
            "data" => $customer,
        ], 201);
    }

    public function show(int $customer): JsonResponse
    {
        $customer = Customer::query()
            ->with('subscriptions.service')
            ->find($customer);

        if (!$customer) {
            return response()->json([
                "success" => false,
                "message" => "Customer not found",
                "errors" => [],
            ], 404);
        }

        return response()->json([
            "success" => true,
            "message" => "Customer retrieved successfully",
            "data" => $customer,
        ]);
    }

//    public function city(string $city): JsonResponse
//     {
//         $customers = Customer::query()
//             ->where('address', 'LIKE', '%' . $city . '%')
//             ->get();

//         return response()->json([
//             "success" => true,
//             "message" => "Customers retrieved successfully",
//             "data" => $customers,
//         ]);
//     }
}