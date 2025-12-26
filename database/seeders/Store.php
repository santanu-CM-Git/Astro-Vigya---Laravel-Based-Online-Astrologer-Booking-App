<?php

namespace Database\Seeders;

use App\Models\Store\Category;
use App\Models\Store\Product;
use App\Models\Store\ProductVariation;
use App\Models\Store\VariationType;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class Store extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        // Category::insert(
        //     [
        //         'name'=>'Gemes Stone',
        //         'slug' => 'gemes-stone'
        //     ],
        //     [
        //         'name'=>'Rudraksha',
        //         'slug'=>'rudraksha',
        //     ],
        //     [
        //         'name'=>'Yantra',
        //         'slug'=>'yantra',
        //     ]
        // );

        // Product::insert(
        //     [
        //         'name'=>'Red gem Stone',
        //         'category_id'=>3,
        //         'description'=>'xxxxxxx',
        //         'price'=>'100.00',
        //         'status'=>'active'
        //     ],
        //     [
        //         'name'=>'Blue gem Stone',
        //         'category_id'=>3,
        //         'description'=>'xxxxxxx',
        //         'price'=>'200.00',
        //         'status'=>'active'
        //     ],
        //     [
        //         'name'=>'Green gem Stone',
        //         'category_id'=>4,
        //         'description'=>'xxxxxxx',
        //         'price'=>'150.00',
        //         'status'=>'active'
        //     ],
        // );

        // VariationType::create(
        //     [
        //         'name' => 'Weight',
        //         'slug' => 'weight'
        //     ],
        //     [
        //         'name' => 'Color',
        //         'slug' => 'color'
        //     ],
            
        // );

        ProductVariation::create(
            [
                'product_id'=>1,
                'variation_type_id'=>1,
                'value'=>2,
                'price_modifier'=>20.00,
                'stock'=>2
            ],
            [
                'product_id'=>2,
                'variation_type_id'=>2,
                'value'=>2,
                'price_modifier'=>20.00,
                'stock'=>2
            ],
        );

    }
}
