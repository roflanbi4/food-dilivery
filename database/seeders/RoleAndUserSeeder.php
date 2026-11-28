<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class RoleAndUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            ['code' => 'client',  'name' => 'Клиент'],
            ['code' => 'manager', 'name' => 'Менеджер'],
            ['code' => 'courier', 'name' => 'Курьер'],
            ['code' => 'admin',   'name' => 'Администратор'],
        ];

        foreach ($roles as $role) {
            Role::firstOrCreate(['code' => $role['code']], $role);
        }

        $users = [
            [
                'full_name' => 'Администратор Системы',
                'email'     => 'admin@delivery.local',
                'phone'     => '+79000000001',
                'role_code' => 'admin',
            ],
            [
                'full_name' => 'Менеджер Смены',
                'email'     => 'manager@delivery.local',
                'phone'     => '+79000000002',
                'role_code' => 'manager',
            ],
            [
                'full_name' => 'Курьер Иван',
                'email'     => 'courier@delivery.local',
                'phone'     => '+79000000003',
                'role_code' => 'courier',
            ],
            [
                'full_name' => 'Тестовый Клиент',
                'email'     => 'client@delivery.local',
                'phone'     => '+79000000004',
                'role_code' => 'client',
            ],
        ];

        foreach ($users as $data) {
            $role = Role::where('code', $data['role_code'])->first();
            User::firstOrCreate(
                ['email' => $data['email']],
                [
                    'role_id'   => $role->role_id,
                    'full_name' => $data['full_name'],
                    'phone'     => $data['phone'],
                    'password'  => Hash::make('password123'),
                    'is_active' => true,
                ]
            );
        }
    }
}
