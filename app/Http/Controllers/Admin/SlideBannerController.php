<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HomeBanner;
use App\Models\HomeBottomBanner;
use App\Models\HomeSlide;

class SlideBannerController extends Controller
{
    public function index()
    {
        $slides = HomeSlide::ordered()->get();
        $banners = HomeBanner::with('product')->ordered()->get();
        $bottomBanners = HomeBottomBanner::ordered()->get();

        return view('admin.slide-banner.index', compact('slides', 'banners', 'bottomBanners'));
    }
}
