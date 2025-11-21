<?php

namespace App\Http\Controllers\CourierManagement;

use App\Models\Package;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class TrackingController extends Controller
{

    public function track($tracking_number)
    {
        $package = Package::where('tracking_number', $tracking_number)->first();

        if (!$package) {
            return response()->json(['message' => 'Package not found'], 404);
        }

        return response()->json([
            'tracking_number' => $package->tracking_number,
            'status' => $package->status,
            'sender_name' => $package->sender_name,
            'receiver_name' => $package->receiver_name,
            'pickup_address' => $package->pickup_address,
            'delivery_address' => $package->delivery_address,
        ]);
    }
}
