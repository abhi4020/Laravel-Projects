<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DeliveryPartner;
use Illuminate\Http\Request;

class PartnerManagementController extends Controller
{
    public function index(Request $request)
    {
        $partners = DeliveryPartner::query()

            ->when($request->search, function ($query) use ($request) {

                $query->where(
                    'phone',
                    'like',
                    '%' . $request->search . '%'
                );

            })

            ->latest()
            ->paginate(10);

        return view(
            'admin.partners.index',
            compact('partners')
        );
    }
}