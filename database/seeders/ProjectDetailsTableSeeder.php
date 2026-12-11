<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class ProjectDetailsTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        \DB::table('project_details')->delete();
        
        \DB::table('project_details')->insert(array (
            0 => 
            array (
                'id' => 1,
                'project_id' => 1,
                'budget' => '50000.00',
                'client_name' => 'Home Company',
                'technology' => 'laravel',
                'created_at' => '2026-12-11 12:26:04',
                'updated_at' => '2026-12-11 12:26:04',
            ),
        ));

        \DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        
        
    }
}