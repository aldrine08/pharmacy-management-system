<?php

namespace Database\Seeders;

use App\Models\ProductCategory;
use Illuminate\Database\Seeder;

class ProductCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Medicines',
                'slug' => 'medicines',
                'description' => 'Prescription and non-prescription pharmaceutical products.',
                'sort_order' => 10,
            ],
            [
                'name' => 'Medical Supplies',
                'slug' => 'medical-supplies',
                'description' => 'Medical consumables and healthcare supplies.',
                'sort_order' => 20,
            ],
            [
                'name' => 'Personal Care',
                'slug' => 'personal-care',
                'description' => 'Personal hygiene, grooming and skincare products.',
                'sort_order' => 30,
            ],
            [
                'name' => 'Baby Care',
                'slug' => 'baby-care',
                'description' => 'Products for infant and baby healthcare and hygiene.',
                'sort_order' => 40,
            ],
            [
                'name' => 'Vitamins & Supplements',
                'slug' => 'vitamins-supplements',
                'description' => 'Vitamins, minerals and nutritional supplements.',
                'sort_order' => 50,
            ],
            [
                'name' => 'First Aid',
                'slug' => 'first-aid',
                'description' => 'First aid products and emergency care supplies.',
                'sort_order' => 60,
            ],
        ];

        foreach ($categories as $category) {

            ProductCategory::firstOrCreate(
                ['slug' => $category['slug']],
                array_merge($category, [
                    'parent_id' => null,
                    'is_active' => true,
                ])
            );

        }
    }
}