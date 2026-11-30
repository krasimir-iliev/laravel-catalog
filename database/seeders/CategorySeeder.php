<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    private const CATEGORIES = [
        'Engines & Gearboxes' => [
            'Crankshaft',
            'Clutch',
            'Gearbox & Shifting' => [
                'Gearbox',
                'Shifting',
            ],
            'Cylinder Heads & Pistons' => [
                'Cylinder Heads',
                'Pistons',
            ],
            'Engine Case & Screws' => [
                'Engine Case',
                'Screws',
            ],
            'Gaskets',
            'Tools',
        ],
        'Carburetors & Suction' => [
            'Carburetors',
            'Suction',
        ],
        'Fuel & Tanks' => [
            'Tanks',
            'Taps',
            'Caps',
            'Filters',
        ],
        'Frames & Suspension' => [
            'Frames',
            'Front Fork',
            'Rear Shock',
            'Springs',
            'Footrests & Holders',
            'Stands',
        ],
        'Wheels & Brakes' => [
            'Front Wheels',
            'Rear Wheels',
            'Tires' => [
                'Road Tires',
                'Off-road Tires',
            ],
            'Brakes',
            'Sprockets & Chains',
            'Covers',
        ],
        'Exhausts & Pipes' => [
            'Exhaust Pipes',
            'Mufflers',
            'Mounting Accessories',
        ],
        'Electrical & Ignition' => [
            'Batteries',
            'Lighting',
            'Ignition',
            'Speedometers & Instruments' => [
                'Speedometers',
                'Instruments',
            ],
        ],
        'Handlebars & Controls' => [
            'Handlebars',
            'Levers',
            'Mirrors',
            'Cables' => [
                'Bowden Cables Complete',
                'Bowden Cable Sets',
                'Speedometer Drives',
                'Other Cables',
            ],
        ],
        'Seals, Bearings & Small Parts' => [
            'Shaft Seals',
            'Ball Bearings',
            'Washers & Screws' => [
                'Washers',
                'Screws',
            ],
            'Rivets & Nuts' => [
                'Rivets',
                'Nuts',
            ],
            'Lubricating Heads',
        ],
    ];

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $seedCategories = function (array $categories, ?int $parentId = null) use (&$seedCategories): void {
            foreach ($categories as $name => $subcategories) {
                if (is_numeric($name)) {
                    $name = $subcategories;
                    $subcategories = [];
                }

                $category = Category::updateOrCreate([
                    'name' => $name,
                ], [
                    'slug' => Str::slug($name),
                    'parent_id' => $parentId,
                ]);

                if (!empty($subcategories)) {
                    $seedCategories($subcategories, $category->id);
                }
            }
        };

        $seedCategories(self::CATEGORIES);
    }
}
