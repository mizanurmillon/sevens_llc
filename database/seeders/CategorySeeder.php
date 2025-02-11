<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Category::insert([
            [
                "name"=> " By Industry",
                "slug"=> " by-industry",
            ],
            [
                "name"=> " By Material",
                "slug"=> " by-material",
            ],
            [
                "name"=> " By Function",
                "slug"=> " by-function",
            ],
        ]);
    }
}
