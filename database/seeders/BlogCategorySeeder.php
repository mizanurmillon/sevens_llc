<?php

namespace Database\Seeders;

use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class BlogCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'Technology', 'slug' => Str::slug('Technology'), 'status' => 'active'],
            ['name' => 'Health', 'slug' => Str::slug('Health'), 'status' => 'active'],
            ['name' => 'Travel', 'slug' => Str::slug('Travel'), 'status' => 'inactive'],
            ['name' => 'Education', 'slug' => Str::slug('Education'), 'status' => 'active'],
        ];

        DB::table('blog_categories')->insert($categories);
    }
}
