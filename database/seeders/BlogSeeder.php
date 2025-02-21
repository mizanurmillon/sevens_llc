<?php

namespace Database\Seeders;

use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class BlogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $blogs = [
            [
                'author_name' => 'John Doe', 
                'subject' => 'Packaging Innovation', 
                'title' => 'Discover the Latest in Packaging Innovation',
                'slug' => Str::slug('Discover the Latest in Packaging Innovation'),
                'description' => '<p>The packaging industry is constantly evolving, with new innovations, trends, and challenges shaping how businesses package their products. Staying informed about these changes is vital for brands to remain competitive, meet customer expectations, and embrace sustainability. At &nbsp;777Bags, we are committed to keeping you ahead of the curve. Our dedicated blog and resource hub offer the latest updates, expert advice, and actionable insights on all things packaging.</p>',
                'image' => 'backend/images/Rectangle 11.png',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'author_name' => 'John Doe', 
                'subject' => 'Packaging Trends',
                'title' => 'Trending Topics in Packaging',
                'slug' => Str::slug('Trending Topics in Packaging'),
                'description' => '<p>The packaging industry is constantly evolving, with new innovations, trends, and challenges shaping how businesses package their products. Staying informed about these changes is vital for brands to remain competitive, meet customer expectations, and embrace sustainability. At &nbsp;777Bags, we are committed to keeping you ahead of the curve. Our dedicated blog and resource hub offer the latest updates, expert advice, and actionable insights on all things packaging.</p>',
                'image' => 'backend/images/Rectangle 11 (1).png',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'author_name' => 'MD. Naimur Rahman', 
                'subject' => 'Packaging Solutions',
                'title' => 'Our Packaging Solutions in Action',
                'slug' => Str::slug('Our Packaging Solutions in Action'),
                'description' => '<p>The packaging industry is constantly evolving, with new innovations, trends, and challenges shaping how businesses package their products. Staying informed about these changes is vital for brands to remain competitive, meet customer expectations, and embrace sustainability. At &nbsp;777Bags, we are committed to keeping you ahead of the curve. Our dedicated blog and resource hub offer the latest updates, expert advice, and actionable insights on all things packaging.</p>',
                'image' => 'backend/images/96b991905311f8d093c79af94a66d7cc.jpg',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'author_name' => 'MD. Naimur Rahman', 
                'subject' => 'Packaging Insights',
                'title' => 'Stay Updated with Packaging Insights',
                'slug' => Str::slug('Stay Updated with Packaging Insights'),
                'description' => '<p>The packaging industry is constantly evolving, with new innovations, trends, and challenges shaping how businesses package their products. Staying informed about these changes is vital for brands to remain competitive, meet customer expectations, and embrace sustainability. At &nbsp;777Bags, we are committed to keeping you ahead of the curve. Our dedicated blog and resource hub offer the latest updates, expert advice, and actionable insights on all things packaging.</p>',
                'image' => 'backend/images/Rectangle 11 (2).png',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('blogs')->insert($blogs);
    }
}
