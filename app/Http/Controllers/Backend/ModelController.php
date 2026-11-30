<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Model;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Yajra\DataTables\Facades\DataTables;

class ModelController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View|JsonResponse
    {
        if ($request->ajax()) {
            $models = Model::with('brand')->select('models.*');

            if ($request->input('trashed')) {
                $models->onlyTrashed();
            }

            $startDate = $request->input('start_date') ?? $request->input('end_date');

            $endDate = $request->input('end_date') ?? $request->input('start_date');

            if ($startDate && $endDate) {
                $models->createdBetween($startDate, $endDate);
            }

            return DataTables::eloquent($models)
                ->editColumn('brand.name', function ($model) {
                    return view('backend.models.table.brand-name', compact('model'));
                })
                ->addColumn('actions', function ($model) {
                    return view('backend.models.table.actions', compact('model'));
                })
                ->make(true);
        }

        return view('backend.models.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $brands = Brand::all();

        return view('backend.models.create', compact('brands'));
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
            'name' => ['required', 'string', 'max:255', 'unique:models'],
            'slug' => ['required', 'string', 'max:255', 'unique:models'],
            'brand_id' => ['required', 'integer', 'exists:brands,id'],
        ]);

        $data['user_id'] = $request->user()->id;

        Model::create($data);

        return redirect()->route('backend.models.index')
            ->withSuccess(__('Model added successfully!'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Model $model): View
    {
        $brands = Brand::all();

        return view('backend.models.edit', compact('model', 'brands'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Model $model): RedirectResponse
    {
        $request->merge([
            'slug' => Str::slug($request->input('slug')),
        ]);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:models,name,' . $model->id . ',id'],
            'slug' => ['required', 'string', 'max:255', 'unique:models,slug,' . $model->id . ',id'],
            'brand_id' => ['required', 'integer', 'exists:brands,id'],
        ]);

        $model->update($data);

        return redirect()->route('backend.models.index')
            ->withSuccess(__('Model updated successfully!'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Model $model): bool
    {
        return $model->delete();
    }

    /**
     * Restore the specified resource from storage.
     */
    public function restore(Model $model): bool
    {
        return $model->restore();
    }

    /**
     * Force delete the specified resource from storage.
     */
    public function forceDelete(Model $model): bool
    {
        return $model->forceDelete();
    }
}
