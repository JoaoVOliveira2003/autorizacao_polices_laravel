<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = ['admin','user','visitor'];
        $user = [];

        foreach($roles as $role){
            $user[] = [
                'name'=>$role,
                'email'=>$role."gmail.com",
                'password'=>bcrypt($role),
                'role'=>$role,
                'created_at'=>now(),
                'updated_at'=>now(),
            ];
        }
        DB::table('users')->insert($user);
    }
}
