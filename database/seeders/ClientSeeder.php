<?php

namespace Database\Seeders;

use App\Models\Client;
use Illuminate\Database\Seeder;

class ClientSeeder extends Seeder
{
    public function run(): void
    {
        $clients = [
            ['name' => 'Cliente Exemplo 1', 'email' => 'cliente1@email.com', 'phone' => '(11) 99999-1111'],
            ['name' => 'Cliente Exemplo 2', 'email' => 'cliente2@email.com', 'phone' => '(11) 99999-2222'],
        ];

        foreach ($clients as $client) {
            Client::updateOrCreate(['email' => $client['email']], $client);
        }
    }
}
