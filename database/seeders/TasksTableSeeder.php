<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class TasksTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        \DB::table('tasks')->delete();
        
        \DB::table('tasks')->insert(array (
            0 => 
            array (
                'id' => 1,
                'project_id' => 1,
                'title' => 'Create API',
                'description' => 'Develop project API endpoints',
                'status' => 'pending',
                'created_at' => '2026-12-11 12:43:58',
                'updated_at' => '2026-12-11 12:43:58',
            ),
            1 => 
            array (
                'id' => 2,
                'project_id' => 1,
                'title' => 'Build UI',
                'description' => 'Develop frontend interface',
                'status' => 'in_progress',
                'created_at' => '2026-12-11 12:44:50',
                'updated_at' => '2026-12-11 12:44:50',
            ),
        ));

        \DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        
        
    }
}