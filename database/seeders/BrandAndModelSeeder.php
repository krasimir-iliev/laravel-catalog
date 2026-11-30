<?php

namespace Database\Seeders;

use App\Models\Brand;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class BrandAndModelSeeder extends Seeder
{
    private const BRANDS = [
        'JAWA' => [
            '125 type 355', '175 type 356', '250 type 553',
            '250 type 623', '350 type 579', '350 type 360',
            '350 type 361', '350 type 362', '350 type 633',
            '350 type 634', '350 type 638', '350 type 640',
        ],
        'ČZ' => [
            '125 A', '125 B', '125 C',
            '125 type 476', '125 type 488', '175 type 477',
            '175 type 487', '180 type 487', '250 type 471',
            '350 type 472', '513 Cross', '514 Cross',
        ],
        'Velorex' => [
            '560 Sidecar', '561 Sidecar', '562 Sidecar',
            '175 3-wheels', '250 3-wheels', '350 3-wheels',
        ],
    ];

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach (self::BRANDS as $brandName => $models) {
            $brand = Brand::updateOrCreate([
                'name' => $brandName,
            ], [
                'slug' => Str::slug($brandName),
            ]);

            foreach ($models as $modelName) {
                $brand->models()->updateOrCreate([
                    'name' => $modelName,
                ], [
                    'slug' => Str::slug($modelName),
                ]);
            }
        }
    }
}
