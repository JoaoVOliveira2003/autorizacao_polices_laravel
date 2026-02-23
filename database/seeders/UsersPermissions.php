<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use PhpParser\Node\Stmt\Foreach_;

class UsersPermissions extends Seeder
{
    public function run(): void
{
    $dados = [
        ['user_id' => 1, 'permission' => 'create_post'],
        ['user_id' => 1, 'permission' => 'update_post'],
        ['user_id' => 1, 'permission' => 'delete_post'],
        ['user_id' => 2, 'permission' => 'create_post'],
        ['user_id' => 2, 'permission' => 'update_post'],
        ['user_id' => 3, 'permission' => 'create_post'],
    ];

    DB::table('users_permissions')->insert($dados);
}
}
