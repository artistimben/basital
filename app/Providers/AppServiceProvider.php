<?php

namespace App\Providers;

use App\Models\Category;
use App\Models\TopMenuItem;
use App\Models\Cart;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /** Kategori menüsünde gösterilecek ana kategoriler (admin’de seçiliyse sıralı, değilse tümü) */
    private static function getMenuRootCategories()
    {
        $with = ['children' => fn ($q) => $q->with('sampleProduct'), 'sampleProduct'];
        return Category::with($with)
            ->whereNull('parent_id')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();
    }

    private static function getCartCount(): int
    {
        try {
            $userId = auth()->id();
            $sessionId = Session::getId();
            $cart = $userId
                ? Cart::where('user_id', $userId)->first()
                : Cart::where('session_id', $sessionId)->first();
            return $cart ? (int) $cart->items()->sum('quantity') : 0;
        } catch (\Throwable $e) {
            return 0;
        }
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('layouts.app', function ($view) {
            $view->with('rootCategories', self::getMenuRootCategories());
            $activeRootId = null;
            if (request()->routeIs('products.category') && request()->route('slug')) {
                $cat = Category::where('slug', request()->route('slug'))->first();
                if ($cat && $cat->breadcrumb_path !== []) {
                    $activeRootId = $cat->breadcrumb_path[0]->id;
                }
            }
            $view->with('activeRootCategoryId', $activeRootId);
            $view->with('topBarItems', TopMenuItem::active()->forRow(TopMenuItem::ROW_TOP)->ordered()->get());
            $view->with('categoryBarItems', TopMenuItem::active()->forRow(TopMenuItem::ROW_CATEGORY)->ordered()->with('category')->get());
            $view->with('cartCount', self::getCartCount());
        });

        View::composer('welcome', function ($view) {
            $view->with('rootCategories', self::getMenuRootCategories());
            $view->with('topBarItems', TopMenuItem::active()->forRow(TopMenuItem::ROW_TOP)->ordered()->get());
            $view->with('categoryBarItems', TopMenuItem::active()->forRow(TopMenuItem::ROW_CATEGORY)->ordered()->with('category')->get());
            $view->with('cartCount', self::getCartCount());
        });
    }
}
