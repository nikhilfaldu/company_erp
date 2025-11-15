<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class CareerFollowupPermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $careerFollowupPermissions = [
            'CAREER_FOLLOWUP_MANAGEMENT' => [
                'update career followups' => 'Edit',
                'delete career followups' => 'Delete',
            ],
        ];

        foreach ($careerFollowupPermissions['CAREER_FOLLOWUP_MANAGEMENT'] as $description => $action) {
            Permission::firstOrCreate(
                ['name' => $description],
                ['guard_name' => 'web']
            );
        }
    }
}