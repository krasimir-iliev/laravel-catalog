<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Model;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    private const PRODUCTS_PER_CATEGORY = 6;

    private const DESCRIPTIONS = [
        'High quality replacement part',
        'Durable and reliable',
        'Essential for maintenance',
        'Fits most popular motorcycle models',
        'Engineered for performance and safety',
        'Lightweight and easy to install',
        'Perfect for your bike’s upgrades',
        'Premium material for long-lasting use',
        'Recommended by professionals',
        'Compact design with superior efficiency',
    ];

    private const IMAGES = [
        'default1.png',
        'default2.png',
        'default3.png',
        'default4.png',
        'default5.png',
    ];

    /**
     * Run the database seeds.
     */
    public function run(int $productsPerCategory = self::PRODUCTS_PER_CATEGORY): void
    {
        $isLocal = app()->environment('local');

        $storagePublic = Storage::disk('public');

        if ($isLocal) {
            $storagePublic->deleteDirectory('products');

            $storagePublic->makeDirectory('products');
        }

        $allCategories = Category::all();

        $allModels = Model::all();

        $imagesCache = [];

        foreach (self::IMAGES as $file) {
            $path = database_path('seeders/assets/' . $file);

            $imagesCache[$file] = file_get_contents($path);
        }

        $counter = 1;

        foreach ($allCategories as $category) {
            for ($i = 1; $i <= $productsPerCategory; $i++) {
                $productName = 'Product ' . $counter++;

                $product = Product::updateOrCreate([
                    'name' => $productName,
                ], [
                    'slug' => Str::slug($productName),
                    'price' => round(rand(500, 2000) / 100, 2),
                    'stock' => rand(1, 20),
                    'description' => self::DESCRIPTIONS[array_rand(self::DESCRIPTIONS)],
                    'category_id' => $category->id,
                    'is_active' => true,
                ]);

                if ($allModels->isNotEmpty()) {
                    $product->models()->sync($allModels->random(rand(6, min(12, $allModels->count())))->pluck('id'));
                }

                if (!$isLocal) {
                    $product->images()->each(function ($image) {
                        $image->delete();
                    });
                }

                $selectedImages = array_slice(self::IMAGES, 0, rand(1, count(self::IMAGES)));

                // Keep images ordered (light → dark) for consistent UX
                //shuffle($selectedImages);

                foreach ($selectedImages as $index => $file) {
                    $newPath = 'products/' . Str::uuid() . '.' . pathinfo($file, PATHINFO_EXTENSION);

                    $storagePublic->put($newPath, $imagesCache[$file]);

                    $product->images()->create([
                        'path' => $newPath,
                        'position' => $index,
                    ]);
                }
            }
        }
    }
}
