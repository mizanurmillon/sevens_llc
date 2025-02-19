<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            [
                'category_id' => 1,
                'title' => 'Cannabis & CBD Packaging',
                'description' => '<ul><li>Mylar Bags&nbsp;</li></ul><p>&nbsp;&nbsp;•&nbsp; &nbsp;Flower &amp; Concentrate Jars&nbsp;</p><p>&nbsp;&nbsp;•&nbsp; &nbsp;Pre-Roll Tubes</p><p>&nbsp;&nbsp;•&nbsp; &nbsp;Edibles and Cartridge Packaging<br><br>From child-resistant Mylar bags to UV-protected jars, we provide cannabis packaging solutions that meet compliance standards while showcasing your brand.</p>',
                'image' => 'uploads/products/1739250731107457534.jpg',
                'status' => 'active',
                'reverse' => 'right',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category_id' => 1,
                'title' => 'Retail & Shopping Packaging',
                'description' => '<p>&nbsp;&nbsp;&nbsp;•&nbsp; &nbsp;T-Shirt Bags</p><p>&nbsp;&nbsp;&nbsp;•&nbsp; &nbsp;Paper Shopping Bags</p><p>&nbsp;&nbsp;&nbsp;•&nbsp; &nbsp;Reusable Tote Bag</p><p>&nbsp;&nbsp;&nbsp;•&nbsp; &nbsp;Merchandise Bags</p><p>Our retail packaging is designed for durability and style, with customizable options to reflect your brand’s personality.</p>',
                'image' => 'uploads/products/1739250789303441006.jpg',
                'status' => 'active',
                'reverse' => 'left',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category_id' => 1,
                'title' => 'Food & Beverage Packaging',
                'description' => '<p>&nbsp;&nbsp;&nbsp;•&nbsp; &nbsp;Stand-Up Pouches</p><p>&nbsp;&nbsp;&nbsp;•&nbsp; &nbsp;Bakery Boxes&nbsp;</p><p>&nbsp;&nbsp;&nbsp;•&nbsp; &nbsp;Pizza Boxes</p><p>&nbsp;&nbsp;&nbsp;•&nbsp; &nbsp;Coffee &amp; Tea Bags</p><p>&nbsp;&nbsp;&nbsp;•&nbsp; &nbsp;Spout Bags&nbsp;</p><p>&nbsp;&nbsp;&nbsp;•&nbsp; &nbsp;Deli Bags</p><p>&nbsp;&nbsp;&nbsp;•&nbsp; &nbsp;Sushi Boxes</p><p>&nbsp;&nbsp;&nbsp;•&nbsp; &nbsp;Half Sandwich Boxes&nbsp;</p><p>Perfect for restaurants, cafés, takeout, or grocery products, our food and beverage packaging is built for freshness and convenience, with branding options available.</p>',
                'image' => 'uploads/products/17392508422000988146.jpg',
                'status' => 'active',
                'reverse' => 'right',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category_id' => 1,
                'title' => 'Trash & Waste Packaging',
                'description' => '<p>&nbsp; &nbsp;•&nbsp; &nbsp;Trash Bags</p><p>&nbsp;&nbsp;&nbsp;•&nbsp; &nbsp;Compostable and Recycling Bags</p><p>&nbsp;&nbsp;&nbsp;•&nbsp; &nbsp;Dog Poop Bags</p><p>&nbsp; &nbsp;•&nbsp; &nbsp;Medical Waste</p><p>&nbsp; &nbsp;•&nbsp; &nbsp;Bait Bags</p><p>Keep it clean with our durable trash and waste packaging, including compostable options to support your sustainability goals.</p>',
                'image' => 'uploads/products/17392509431569808519.jpg',
                'status' => 'active',
                'reverse' => 'left',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category_id' => 1,
                'title' => 'Health & Beauty Packaging',
                'description' => '<p>&nbsp; &nbsp;•&nbsp; &nbsp;Clear Poly Bags</p><p>&nbsp;&nbsp;&nbsp;•&nbsp; &nbsp;Ziplock Bags&nbsp;</p><p>&nbsp;&nbsp;&nbsp;•&nbsp; &nbsp;Garbage Bags</p><p>&nbsp;&nbsp;&nbsp;•&nbsp; &nbsp;Pallet Wraps&nbsp;</p><p>&nbsp;&nbsp;&nbsp;•&nbsp; &nbsp;Shipping Bags</p><p><br>Elevate your beauty brand with premium cosmetic packaging designed to protect and showcase your products in style.</p>',
                'image' => 'uploads/products/17392510021346864111.jpg',
                'status' => 'active',
                'reverse' => 'right',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category_id' => 1,
                'title' => 'Luxury Packaging',
                'description' => '<p>&nbsp; &nbsp;•&nbsp; &nbsp;Cosmetic Jars (Glass, Plastic, Bamboo, Acrylic)</p><p>&nbsp;&nbsp;&nbsp;•&nbsp; &nbsp;Perfume Bottles</p><p>&nbsp;&nbsp;&nbsp;•&nbsp; &nbsp;Syringe Bottles</p><p>&nbsp;&nbsp;&nbsp;•&nbsp; &nbsp;Airless Pump Bottles</p><p>Our luxury packaging combines elegance and functionality to create unforgettable customer experiences.</p>',
                'image' => 'uploads/products/1739251055284148821.jpg',
                'status' => 'active',
                'reverse' => 'left',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category_id' => 2,
                'title' => 'Paper Packaging',
                'description' => '<ul><li>Bakery Boxes</li><li>Paper Shopping Bags</li><li><p>Gift Boxes</p><p>Eco-friendly and versatile, our paper packaging options are ideal for food, retail, and gift purposes.</p></li></ul>',
                'image' => 'uploads/products/17392512021698494215.jpg',
                'status' => 'active',
                'reverse' => 'right',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category_id' => 2,
                'title' => 'Plastic Packaging',
                'description' => '<ul><li>T-Shirt Bags</li><li>Trash Bags</li><li>Ziplock Bags</li><li>Poop Bags</li></ul><p>Durable and cost-effective, our plastic packaging solutions include everything from trash bags to resealable Ziplocks.</p>',
                'image' => 'uploads/products/1739251330119431508.jpg',
                'status' => 'active',
                'reverse' => 'left',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category_id' => 2,
                'title' => 'Glass Packaging',
                'description' => '<ul><li>Flower Jars</li><li>Cosmetic Jars</li><li>Perfume Bottles</li></ul><p>Elegant and sustainable, our glass packaging options are perfect for high-end products like cosmetics and cannabis.</p>',
                'image' => 'uploads/products/17392513831739152008.jpg',
                'status' => 'active',
                'reverse' => 'right',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category_id' => 2,
                'title' => 'Bamboo & Eco-Friendly Packaging',
                'description' => '<ul><li>Bamboo-Topped Jars</li><li>Compostable Trash Bags</li><li>Recyclable Shopping Bags</li></ul><p>Support your sustainability goals with our eco-friendly packaging options, crafted from renewable and recyclable materials.</p>',
                'image' => 'uploads/products/17392514471085972046.jpg',
                'status' => 'active',
                'reverse' => 'left',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category_id' => 3,
                'title' => 'Child-Resistant Packaging',
                'description' => '<ul><li>Mylar Bags</li><li>Pre-Roll Tubes</li><li>Flower Jars</li></ul><p>Designed for safety and compliance, our child-resistant packaging protects your products and your customers.</p>',
                'image' => 'uploads/products/173925151556161573.png',
                'status' => 'active',
                'reverse' => 'right',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category_id' => 3,
                'title' => 'Food-Grade Packaging',
                'description' => '<ul><li>Stand-Up Pouches</li><li>Bakery Boxes</li><li>Deli Bags</li></ul><p>Maintain product freshness with food-safe packaging options for restaurants, bakeries, and grocery stores.</p>',
                'image' => 'uploads/products/1739251567831911122.jpg',
                'status' => 'active',
                'reverse' => 'left',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category_id' => 3,
                'title' => 'Heavy-Duty Packaging',
                'description' => '<ul><li>Trash Bags</li><li>Recycling Bags</li><li>Bulk Shipping Bags</li></ul><p>Our heavy-duty packaging is built for durability, perfect for industrial and commercial use.</p>',
                'image' => 'uploads/products/17392516181661991349.jpg',
                'status' => 'active',
                'reverse' => 'right',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category_id' => 3,
                'title' => 'Customizable Packaging',
                'description' => '<ul><li>All custom options across categories</li></ul><p>Tailor your packaging to your brand’s needs with fully customizable designs and materials.</p>',
                'image' => 'uploads/products/1739251659281717243.jpg',
                'status' => 'active',
                'reverse' => 'left',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('products')->insert($products);
    }
}
