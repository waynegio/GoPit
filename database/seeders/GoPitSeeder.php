<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\BookingSparepart;
use App\Models\Motorcycle;
use App\Models\Sparepart;
use App\Models\User;
use Illuminate\Database\Seeder;

class GoPitSeeder extends Seeder
{
    /**
     * Seed dummy users, spareparts, motorcycles, and service bookings.
     */
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@gopit.com'],
            [
                'name' => 'GoPit Admin',
                'phone' => '081200001111',
                'password' => 'password',
                'role' => 'admin',
            ]
        );

        $mechanic = User::firstOrCreate(
            ['email' => 'mechanic@gopit.com'],
            [
                'name' => 'Rizky Pratama',
                'phone' => '081211112222',
                'password' => 'password',
                'role' => 'mechanic',
            ]
        );

        $mechanic2 = User::firstOrCreate(
            ['email' => 'mechanic2@gopit.com'],
            [
                'name' => 'Dimas Saputra',
                'phone' => '081211113333',
                'password' => 'password',
                'role' => 'mechanic',
            ]
        );

        $engineOil = Sparepart::firstOrCreate(
            ['name' => 'MPX2 Engine Oil 0.8L'],
            ['description' => 'Synthetic oil for automatic motorcycles', 'price' => 55000]
        );
        $gearOil = Sparepart::firstOrCreate(
            ['name' => 'Gear Oil 120ml'],
            ['description' => 'Transmission gear lubricant', 'price' => 18000]
        );
        $brakePad = Sparepart::firstOrCreate(
            ['name' => 'Front Brake Pad Set'],
            ['description' => 'Original front disc brake pad', 'price' => 65000]
        );
        $sparkPlug = Sparepart::firstOrCreate(
            ['name' => 'NGK Spark Plug'],
            ['description' => 'Standard replacement spark plug', 'price' => 28000]
        );
        $coolant = Sparepart::firstOrCreate(
            ['name' => 'Radiator Coolant 500ml'],
            ['description' => 'Ready-to-use engine coolant', 'price' => 25000]
        );

        $customer = User::firstOrCreate(
            ['email' => 'customer@gopit.com'],
            [
                'name' => 'Budi Santoso',
                'phone' => '081234567890',
                'password' => 'password',
                'role' => 'customer',
            ]
        );

        $customer2 = User::firstOrCreate(
            ['email' => 'customer2@gopit.com'],
            [
                'name' => 'Andi Wijaya',
                'phone' => '081298765432',
                'password' => 'password',
                'role' => 'customer',
            ]
        );

        $customerBike = Motorcycle::updateOrCreate(
            ['plate_number' => 'B 4123 KJP'],
            [
                'user_id' => $customer->id,
                'brand' => 'Honda',
                'model' => 'Vario 160',
                'year' => 2023,
            ]
        );

        $customer2PrimaryBike = Motorcycle::updateOrCreate(
            ['plate_number' => 'B 6789 XYZ'],
            [
                'user_id' => $customer2->id,
                'brand' => 'Yamaha',
                'model' => 'NMAX 155',
                'year' => 2022,
            ]
        );

        Motorcycle::updateOrCreate(
            ['plate_number' => 'B 3310 ABC'],
            [
                'user_id' => $customer2->id,
                'brand' => 'Honda',
                'model' => 'Beat Street',
                'year' => 2024,
            ]
        );

        $bookings = [
            [
                'motorcycle' => $customerBike,
                'mechanic' => $mechanic,
                'booking_date' => '2026-12-10',
                'booking_time' => '09:00',
                'queue_number' => 1,
                'complaint' => 'Routine oil change and CVT inspection',
                'status' => 'completed',
                'mechanic_notes' => 'Replaced engine oil and gear oil, cleaned CVT housing.',
                'odometer' => 9200,
                'next_service_date' => '2027-02-10',
                'next_service_km' => 11200,
                'completed_at' => '2026-12-10 04:00:00',
                'spareparts' => [
                    ['sparepart' => $engineOil, 'quantity' => 1],
                    ['sparepart' => $gearOil, 'quantity' => 1],
                ],
            ],
            [
                'motorcycle' => $customer2PrimaryBike,
                'mechanic' => $mechanic2,
                'booking_date' => '2026-12-10',
                'booking_time' => '11:00',
                'queue_number' => 2,
                'complaint' => 'Coolant flush and ignition tune-up',
                'status' => 'completed',
                'mechanic_notes' => 'Spark plug replaced and coolant flushed.',
                'odometer' => 18400,
                'next_service_date' => '2027-02-10',
                'next_service_km' => 20500,
                'completed_at' => '2026-12-10 06:30:00',
                'spareparts' => [
                    ['sparepart' => $sparkPlug, 'quantity' => 1],
                    ['sparepart' => $coolant, 'quantity' => 1],
                ],
            ],
            [
                'motorcycle' => $customerBike,
                'mechanic' => $mechanic2,
                'booking_date' => '2026-12-28',
                'booking_time' => '10:00',
                'queue_number' => 1,
                'complaint' => 'Front brake squeaking and periodic oil check',
                'status' => 'completed',
                'mechanic_notes' => 'Replaced front brake pad set and topped up engine oil.',
                'odometer' => 10150,
                'next_service_date' => '2027-02-28',
                'next_service_km' => 12150,
                'completed_at' => '2026-12-28 05:15:00',
                'spareparts' => [
                    ['sparepart' => $brakePad, 'quantity' => 1],
                    ['sparepart' => $engineOil, 'quantity' => 1],
                ],
            ],
            [
                'motorcycle' => $customer2PrimaryBike,
                'mechanic' => $mechanic,
                'booking_date' => '2026-12-31',
                'booking_time' => '09:00',
                'queue_number' => 1,
                'complaint' => 'Year-end oil change and general check',
                'status' => 'completed',
                'mechanic_notes' => 'Engine oil replaced, tire pressure and battery checked.',
                'odometer' => 19100,
                'next_service_date' => '2027-03-01',
                'next_service_km' => 21100,
                'completed_at' => '2026-12-31 04:30:00',
                'spareparts' => [
                    ['sparepart' => $engineOil, 'quantity' => 1],
                ],
            ],
            [
                'motorcycle' => $customerBike,
                'mechanic' => $mechanic,
                'booking_date' => '2027-01-03',
                'booking_time' => '09:00',
                'queue_number' => 1,
                'complaint' => 'Transmission noise at low speed',
                'status' => 'in_progress',
                'mechanic_notes' => 'Checking final gear bearing and replacing gear oil.',
                'odometer' => 10400,
                'next_service_date' => null,
                'next_service_km' => null,
                'completed_at' => null,
                'spareparts' => [
                    ['sparepart' => $gearOil, 'quantity' => 1],
                ],
            ],
            [
                'motorcycle' => $customer2PrimaryBike,
                'mechanic' => $mechanic2,
                'booking_date' => '2027-01-03',
                'booking_time' => '13:00',
                'queue_number' => 2,
                'complaint' => 'Throttle response check',
                'status' => 'confirmed',
                'mechanic_notes' => null,
                'odometer' => null,
                'next_service_date' => null,
                'next_service_km' => null,
                'completed_at' => null,
                'spareparts' => [],
            ],
            [
                'motorcycle' => $customerBike,
                'mechanic' => $mechanic2,
                'booking_date' => '2027-01-08',
                'booking_time' => '10:00',
                'queue_number' => 1,
                'complaint' => 'Brake fluid inspection',
                'status' => 'pending',
                'mechanic_notes' => null,
                'odometer' => null,
                'next_service_date' => null,
                'next_service_km' => null,
                'completed_at' => null,
                'spareparts' => [],
            ],
            [
                'motorcycle' => $customer2PrimaryBike,
                'mechanic' => $mechanic,
                'booking_date' => '2027-01-12',
                'booking_time' => '14:00',
                'queue_number' => 1,
                'complaint' => 'Radiator coolant level check',
                'status' => 'pending',
                'mechanic_notes' => null,
                'odometer' => null,
                'next_service_date' => null,
                'next_service_km' => null,
                'completed_at' => null,
                'spareparts' => [],
            ],
        ];

        foreach ($bookings as $bookingData) {
            $booking = Booking::updateOrCreate(
                [
                    'motorcycle_id' => $bookingData['motorcycle']->id,
                    'booking_date' => $bookingData['booking_date'],
                    'booking_time' => $bookingData['booking_time'],
                    'queue_number' => $bookingData['queue_number'],
                ],
                [
                    'mechanic_id' => $bookingData['mechanic']->id,
                    'complaint' => $bookingData['complaint'],
                    'status' => $bookingData['status'],
                    'mechanic_notes' => $bookingData['mechanic_notes'],
                    'odometer' => $bookingData['odometer'],
                    'next_service_date' => $bookingData['next_service_date'],
                    'next_service_km' => $bookingData['next_service_km'],
                    'completed_at' => $bookingData['completed_at'],
                ]
            );

            foreach ($bookingData['spareparts'] as $partItem) {
                BookingSparepart::updateOrCreate(
                    [
                        'booking_id' => $booking->id,
                        'sparepart_id' => $partItem['sparepart']->id,
                    ],
                    [
                        'quantity' => $partItem['quantity'],
                        'price' => $partItem['sparepart']->price,
                    ]
                );
            }
        }
    }
}
