<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create sample users if they don't exist
        $users = [
            [
                'name' => 'Ana Reyes',
                'email' => 'ana.reyes@example.com',
            ],
            [
                'name' => 'Maria Santos',
                'email' => 'maria.santos@example.com',
            ],
            [
                'name' => 'Jasmine Cruz',
                'email' => 'jasmine.cruz@example.com',
            ],
            [
                'name' => 'Lisa Tan',
                'email' => 'lisa.tan@example.com',
            ],
        ];

        foreach ($users as $userData) {
            $user = User::firstOrCreate(
                ['email' => $userData['email']],
                [
                    'name' => $userData['name'],
                    'password' => bcrypt('password'),
                ]
            );

            // Create sample orders for each user
            $orders = [
                [
                    'order_number' => '#ORD-' . str_pad($user->id * 1000 + 1, 3, '0', STR_PAD_LEFT),
                    'product_name' => 'Velvet Matte Lip',
                    'amount' => 1240.00,
                    'status' => 'completed',
                ],
                [
                    'order_number' => '#ORD-' . str_pad($user->id * 1000 + 2, 3, '0', STR_PAD_LEFT),
                    'product_name' => 'HD Foundation',
                    'amount' => 890.00,
                    'status' => 'pending',
                ],
                [
                    'order_number' => '#ORD-' . str_pad($user->id * 1000 + 3, 3, '0', STR_PAD_LEFT),
                    'product_name' => 'Mascara Volume Pro',
                    'amount' => 2150.00,
                    'status' => 'completed',
                ],
            ];

            foreach ($orders as $orderData) {
                Order::firstOrCreate(
                    [
                        'user_id' => $user->id,
                        'order_number' => $orderData['order_number'],
                    ],
                    [
                        'product_name' => $orderData['product_name'],
                        'amount' => $orderData['amount'],
                        'status' => $orderData['status'],
                        'ordered_at' => now()->subDays(rand(1, 30)),
                    ]
                );
            }
        }

        echo "Sample orders created successfully!";
    }
}
