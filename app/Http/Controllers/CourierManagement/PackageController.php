<?php

namespace App\Http\Controllers\CourierManagement;

use App\Http\Controllers\Controller;
use App\Models\Package;
use App\Models\User;
use Illuminate\Http\Request;

class PackageController extends Controller
{
    // ==========================
    // ADMIN ONLY — CRUD
    // ==========================

    // All packages
    public function index(Request $request)
    {

        $query = $request->query('q');

        $packages = Package::with('courier')
            ->when($query, fn ($q) => $q->where('tracking_number', 'like', "%$query%")
                ->orWhere('sender_name', 'like', "%$query%")
                ->orWhere('receiver_name', 'like', "%$query%"))
            ->latest()
            ->get();

        return response()->json($packages);
    }

    // Create package
    public function store(Request $request)
    {
        $request->validate([
            'tracking_number' => 'required|unique:packages',
            'sender_name' => 'required|string',
            'receiver_name' => 'required|string',
            'pickup_address' => 'required|string',
            'delivery_address' => 'required|string',
            'courier_id' => 'required|exists:users,id',
        ]);

        $package = Package::create($request->all());

        return response()->json([
            'message' => 'Package created successfully',
            'data' => $package,
        ], 201);
    }

    // Show single package
    public function show($id)
    {
        return Package::with('courier')->findOrFail($id);
    }

    // Update package
    public function update(Request $request, $id)
    {
        $package = Package::findOrFail($id);

        $request->validate([
            'sender_name' => 'string',
            'receiver_name' => 'string',
            'pickup_address' => 'string',
            'delivery_address' => 'string',
            'status' => 'in:Pending,In Transit,Delivered,Cancelled',
        ]);

        $package->update($request->all());

        return response()->json([
            'message' => 'Package updated successfully',
            'data' => $package,
        ]);
    }

    // Delete package
    public function destroy($id)
    {
        Package::findOrFail($id)->delete();

        return response()->json([
            'message' => 'Package deleted successfully',
        ]);
    }

    // Return list of couriers for admin dropdown
    public function listCouriers(Request $request)
    {
        // optional: you can paginate or add search
        $couriers = User::where('role', 'courier')
            ->select('id', 'name', 'email')
            ->orderBy('name')
            ->get();

        return response()->json($couriers);
    }

    // ==========================
    // ADMIN — Assign Courier
    // ==========================

    public function assignCourier(Request $request, $id)
    {
        $request->validate([
            'courier_id' => 'required|exists:users,id',
        ]);

        $package = Package::findOrFail($id);
        $courier = User::find($request->courier_id);

        if ($courier->role !== 'courier') {
            return response()->json(['message' => 'Selected user is not a courier'], 422);
        }

        $package->courier_id = $courier->id;
        $package->save();

        return response()->json([
            'message' => 'Courier assigned successfully',
            'data' => $package,
        ]);
    }

    // ================================
    // COURIER — View My Packages
    // ================================

    public function courierPackages(Request $request)
    {
        $courierId = $request->user()->id;

        return Package::where('courier_id', $courierId)
            ->orderBy('id', 'DESC')
            ->get();
    }

    // ================================
    // COURIER — Update Delivery Status
    // ================================

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:Pending,In Transit,Delivered,Cancelled',
        ]);

        $package = Package::findOrFail($id);
        $user = $request->user();

        // Courier restriction
        if ($user->role === 'courier') {
            if ($package->courier_id !== $user->id) {
                return response()->json(['message' => 'Unauthorized'], 403);
            }
            // Optional: restrict status options for courier
            if (! in_array($request->status, ['In Transit', 'Delivered'])) {
                return response()->json(['message' => 'Invalid status for courier'], 422);
            }
        }

        // Admin can do any valid status
        // No restriction for admin

        $package->status = $request->status;
        $package->save();

        return response()->json([
            'message' => 'Status updated successfully',
            'data' => $package,
        ]);
    }

    public function updateStatusAdmin(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:Pending,In Transit,Delivered,Cancelled',
        ]);

        $package = Package::findOrFail($id);
        if ($request->user()->role === 'courier' && $package->courier_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $package->status = $request->status;
        $package->save();

        return response()->json([
            'message' => 'Status updated successfully',
            'data' => $package,
        ]);
    }

    // ================================
    // ADMIN — REPORTS
    // ================================

    // Total packages by status
    public function reportByStatus()
    {
        $results = Package::selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->get();

        return response()->json($results);
    }

    // Packages delivered by a specific courier
    public function reportByCourier($id)
    {
        $results = Package::where('courier_id', $id)
            ->where('status', 'Delivered')
            ->get();

        return response()->json($results);
    }
}
