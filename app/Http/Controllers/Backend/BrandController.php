<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Yajra\DataTables\Facades\DataTables;

class BrandController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View|JsonResponse
    {
        if ($request->ajax()) {
            $brands = Brand::select('brands.*');

            if ($request->input('trashed')) {
                $brands->onlyTrashed();
            }

            $startDate = $request->input('start_date') ?? $request->input('end_date');

            $endDate = $request->input('end_date') ?? $request->input('start_date');

            if ($startDate && $endDate) {
                $brands->createdBetween($startDate, $endDate);
            }

            return DataTables::eloquent($brands)
                ->addColumn('actions', function ($brand) {
                    return view('backend.brands.table.actions', compact('brand'));
                })
                ->make(true);
        }

        return view('backend.brands.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('backend.brands.create');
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
            'name' => ['required', 'string', 'max:255', 'unique:brands'],
            'slug' => ['required', 'string', 'max:255', 'unique:brands'],
        ]);

        $data['user_id'] = $request->user()->id;

        Brand::create($data);

        return redirect()->route('backend.brands.index')
            ->withSuccess(__('Brand added successfully!'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Brand $brand): View
    {
        return view('backend.brands.edit', compact('brand'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Brand $brand): RedirectResponse
    {
        $request->merge([
            'slug' => Str::slug($request->input('slug')),
        ]);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:brands,name,' . $brand->id . ',id'],
            'slug' => ['required', 'string', 'max:255', 'unique:brands,slug,' . $brand->id . ',id'],
        ]);

        $brand->update($data);

        return redirect()->route('backend.brands.index')
            ->withSuccess(__('Brand updated successfully!'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Brand $brand): bool
    {
        return $brand->delete();
    }

    /**
     * Restore the specified resource from storage.
     */
    public function restore(Brand $brand): bool
    {
        return $brand->restore();
    }

    /**
     * Force delete the specified resource from storage.
     */
    public function forceDelete(Brand $brand): bool
    {
        return $brand->forceDelete();
    }
}
