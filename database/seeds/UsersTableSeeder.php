<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;

class UsersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $user = User::create([
            'first_name' => 'Jorge Paúl',
            'last_name' => 'Maldonado Nuñez',
            'email' => 'paul.maldonado@laundry-brokers.com',
            'password' => bcrypt('paul*2025'),
            'isActive' => true,
        ]);
        $user->assignRole('administrador');

        $user = User::create([
            'first_name' => 'Angel',
            'last_name' => 'Rivera',
            'email' => 'angel.rivera@laundry-brokers.com',
            'password' => bcrypt('angel*2025'),
            'isActive' => true,
        ]);
        $user->assignRole('cliente');
    }
}
