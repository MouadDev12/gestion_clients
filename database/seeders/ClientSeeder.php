<?php

namespace Database\Seeders;

use App\Models\Client;
use Illuminate\Database\Seeder;

class ClientSeeder extends Seeder
{
    /**
     * Q7 - fonction run() : génère 10 clients via le factory
     */
    public function run(): void
    {
        Client::factory(10)->create();
    }
}
