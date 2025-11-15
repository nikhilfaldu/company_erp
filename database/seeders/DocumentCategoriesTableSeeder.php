<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DocumentCategoriesTableSeeder extends Seeder
{
    /**
     * Run the seeder.
     *
     * @return void
     */
    public function run()
    {
        $categories = [
            ['category_name' => 'Adhaar Card'],
            ['category_name' => 'Pan Card'],
            ['category_name' => 'Offer Letter'],
            ['category_name' => 'Appointment Letter'],
            ['category_name' => 'Resignation Letter'],
            ['category_name' => 'Bank Documents'],
            ['category_name' => 'Experience Letter'],
            ['category_name' => 'Others'],
        ];

        // Insert data into the document_categories table
        DB::table('document_categories')->insert($categories);
    }
}
