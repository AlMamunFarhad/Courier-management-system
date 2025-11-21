<?php

namespace Database\Seeders;

use App\Models\Package;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PackageSeeder extends Seeder
{
    public function run(): void
    {
        $couriers = User::where('role', 'courier')->pluck('id')->toArray();

        for ($i = 1; $i <= 5; $i++) {
            Package::create([
                'tracking_number'  => strtoupper(Str::random(10)),
                'sender_name'      => 'Sender ' . $i,
                'receiver_name'    => 'Receiver ' . $i,
                'pickup_address'   => 'Pickup Address ' . $i,
                'delivery_address' => 'Delivery Address ' . $i,
                'status'           => 'Pending',
                'courier_id'       => $couriers[array_rand($couriers)],
            ]);
        }
    }
}
