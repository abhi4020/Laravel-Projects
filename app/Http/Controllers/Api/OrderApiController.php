<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;

class OrderApiController extends Controller
{
    public function index()
    {
        return response()->json(
            Order::latest()->get()
        );
    }

    public function show($id)
    {
        return response()->json(
            Order::findOrFail($id)
        );
    }
}