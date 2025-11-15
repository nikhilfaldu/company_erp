<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class RanndassEnquiryPermissionSeeder extends Seeder
{
    public function run()
    {
        $permissions = [
            'create ranndassEnquiry',
            'read ranndassEnquiry',
            'update ranndassEnquiry',
            'delete ranndassEnquiry',
            'export ranndassEnquiry data',
            'send ranndassEnquiry email', 
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }
    }
}
