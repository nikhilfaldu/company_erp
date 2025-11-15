<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class DocumentPermissionSeeder extends Seeder
{
    public function run()
    {
        $permissions = [
            'create document' => 'Create Document',
            'read document' => 'View Document',
            'delete document' => 'delete Document',
        ];

        foreach ($permissions as $key => $label) {
            Permission::firstOrCreate(
                ['name' => $key],
                ['guard_name' => 'web']
            );
        }
    }
}
