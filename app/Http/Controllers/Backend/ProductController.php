<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Model;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Yajra\DataTables\Facades\DataTables;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View|JsonResponse
    {
        if ($request->ajax()) {
            $products = Product::with('category')->select('products.*');

            if ($request->input('trashed')) {
                $products->onlyTrashed();
            }

            $startDate = $request->input('start_date') ?? $request->input('end_date');

            $endDate = $request->input('end_date') ?? $request->input('start_date');

            if ($startDate && $endDate) {
                $products->createdBetween($startDate, $endDate);
            }

            return DataTables::eloquent($products)
                ->editColumn('category.name', function ($product) {
                    return view('backend.products.table.category-name', compact('product'));
                })
                ->editColumn('price', function ($product) {
                    return $product->price . ' ' . config('app.currency_symbol');
                })
                ->editColumn('is_active', function ($product) {
                    return view('backend.products.table.is-active', compact('product'));
                })
                ->addColumn('actions', function ($product) {
                    return view('backend.products.table.actions', compact('product'));
                })
                ->make(true);
        }

        return view('backend.products.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $categories = Category::all();

        $models = Model::all();

        return view('backend.products.create', compact('categories', 'models'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->merge([
            'slug' => Str::slug($request->input('slug')),
        ]);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:products'],
            'slug' => ['required', 'string', 'max:255', 'unique:products'],
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
            'price' => ['required', 'numeric', 'min:0.01'],
            'stock' => ['required', 'integer', 'min:0'],
            'models' => ['nullable', 'array'],
            'models.*' => ['integer', 'distinct', 'exists:models,id'],
            'images' => ['nullable', 'array', 'max:3'],
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'description' => ['nullable', 'string', 'max:255'],
            'is_active' => ['boolean'],
        ]);

        $data['user_id'] = $request->user()->id;

        DB::transaction(function () use ($data, $request) {
            $product = Product::create($data);

            $product->models()->sync($data['models'] ?? []);

            $positions = $request->input('positions', []);

            $files = $request->file('images', []);

            foreach ($positions as $index => $item) {
                if (isset($item['new'])) {
                    $fileIndex = (int) $item['new'];

                    if (isset($files[$fileIndex]) && $files[$fileIndex]->isValid()) {
                        $path = $files[$fileIndex]->store('products', 'public');

                        $product->images()->create([
                            'path' => $path,
                            'position' => $index,
                        ]);
                    }
                }
            }
        });

        return redirect()->route('backend.products.index')
            ->withSuccess(__('Product added successfully!'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product): View
    {
        $product->load(['category', 'models', 'images']);

        return view('backend.products.show', compact('product'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product): View
    {
        $product->load(['models', 'images']);

        $categories = Category::all();

        $models = Model::all();

        return view('backend.products.edit', compact('product', 'categories', 'models'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product): RedirectResponse
    {
        $request->merge([
            'slug' => Str::slug($request->input('slug')),
        ]);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:products,name,' . $product->id . ',id'],
            'slug' => ['required', 'string', 'max:255', 'unique:products,slug,' . $product->id . ',id'],
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
            'price' => ['required', 'numeric', 'min:0.01'],
            'stock' => ['required', 'integer', 'min:0'],
            'models' => ['nullable', 'array'],
            'models.*' => ['integer', 'distinct', 'exists:models,id'],
            'images' => ['nullable', 'array', 'max:3'],
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'description' => ['nullable', 'string', 'max:255'],
            'is_active' => ['boolean'],
        ]);

        DB::transaction(function () use ($data, $product, $request) {
            $product->update($data);

            $product->models()->sync($data['models'] ?? []);

            $positions = $request->input('positions', []);

            $files = $request->file('images', []);

            $imageIds = [];

            foreach ($positions as $index => $item) {
                if (isset($item['new'])) {
                    $fileIndex = (int) $item['new'];

                    if (isset($files[$fileIndex]) && $files[$fileIndex]->isValid()) {
                        $path = $files[$fileIndex]->store('products', 'public');

                        $image = $product->images()->create([
                            'path' => $path,
                            'position' => $index,
                        ]);

                        $imageIds[] = $image->id;
                    }
                } elseif (isset($item['existing'])) {
                    $id = (int) $item['existing'];

                    if ($image = $product->images()->find($id)) {
                        $image->update(['position' => $index]);

                        $imageIds[] = $id;
                    }
                }
            }

            $product->images()
                ->whereNotIn('id', $imageIds)
                ->each(function ($image) {
                    $image->delete();
                });
        });

        return redirect()->route('backend.products.index')
            ->withSuccess(__('Product updated successfully!'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product): bool
    {
        return $product->delete();
    }

    /**
     * Restore the specified resource from storage.
     */
    public function restore(Product $product): bool
    {
        return $product->restore();
    }

    /**
     * Force delete the specified resource from storage.
     */
    public function forceDelete(Product $product): bool
    {
        return $product->forceDelete();
    }
}
