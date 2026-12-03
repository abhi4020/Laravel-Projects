<?php

namespace App\Http\Controllers\Partner;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\DeliveryPartner;
use App\Models\Assignment;
use App\Models\Order;
use App\Models\Earnings;


class PartnerController extends Controller
{
public function dashboard()
{
    $partner = auth()->user()->deliveryPartner;

    $assignedOrders = Assignment::where(
        'delivery_partner_id',
        $partner->id
    )->count();

    $pickedOrders = Assignment::where(
        'delivery_partner_id',
        $partner->id
    )
    ->whereHas('order', function ($query) {
        $query->where('status', 'picked');
    })
    ->count();

    $deliveredOrders = Assignment::where(
        'delivery_partner_id',
        $partner->id
    )
    ->whereHas('order', function ($query) {
        $query->where('status', 'delivered');
    })
    ->count();

    $totalEarnings = Earnings::where(
        'delivery_partner_id',
        $partner->id
    )->sum('amount');

    return view(
        'partner.dashboard',
        compact(
            'assignedOrders',
            'pickedOrders',
            'deliveredOrders',
            'totalEarnings'
        )
    );
}

    public function profile()
    {
        return view('partner.profile');
    }

    public function storeProfile(Request $request)
    {
        $request->validate([
            'phone' => 'required',
            'vehicle_type' => 'required',
        ]);

        DeliveryPartner::updateOrCreate(

            [
                'user_id' => auth()->id(),
            ],

            [
                'phone' => $request->phone,
                'vehicle_type' => $request->vehicle_type,

                'status' => 'available',

                'current_latitude' => 19.2183,
                'current_longitude' => 72.9781,
            ]
        );

        return redirect()->route('partner.dashboard')
            ->with('success', 'Profile Saved Successfully');
    }

    public function orders()
{
    $partner = auth()->user()->deliveryPartner;

    $assignments = Assignment::with('order')
        ->where(
            'delivery_partner_id',
            $partner->id
        )
        ->latest()
        ->get();

    return view(
        'partner.orders',
        compact('assignments')
    );
}

public function markPicked(Order $order)
{
    $order->update([
        'status' => 'picked',
    ]);

    return back()->with(
        'success',
        'Order marked as picked'
    );
}

public function markDelivered(Order $order)
{
    $order->update([
        'status' => 'delivered',
    ]);

    $assignment = Assignment::where(
        'order_id',
        $order->id
    )->first();

    if ($assignment) {

        Earnings::create([
            'delivery_partner_id' => $assignment->delivery_partner_id,
            'order_id' => $order->id,
            'amount' => 50,
        ]);
    }

    $partner = DeliveryPartner::find(
    $assignment->delivery_partner_id
);

if ($partner) {

    $partner->update([
        'status' => 'available',
    ]);

}

    return back()->with(
        'success',
        'Order delivered successfully'
    );
}

public function earnings()
{
    $partner = auth()->user()->deliveryPartner;

    $earnings = Earnings::where(
        'delivery_partner_id',
        $partner->id
    )->latest()->get();

    $total = $earnings->sum('amount');

    return view(
        'partner.earnings',
        compact('earnings', 'total')
    );
}

public function updateLocation(Request $request)
{
    $request->validate([
        'latitude' => 'required|numeric',
        'longitude' => 'required|numeric',
    ]);

    $partner = auth()->user()->deliveryPartner;

    if (!$partner) {

        return response()->json([
            'success' => false,
            'message' => 'Partner profile not found'
        ], 404);

    }

    $partner->update([
        'current_latitude' => $request->latitude,
        'current_longitude' => $request->longitude,
    ]);

    return response()->json([
        'success' => true,
        'message' => 'Location Updated Successfully'
    ]);
}


}   