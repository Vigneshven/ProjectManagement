<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class ProjectsTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        \DB::table('projects')->delete();
        
        \DB::table('projects')->insert(array (
            0 => 
            array (
                'id' => 1,
                'name' => 'Website Building',
                'description' => 'Build creative website',
                'status' => 'completed',
                'start_date' => '2026-12-01',
                'end_date' => '2026-12-05',
                'created_at' => '2026-12-10 05:53:02',
                'updated_at' => '2026-12-11 10:25:03',
            ),
            1 => 
            array (
                'id' => 7,
                'name' => 'Laravel API Project',
                'description' => 'Learning Laravel REST APIs',
                'status' => 'in_progress',
                'start_date' => '2026-12-10',
                'end_date' => '2026-12-20',
                'created_at' => '2026-12-10 11:45:10',
                'updated_at' => '2026-12-10 11:45:10',
            ),
            2 => 
            array (
                'id' => 8,
                'name' => 'Laravel API Project',
                'description' => 'Learning Laravel REST APIs',
                'status' => 'in_progress',
                'start_date' => '2026-12-10',
                'end_date' => '2026-12-20',
                'created_at' => '2026-12-10 11:46:13',
                'updated_at' => '2026-12-10 11:46:13',
            ),
            3 => 
            array (
                'id' => 9,
                'name' => 'Laravel API Project',
                'description' => 'Learning Laravel REST APIs',
                'status' => 'in_progress',
                'start_date' => '2026-12-10',
                'end_date' => '2026-12-20',
                'created_at' => '2026-12-10 11:46:17',
                'updated_at' => '2026-12-10 11:46:17',
            ),
            4 => 
            array (
                'id' => 13,
                'name' => 'Laravel API Project',
                'description' => 'Learning Laravel REST APIs',
                'status' => 'in_progress',
                'start_date' => '2026-12-10',
                'end_date' => '2026-12-20',
                'created_at' => '2026-12-10 11:56:39',
                'updated_at' => '2026-12-10 11:56:39',
            ),
            5 => 
            array (
                'id' => 16,
                'name' => 'Updated Laravel Project',
                'description' => 'Updated using Laravel REST API',
                'status' => 'completed',
                'start_date' => '2026-11-03',
                'end_date' => '2026-12-25',
                'created_at' => '2026-12-10 12:39:30',
                'updated_at' => '2026-12-11 05:26:29',
            ),
            6 => 
            array (
                'id' => 17,
                'name' => 'Mobile app',
                'description' => 'mobile app with react native',
                'status' => 'in_progress',
                'start_date' => '2026-12-09',
                'end_date' => '2026-12-25',
                'created_at' => '2026-12-11 10:13:44',
                'updated_at' => '2026-12-11 10:13:44',
            ),
            7 => 
            array (
                'id' => 18,
                'name' => 'Shopping website',
                'description' => 'shopping website with mern',
                'status' => 'pending',
                'start_date' => '2026-12-17',
                'end_date' => '2027-01-04',
                'created_at' => '2026-12-11 10:14:28',
                'updated_at' => '2026-12-11 10:14:28',
            ),
            8 => 
            array (
                'id' => 19,
                'name' => 'Mobile application',
                'description' => 'mobile application for project management',
                'status' => 'pending',
                'start_date' => '2026-12-11',
                'end_date' => '2026-12-16',
                'created_at' => '2026-12-11 10:15:07',
                'updated_at' => '2026-12-11 10:15:07',
            ),
            9 => 
            array (
                'id' => 20,
                'name' => 'Desktop application',
                'description' => 'For managing payment gateway',
                'status' => 'pending',
                'start_date' => '2026-12-17',
                'end_date' => '2026-12-25',
                'created_at' => '2026-12-11 10:15:44',
                'updated_at' => '2026-12-11 10:15:44',
            ),
        ));

        \DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        
        
    }
}