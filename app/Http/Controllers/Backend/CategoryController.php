<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Yajra\DataTables\Facades\DataTables;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View|JsonResponse
    {
        if ($request->ajax()) {
            $categories = Category::leftJoin('categories as parents', 'categories.parent_id', '=', 'parents.id')
                ->select('categories.*', 'parents.name as parent_name');

            if ($request->input('trashed')) {
                $categories->onlyTrashed();
            }

            $startDate = $request->input('start_date') ?? $request->input('end_date');

            $endDate = $request->input('end_date') ?? $request->input('start_date');

            if ($startDate && $endDate) {
                $categories->createdBetween($startDate, $endDate);
            }

            return DataTables::eloquent($categories)
                ->addColumn('actions', function ($category) {
                    return view('backend.categories.table.actions', compact('category'));
                })
                ->make(true);
        }

        return view('backend.categories.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $categories = Category::all();

        return view('backend.categories.create', compact('categories'));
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
            'name' => ['required', 'string', 'max:255', 'unique:categories'],
            'slug' => ['required', 'string', 'max:255', 'unique:categories'],
            'parent_id' => ['nullable', 'integer', 'exists:categories,id'],
        ]);

        $data['user_id'] = $request->user()->id;

        Category::create($data);

        return redirect()->route('backend.categories.index')
            ->withSuccess(__('Category added successfully!'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Category $category): View
    {
        $categories = Category::whereNot('id', $category->id)->get();

        return view('backend.categories.edit', compact('category', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Category $category): RedirectResponse
    {
        $request->merge([
            'slug' => Str::slug($request->input('slug')),
        ]);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:categories,name,' . $category->id . ',id'],
            'slug' => ['required', 'string', 'max:255', 'unique:categories,slug,' . $category->id . ',id'],
            'parent_id' => ['nullable', 'integer', 'exists:categories,id', 'not_in:' . $category->id],
        ]);

        $category->update($data);

        return redirect()->route('backend.categories.index')
            ->withSuccess(__('Category updated successfully!'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category): bool
    {
        return $category->delete();
    }

    /**
     * Restore the specified resource from storage.
     */
    public function restore(Category $category): bool
    {
        return $category->restore();
    }

    /**
     * Force delete the specified resource from storage.
     */
    public function forceDelete(Category $category): bool
    {
        return $category->forceDelete();
    }
}
