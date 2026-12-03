<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\DeliveryPartner;
use App\Models\Earnings;

class DashboardController extends Controller
{
    public function index()
    {
        $totalOrders = Order::count();

        $pendingOrders = Order::where('status', 'pending')->count();

        $assignedOrders = Order::where('status', 'assigned')->count();

        $deliveredOrders = Order::where('status', 'delivered')->count();

        $totalPartners = DeliveryPartner::count();

        $totalEarnings = Earnings::sum('amount');

        $chartData = [
            'pending' => $pendingOrders,
            'assigned' => $assignedOrders,
            'delivered' => $deliveredOrders,
        ];

        // Orders for Live Map
        $orders = Order::whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->get();

        // Partners for Live Map
        $partners = DeliveryPartner::whereNotNull('current_latitude')
            ->whereNotNull('current_longitude')
            ->get();

        return view(
            'admin.dashboard',
            compact(
                'totalOrders',
                'pendingOrders',
                'assignedOrders',
                'deliveredOrders',
                'totalPartners',
                'totalEarnings',
                'chartData',
                'orders',
                'partners'
            )
        );
    }
}