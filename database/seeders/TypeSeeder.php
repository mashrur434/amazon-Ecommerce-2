<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Type;

class TypeSeeder extends Seeder
{
    public function run(): void
    {
        Type::insert([
            ['name' => 'Most Popular'],
            ['name' => 'Highly Rated'],
            ['name' => 'Accessories'],
            ['name' => 'Bags and Cases'],
            ['name' => 'Binoculars'],
            ['name' => 'Digital Cameras'],
        ]);
    }
}
