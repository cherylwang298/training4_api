<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //

    //     protected $fillable = [
    //     'name',
    //     'email',
    //     'password',
    //     'role',
    // ];

    // protected $hidden = [
    //     'password',
    //     'remember_token',
    // ];


    $users = [
        ['name' => 'admin 1', 'email' => 'admin@1.com', 'password' => 'passwordadmin', 'role' => 'admin'],
        ['name' => 'user 1', 'email' => 'user@1.com', 'password' => 'passworduser', 'role' => 'user']
    ];

    foreach($users as $user){
        User::create($user);
    };

    }
}
