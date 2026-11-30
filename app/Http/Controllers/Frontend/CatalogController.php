<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Model;
use App\Models\Product;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    private function buildBreadcrumbs(?Brand $brand = null, ?Model $model = null, iterable $categories = []): array
    {
        $breadcrumbs = [[
            'title' => 'Home',
            'url' => route('frontend.home'),
        ]];

        if ($brand) {
            $breadcrumbs[] = [
                'title' => $brand->name,
                'url' => route('frontend.brand.category', [
                    'brand' => $brand->slug,
                ]),
            ];
        }

        if ($model) {
            $breadcrumbs[] = [
                'title' => $model->name,
                'url' => route('frontend.brand.category', [
                    'brand' => $brand->slug,
                    'model' => $model->slug,
                ]),
            ];
        }

        $path = [];

        foreach ($categories as $category) {
            $path[] = $category->slug;

            $breadcrumbs[] = [
                'title' => $category->name,
                'url' => $brand
                    ? route('frontend.brand.category', [
                        'brand' => $brand->slug,
                        'model' => $model->slug,
                        'path' => implode('/', $path),
                    ])
                    : route('frontend.category', [
                        'path' => implode('/', $path),
                    ]),
            ];
        }

        return $breadcrumbs;
    }

    public function index()
    {
        $breadcrumbs = $this->buildBreadcrumbs();

        $products = Product::active()->with('firstImage')->latest()->paginate(12)->onEachSide(1);

        return view('frontend.catalog.index', compact('breadcrumbs', 'products'));
    }

    public function category(?Brand $brand = null, ?Model $model = null, ?string $path = null)
    {
        $pageCategories = null;

        $products = null;

        $segments = $path ? explode('/', $path) : [];

        $categorySlug = $segments ? end($segments) : null;

        $category = $categorySlug ? Category::where('slug', $categorySlug)->firstOrFail() : null;

        if ($category) {
            $parentCategories = $category->parentCategories();

            $realPath = $parentCategories->pluck('slug')->implode('/');

            if ($realPath !== $path) {
                if ($brand) {
                    return redirect()->route('frontend.brand.category', [
                        'brand' => $brand->slug,
                        'model' => $model->slug,
                        'path' => $realPath,
                    ], 301);
                }

                return redirect()->route('frontend.category', [
                    'path' => $realPath,
                ], 301);
            }

            $productsQuery = Product::active()->whereIn('category_id', $category->childrenCategoryIds());

            if ($model) {
                $productsQuery->whereRelation('models', 'model_id', $model->id);
            }

            $products = $productsQuery->with('firstImage')->latest()->paginate(12)->onEachSide(1);

            $pageCategories = Category::pageChildrenCategories(
                (clone $productsQuery)->pluck('category_id'),
                $category->children->pluck('id')
            );
        } elseif ($model) {
            $categories = Category::whereHas('products', function ($query) use ($model) {
                $query->active()->whereHas('models', function ($query) use ($model) {
                    $query->where('id', $model->id);
                });
            })->get();

            $pageCategories = Category::pageParentCategories($categories->pluck('id'));
        } elseif ($brand) {
            $brand->load(['models' => function ($query) {
                $query->whereHas('products', function ($query) {
                    $query->active()->whereNotNull('category_id');
                });
            }]);
        }

        $breadcrumbs = $this->buildBreadcrumbs($brand, $model, $category ? $parentCategories : []);

        return view('frontend.catalog.category', compact('breadcrumbs', 'brand', 'model', 'category', 'pageCategories', 'products'));
    }

    public function product(Request $request, Product $product)
    {
        abort_unless($product->is_active, 404);

        $modelSlug = $request->query('model');

        $model = $modelSlug ? $product->models()->with('brand')->where('slug', $modelSlug)->first() : null;

        $collapseBrandsExpanded = $model !== null;

        $parentCategories = $product->category?->parentCategories() ?? [];

        $breadcrumbs = $this->buildBreadcrumbs($model?->brand, $model, $parentCategories);

        $breadcrumbs[] = [
            'title' => $product->name,
            'url' => route('frontend.product', [
                'product' => $product->slug,
                'model' => $model?->slug,
            ]),
        ];

        $product->load(['models.brand', 'images']);

        $similarProductsQuery = Product::active()->with('firstImage')
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id);

        if ($model) {
            $similarProductsQuery->whereHas('models', function ($query) use ($model) {
                $query->where('id', $model->id);
            });
        }

        $similarProducts = $similarProductsQuery->inRandomOrder()->limit(3)->get();

        return view('frontend.catalog.product', compact('collapseBrandsExpanded', 'breadcrumbs', 'model', 'product', 'similarProducts'));
    }
}
