<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Setting;
use Illuminate\Http\Request;

class SiteSettingsController extends Controller
{
    public function edit()
    {
        $siteMargin = (float) Setting::get('product_margin_percent', 0);
        $categories = Category::orderBy('name')->get();

        return view('admin.site-settings', compact('siteMargin', 'categories'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'site_margin' => 'nullable|numeric|min:0|max:1000',
            'category_margins' => 'nullable|array',
            'category_margins.*' => 'nullable|numeric|min:0|max:1000',
            'product_reviews_enabled' => 'nullable|boolean',
            'product_review_auto_approve' => 'nullable|boolean',
            'product_comparison_enabled' => 'nullable|boolean',
        ]);

        $siteMargin = $request->input('site_margin', 0);
        Setting::set('product_margin_percent', $siteMargin);

        $categoryMargins = $request->input('category_margins', []);
        $categories = Category::all();
        foreach ($categories as $category) {
            $value = $categoryMargins[$category->id] ?? null;
            $category->margin_percent = ($value === null || $value === '') ? null : (float) $value;
            $category->save();
        }

        Setting::set('product_reviews_enabled', $request->boolean('product_reviews_enabled', true) ? '1' : '0');
        Setting::set('product_review_auto_approve', $request->boolean('product_review_auto_approve', false) ? '1' : '0');
        Setting::set('product_comparison_enabled', $request->boolean('product_comparison_enabled', true) ? '1' : '0');

        return redirect()
            ->route('admin.settings.edit')
            ->with('success', 'Site ayarları güncellendi.');
    }
}
