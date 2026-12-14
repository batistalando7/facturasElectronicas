<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Testing\Fluent\Concerns\Has;

class UsersTableSeeder extends Seeder
{

    public function run()
    {


        DB::table('users')->delete();

        DB::table('users')->insert(array(
            0 =>
            array(
                'id' => 1,
                'name' => 'Admin',
                'email' => 'admin@admin.com',
                'role' => 'admin',
                'signature' => NULL,
                'slug' => 'admin',
                'email_verified_at' => NULL,
                'password' => '$2y$10$a1kS7qynz/p1RLOl2XMNbeuUm.efCSaAu3xvUO0AErTqRqK1/pVm6',
                'remember_token' => NULL,
                'deleted_at' => NULL,
                'created_at' => NULL,
                'updated_at' => NULL,
            )
        ));
    }
}
