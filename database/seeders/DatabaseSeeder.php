<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([ContentSeeder::class, AdminSeeder::class]);

        if (config('amanus.seed_demo') && ! app()->isProduction()) {
            $this->call(DemoStudentSeeder::class);
        }
    }
}
