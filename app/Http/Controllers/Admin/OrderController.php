<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use App\Models\DeliveryPartner;
use App\Models\Assignment;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class OrderController extends Controller
{
    // Show all orders
   public function index(Request $request)
{
    $search = $request->search;

    $orders = Order::when($search, function ($query) use ($search) {

        $query->where('customer_name', 'like', "%{$search}%")
              ->orWhere('customer_phone', 'like', "%{$search}%");

    })
    ->latest()
    ->paginate(10);

    return view(
        'admin.orders.index',
        compact('orders', 'search')
    );
}

    // Show create order form
    public function create()
    {
        return view('admin.orders.create');
    }

    // Store new order
    public function store(Request $request)
    {
        $request->validate([
            'customer_name' => 'required',
            'customer_phone' => 'required',
            'delivery_address' => 'required',
        ]);

        Order::create([
            'customer_name' => $request->customer_name,
            'customer_phone' => $request->customer_phone,
            'delivery_address' => $request->delivery_address,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
        ]);

        return redirect()->route('orders.index')
            ->with('success', 'Order Created Successfully');
    }


    public function assignForm(Order $order)
{
    $partners = DeliveryPartner::where('status', 'available')->get();

    return view(
        'admin.orders.assign',
        compact('order', 'partners')
    );
}

public function assignOrder(Request $request, Order $order)
{
    $request->validate([
        'delivery_partner_id' => 'required',
    ]);

    Assignment::create([
        'order_id' => $order->id,
        'delivery_partner_id' => $request->delivery_partner_id,
        'assigned_at' => now(),
    ]);

    $order->update([
        'status' => 'assigned',
    ]);

    return redirect()
        ->route('orders.index')
        ->with('success', 'Order Assigned Successfully');
}

private function calculateDistance(
    $lat1,
    $lon1,
    $lat2,
    $lon2
)
{
    $earthRadius = 6371;

    $dLat = deg2rad($lat2 - $lat1);
    $dLon = deg2rad($lon2 - $lon1);

    $a =
        sin($dLat / 2) * sin($dLat / 2) +
        cos(deg2rad($lat1)) *
        cos(deg2rad($lat2)) *
        sin($dLon / 2) *
        sin($dLon / 2);

    $c = 2 * atan2(
        sqrt($a),
        sqrt(1 - $a)
    );

    return $earthRadius * $c;
}

public function autoAssign(Order $order)
{
    // Prevent duplicate assignment
    if ($order->status != 'pending') {

        return back()->with(
            'error',
            'This order is already assigned.'
        );
    }

    // Check order coordinates
    if (
        !$order->latitude ||
        !$order->longitude
    ) {
        return back()->with(
            'error',
            'Order location is missing.'
        );
    }

    // Get available partners with valid coordinates
    $partners = DeliveryPartner::where('status', 'available')
        ->whereNotNull('current_latitude')
        ->whereNotNull('current_longitude')
        ->get();

    if ($partners->isEmpty()) {

        return back()->with(
            'error',
            'No available delivery partners found.'
        );
    }

    $nearestPartner = null;
    $shortestDistance = PHP_FLOAT_MAX;

    foreach ($partners as $partner) {

        $distance = $this->calculateDistance(

            $order->latitude,
            $order->longitude,

            $partner->current_latitude,
            $partner->current_longitude

        );

        if ($distance < $shortestDistance) {

            $shortestDistance = $distance;

            $nearestPartner = $partner;
        }
    }

    Assignment::create([

        'order_id' => $order->id,
        'delivery_partner_id' => $nearestPartner->id,
        'assigned_at' => now(),

    ]);

    $order->update([

        'status' => 'assigned',

    ]);

    // Partner becomes busy
    $nearestPartner->update([

        'status' => 'busy',

    ]);

    return back()->with(

        'success',
        'Order assigned to nearest partner (' .
        round($shortestDistance, 2) .
        ' km away).'

    );
}
public function invoice(Order $order)
{
    $pdf = Pdf::loadView(
        'admin.orders.invoice',
        compact('order')
    );

    return $pdf->download(
        'invoice-'.$order->id.'.pdf'
    );
}

}