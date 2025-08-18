<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Transaction;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {

        User::factory(10)->create();

        User::create([
            'name' => 'Gabriel Queiroga',
            'email' => 'gqueirogat@gmail.com',
            'email_verified_at' => now(),
            'password' => Hash::make('123456'),
            'remember_token' => Str::random(10),
            'cpf' => '581.612.657-14',
        ]);

        User::create([
            'name' => 'Maria Alice Albuquerque',
            'email' => 'maria@gmail.com',
            'email_verified_at' => now(),
            'password' => Hash::make('654321'),
            'remember_token' => Str::random(10),
            'cpf' => '956.324.616-82',
        ]);

        Transaction::factory(50)->create();
    }
}
