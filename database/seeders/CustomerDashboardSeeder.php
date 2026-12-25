<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\BookingSparepart;
use App\Models\Motorcycle;
use App\Models\Sparepart;
use App\Models\User;
use Illuminate\Database\Seeder;

class CustomerDashboardSeeder extends Seeder
{
    /**
     * Seed dummy users, motorcycles, and service bookings for the customer dashboard.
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

        $primaryCustomer = User::firstOrCreate(
            ['email' => 'cust@tes.com'],
            [
                'name' => 'Budi Santoso',
                'phone' => '081234567890',
                'password' => 'password',
                'role' => 'customer',
            ]
        );

        $secondaryCustomer = User::firstOrCreate(
            ['email' => 'customer@gopit.com'],
            [
                'name' => 'Andi Wijaya',
                'phone' => '081298765432',
                'password' => 'password',
                'role' => 'customer',
            ]
        );

        $this->seedCustomerVehicles($primaryCustomer, $mechanic, [
            [
                'plate_number' => 'B 4123 KJP',
                'brand' => 'Honda',
                'model' => 'Vario 160',
                'year' => 2023,
                'bookings' => [
                    [
                        'booking_date' => '2026-08-15',
                        'booking_time' => '09:00',
                        'queue_number' => 1,
                        'complaint' => 'Routine oil change and CVT check',
                        'status' => 'completed',
                        'mechanic_notes' => 'Engine oil replaced and CVT cleaned.',
                        'odometer' => 8500,
                        'next_service_date' => '2026-10-15',
                        'next_service_km' => 10500,
                        'completed_at' => '2026-08-15 11:00:00',
                        'spareparts' => [
                            ['sparepart' => $engineOil, 'quantity' => 1],
                        ],
                    ],
                    [
                        'booking_date' => '2026-11-10',
                        'booking_time' => '10:00',
                        'queue_number' => 2,
                        'complaint' => 'Periodic service and brake pad inspection',
                        'status' => 'completed',
                        'mechanic_notes' => 'Replaced engine oil, gear oil, and front brake pads.',
                        'odometer' => 12450,
                        'next_service_date' => '2027-02-10',
                        'next_service_km' => 14500,
                        'completed_at' => '2026-11-10 14:30:00',
                        'spareparts' => [
                            ['sparepart' => $engineOil, 'quantity' => 1],
                            ['sparepart' => $gearOil, 'quantity' => 1],
                            ['sparepart' => $brakePad, 'quantity' => 1],
                        ],
                    ],
                    [
                        'booking_date' => '2026-12-20',
                        'booking_time' => '14:00',
                        'queue_number' => 3,
                        'complaint' => 'Throttle body check',
                        'status' => 'confirmed',
                        'mechanic_notes' => null,
                        'odometer' => null,
                        'next_service_date' => null,
                        'next_service_km' => null,
                        'completed_at' => null,
                    ],
                ],
            ],
            [
                'plate_number' => 'B 6789 XYZ',
                'brand' => 'Yamaha',
                'model' => 'NMAX 155',
                'year' => 2022,
                'bookings' => [
                    [
                        'booking_date' => '2026-10-05',
                        'booking_time' => '08:00',
                        'queue_number' => 1,
                        'complaint' => 'Full tune-up and coolant flush',
                        'status' => 'completed',
                        'mechanic_notes' => 'Spark plug replaced, coolant topped up.',
                        'odometer' => 21300,
                        'next_service_date' => '2027-01-05',
                        'next_service_km' => 23500,
                        'completed_at' => '2026-10-05 11:15:00',
                        'spareparts' => [
                            ['sparepart' => $sparkPlug, 'quantity' => 1],
                            ['sparepart' => $coolant, 'quantity' => 1],
                        ],
                    ],
                ],
            ],
            [
                'plate_number' => 'B 3310 ABC',
                'brand' => 'Honda',
                'model' => 'CBR150R',
                'year' => 2024,
                'bookings' => [
                    [
                        'booking_date' => '2026-12-18',
                        'booking_time' => '13:00',
                        'queue_number' => 4,
                        'complaint' => 'First 1,000 km check-up',
                        'status' => 'pending',
                        'mechanic_notes' => null,
                        'odometer' => null,
                        'next_service_date' => null,
                        'next_service_km' => null,
                        'completed_at' => null,
                    ],
                ],
            ],
        ]);

        $this->seedCustomerVehicles($secondaryCustomer, $mechanic, [
            [
                'plate_number' => 'B 9012 DEF',
                'brand' => 'Honda',
                'model' => 'Beat Street',
                'year' => 2021,
                'bookings' => [
                    [
                        'booking_date' => '2026-11-22',
                        'booking_time' => '11:00',
                        'queue_number' => 1,
                        'complaint' => 'Oil change and tire pressure check',
                        'status' => 'completed',
                        'mechanic_notes' => 'Service completed cleanly.',
                        'odometer' => 15800,
                        'next_service_date' => '2027-02-22',
                        'next_service_km' => 17800,
                        'completed_at' => '2026-11-22 10:20:00',
                        'spareparts' => [
                            ['sparepart' => $engineOil, 'quantity' => 1],
                        ],
                    ],
                ],
            ],
        ]);
    }

    /**
     * @param  array<int, array<string, mixed>>  $vehicles
     */
    private function seedCustomerVehicles(User $customer, User $mechanic, array $vehicles): void
    {
        foreach ($vehicles as $vehicleData) {
            $motorcycle = Motorcycle::updateOrCreate(
                ['plate_number' => $vehicleData['plate_number']],
                [
                    'user_id' => $customer->id,
                    'brand' => $vehicleData['brand'],
                    'model' => $vehicleData['model'],
                    'year' => $vehicleData['year'],
                ]
            );

            foreach ($vehicleData['bookings'] as $bookingData) {
                $booking = Booking::updateOrCreate(
                    [
                        'motorcycle_id' => $motorcycle->id,
                        'booking_date' => $bookingData['booking_date'],
                        'booking_time' => $bookingData['booking_time'] ?? null,
                        'queue_number' => $bookingData['queue_number'],
                    ],
                    [
                        'mechanic_id' => $mechanic->id,
                        'complaint' => $bookingData['complaint'],
                        'status' => $bookingData['status'],
                        'mechanic_notes' => $bookingData['mechanic_notes'],
                        'odometer' => $bookingData['odometer'],
                        'next_service_date' => $bookingData['next_service_date'],
                        'next_service_km' => $bookingData['next_service_km'],
                        'completed_at' => $bookingData['completed_at'],
                    ]
                );

                foreach ($bookingData['spareparts'] ?? [] as $partItem) {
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
}
