<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class CompanyInvoicePermissionsSeeder extends Seeder
{
    public function run()
    {
        $companyInvoicePermissions = [
            'create company invoice',
            'read company invoice',
            'update company invoice',
            'delete company invoice',
            'read company invoice slip',
            'export company invoice data',
        ];

        foreach ($companyInvoicePermissions as $permission) {
            Permission::firstOrCreate(
                ['name' => $permission, 'guard_name' => 'web']
            );
        }
    }
}
