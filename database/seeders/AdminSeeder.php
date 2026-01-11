<?php

namespace Database\Seeders;

use DB;
use Hash;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table("admins")->insert([
            'name' => 'test',
            'email'=> 'test@test.com',
            'password'=> Hash::make('password123'),
            'created_at'=> '2026/01/11 20:12:14',
        ]);
    }
}
