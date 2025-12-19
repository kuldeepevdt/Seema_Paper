<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Permission;


class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
     public function run(): void
    {
        $permissions = [
            ['module' => 'Org Tree', 'action' => 'view'],
            ['module' => 'Ang Tree', 'action' => 'create'],
            ['module' => 'Trg Tree', 'action' => 'edit'],
            ['module' => 'Prg Tree', 'action' => 'delete'],
        ];

        Permission::insert($permissions);
    }
}
