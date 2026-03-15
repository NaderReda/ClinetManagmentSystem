<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;
use Spatie\Permission\Models\Permission;

class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // remove the cache
        app()[PermissionRegistrar::class]->forgetCachedPermissions();
        //create permissions
        $permissions = [
            //patients
            'view patients','create patients',
            'edit patients','delete patients',

            //Appointments
            'view appointments','create appointments',
            'edit appointments','delete appointments',

            // invoices
            'view invoices','create invoices',
            'edit invoices','delete invoices',

            // medical files
            'view medical_files','upload medical_files',
            'delete medical_files',
        ];

        foreach($permissions as $permission){
            Permission::create(['name' => $permission,'guard_name' => 'web']);
        }

        // Roles
        $admin = Role::create(['name' => 'admin','guard_name' => 'web']);
        $admin->givePermissionTo(Permission::all());

        $doctor= Role::create(['name'=>'doctor','guard_name'=>'web']);
        $doctor->givePermissionTo([
            'view patients','view appointments',
            'view medical_files','edit appointments',
            'upload medical_files',
        ]);

        $receptionist = Role::create(['name'=>'receptionist','guard_name'=>'web']);
        $receptionist->givePermissionTo([
            'view patients','create patients',
            'edit patients','view appointments',
            'create appointments','edit appointments',
            'view invoices','create invoices',
        ]);

        $patient =Role::create(['name'=>'patient','guard_name'=>'web']);
        $patient->givePermissionTo([
            'view appointments','view medical_files',
            'view invoices',
        ]);
    }
}
