<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ContactsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('contacts')->insert([
            'nome' => 'João da Silva',
            'email' => 'joaodasilva@exemplo.com',
            'telefone' => '(00) 1234-5678',
            'data_nascimento' => '1990-05-20',
        ]);
        DB::table('contacts')->insert([
            'nome' => 'Pedro Carvalho',
            'email' => 'pedro@exemplo.com',
            'telefone' => '(00) 3333-3333',
            'data_nascimento' => '1995-11-20',
        ]);
    }
}
