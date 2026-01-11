<?php

namespace Database\Seeders;

use DB;
use Hash;
use Illuminate\Database\Seeder;

class OwnerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table("owners")->insert([
            [
                'name' => 'test',
                'email'=> 'test1@test.com',
                'password'=> Hash::make('password123'),
                'created_at'=> '2026/01/11 20:12:14',
            ],
                        [
                'name' => 'test',
                'email'=> 'test2@test.com',
                'password'=> Hash::make('password123'),
                'created_at'=> '2026/01/11 20:12:14',
            ],
                        [
                'name' => 'test',
                'email'=> 'test3@test.com',
                'password'=> Hash::make('password123'),
                'created_at'=> '2026/01/11 20:12:14',
            ],
        ]);
    }
}
