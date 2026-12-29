<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AppUsersSeeder extends Seeder
{
    public function run(): void
    {
        // Đảm bảo bảng dbo.users, customers.user_id và orders.staff_id NULLABLE tồn tại trên SQL Server
        foreach ([
            database_path('share_migration/04__create_users_table.sql'),
            database_path('share_migration/05__allow_null_order_staff.sql'),
        ] as $sqlPath) {
            if (file_exists($sqlPath)) {
                $sql = file_get_contents($sqlPath);
                $batches = preg_split('/^\s*GO\s*$/im', $sql);
                foreach ($batches as $batch) {
                    $batch = trim($batch);
                    if ($batch !== '') {
                        DB::unprepared($batch);
                    }
                }
            }
        }

        $defaultPasswordHash = Hash::make('123456');

        $accounts = [
            [
                'user_name' => 'admin',
                'email' => 'admin@ecomm-mini.local',
                'user_role' => 'admin',
                'full_name' => 'Đặng Huy Phong (Quản trị)',
                'customer_id' => null,
            ],
            [
                'user_name' => 'sales',
                'email' => 'sales@ecomm-mini.local',
                'user_role' => 'sales',
                'full_name' => 'Nguyễn Việt Quang (Bán hàng)',
                'customer_id' => null,
            ],
            [
                'user_name' => 'warehouse',
                'email' => 'warehouse@ecomm-mini.local',
                'user_role' => 'warehouse',
                'full_name' => 'Trần Đức Phú (Kho vận)',
                'customer_id' => null,
            ],
            [
                'user_name' => 'delivery',
                'email' => 'delivery@ecomm-mini.local',
                'user_role' => 'delivery',
                'full_name' => 'Hoàng Minh Phong (Giao hàng)',
                'customer_id' => null,
            ],
            [
                'user_name' => 'khachhang1',
                'email' => 'minhanh@example.com',
                'user_role' => 'customer',
                'full_name' => 'Nguyễn Minh Anh',
                'customer_id' => 1,
            ],
            [
                'user_name' => 'khachhang2',
                'email' => 'quocbao@example.com',
                'user_role' => 'customer',
                'full_name' => 'Trần Quốc Bảo',
                'customer_id' => 2,
            ],
        ];

        foreach ($accounts as $acc) {
            $existing = DB::table('users')->where('user_name', $acc['user_name'])->first();

            if (! $existing) {
                $userId = DB::table('users')->insertGetId([
                    'user_name' => $acc['user_name'],
                    'user_password_hash' => $defaultPasswordHash,
                    'full_name' => $acc['full_name'],
                    'email' => $acc['email'],
                    'user_role' => $acc['user_role'],
                    'is_active' => 1,
                ], 'user_id');
            } else {
                $userId = $existing->user_id;
            }

            if ($acc['customer_id']) {
                DB::table('customers')
                    ->where('customer_id', $acc['customer_id'])
                    ->whereNull('user_id')
                    ->update(['user_id' => $userId]);
            }
        }
    }
}
