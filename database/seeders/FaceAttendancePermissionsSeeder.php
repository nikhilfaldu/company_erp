<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class FaceAttendancePermissionsSeeder extends Seeder
{
    public function run()
    {
        $faceAttendancePermissions = [
            'create face attendance',
            'read face attendance',
            'export face attendance data',
        ];

        foreach ($faceAttendancePermissions as $permission) {
            Permission::firstOrCreate(
                ['name' => $permission, 'guard_name' => 'web']
            );
        }
    }
}
