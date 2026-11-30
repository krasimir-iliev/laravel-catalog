<?php

namespace App\Providers;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Model;
use App\Models\Product;
use App\Models\User;
use App\Policies\BrandPolicy;
use App\Policies\CategoryPolicy;
use App\Policies\ModelPolicy;
use App\Policies\ProductPolicy;
use App\Policies\UserPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Register all model policies.
     */
    public function registerPolicies(): void
    {
        Gate::policy(Product::class, ProductPolicy::class);
        Gate::policy(Category::class, CategoryPolicy::class);
        Gate::policy(Model::class, ModelPolicy::class);
        Gate::policy(Brand::class, BrandPolicy::class);
        Gate::policy(User::class, UserPolicy::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Password::defaults(fn() => Password::min(6));

        Gate::define('sync', fn(User $user): bool => $user->is_admin && !empty(config('analytics.property_id')));

        $this->registerPolicies();

        View::composer('frontend.*', function ($view) {
            $data = $view->getData();

            $collapseBrandsExpanded = request()->routeIs('frontend.brand.category') || ($data['collapseBrandsExpanded'] ?? false);

            $collapseCategoriesExpanded = request()->routeIs('frontend.category') || !$collapseBrandsExpanded;

            $brands = Brand::whereHas('models.products', function ($query) {
                $query->active();
            })->get();

            $categories = Category::whereHas('products', function ($query) {
                $query->active();
            })->whereNull('parent_id')->get();

            $view->with(compact('collapseBrandsExpanded', 'collapseCategoriesExpanded', 'brands', 'categories'));
        });
    }
}
