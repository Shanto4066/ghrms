<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EmploymentTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('employment_types')->insert([
            'name' => 'Probationary',
            'created_at'=>'2023-06-12 19:00:48'
        ]);
        DB::table('employment_types')->insert([
            'name' => 'Contractual',
            'created_at'=>'2023-06-12 19:00:48'

        ]);
        DB::table('employment_types')->insert([
            'name' => 'Temporary',
            'created_at'=>'2023-06-12 19:00:48'

        ]);
        DB::table('employment_types')->insert([
            'name' => 'Trainee',
            'created_at'=>'2023-06-12 19:00:48'

        ]);
        DB::table('employment_types')->insert([
            'name' => 'Part-Time',
            'created_at'=>'2023-06-12 19:00:48'

        ]);

        DB::table('employment_types')->insert([
            'name' => 'Freelancer',
            'created_at'=>'2023-06-12 19:00:48'

        ]);
        DB::table('employment_types')->insert([
            'name' => 'Seasonal',
            'created_at'=>'2023-06-12 19:00:48'

        ]);

        DB::table('employment_types')->insert([
            'name' => 'Permanent',
            'created_at'=>'2023-06-12 19:00:48'

        ]);
        DB::table('employment_types')->insert([
            'name' => 'Suspended',
            'created_at'=>'2023-06-12 19:00:48'

        ]);

        DB::table('employment_types')->insert([
            'name' => 'Terminated',
            'created_at'=>'2023-06-12 19:00:48'
        ]);


    }
}
