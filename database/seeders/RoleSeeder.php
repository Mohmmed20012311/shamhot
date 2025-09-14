<?php

namespace Database\Seeders;

use App\enums\PermissionsEnum;
use App\enums\RolesEnum;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        $userRole = Role::create(['name'=>RolesEnum::User->value]);
        $adminRole = Role::create(['name'=>RolesEnum::Admin->value]);

        $approveVender=Permission::create(['name'=>PermissionsEnum::ApproveVender->value]);
        $sellProduct=Permission::create(['name'=>PermissionsEnum::SellProduct->value]);
        $buyProduct=Permission::create(['name'=>PermissionsEnum::BuyProduct->value]);

        $userRole->syncPermissions([
            $buyProduct
        ]);
        $adminRole->syncPermissions([
            $approveVender,
            $buyProduct,
            $sellProduct
        ]);
    }
}
