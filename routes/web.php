<?php

use App\Http\Controllers\Auth\SocialAuthController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;

use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\AccountAddressController;

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\XmlImportController;

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ProductAdminController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\PaymentController;
use App\Http\Controllers\Admin\PaymentOptionController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\AccountingController;
use App\Http\Controllers\Admin\ShippingController;
use App\Http\Controllers\Admin\SiteSettingsController;
use App\Http\Controllers\Admin\TopMenuController;
use App\Http\Controllers\Admin\SlideBannerController;
use App\Http\Controllers\Admin\HomeSlideController;
use App\Http\Controllers\Admin\HomeBannerController;
use App\Http\Controllers\Admin\HomeBottomBannerController;
use App\Http\Controllers\Admin\FooterController;
use App\Http\Controllers\ProductComparisonController;
use App\Http\Controllers\Admin\ProductReviewAdminController;
use App\Http\Controllers\Admin\ProductQuestionAdminController;

Route::get('/', function () {
    $slides = Schema::hasTable('home_slides')
        ? \App\Models\HomeSlide::active()->ordered()->get()
        : collect();
    $banners = Schema::hasTable('home_banners')
        ? \App\Models\HomeBanner::with('product')->active()->ordered()->get()
        : collect();
    $bottomBanners = Schema::hasTable('home_bottom_banners')
        ? \App\Models\HomeBottomBanner::active()->ordered()->get()
        : collect();
    $opportunityItems = $banners->filter(fn ($b) => (bool) $b->image_url)->values();
    if ($opportunityItems->isEmpty()) {
        $opportunityItems = \App\Models\Product::where('is_active', true)
            ->whereNotNull('image')
            ->where('image', '!=', '')
            ->inRandomOrder()
            ->take(12)
            ->get()
            ->filter(fn ($p) => $p->hasImage())
            ->values();
    }
    $bestSelling = \App\Models\Product::where('is_active', true)
        ->with('category')
        ->withSum('orderItems as total_sold', 'quantity')
        ->orderByRaw('COALESCE(total_sold, 0) DESC')
        ->take(12)
        ->get();
    $featuredProducts = \App\Models\Product::where('is_active', true)
        ->where('featured', true)
        ->with('category')
        ->take(12)
        ->get();
    if ($featuredProducts->count() < 12) {
        $extra = \App\Models\Product::where('is_active', true)
            ->whereNotIn('id', $featuredProducts->pluck('id'))
            ->with('category')
            ->inRandomOrder()
            ->take(12 - $featuredProducts->count())
            ->get();
        $featuredProducts = $featuredProducts->merge($extra);
    }
    $recommendedProducts = \App\Models\Product::where('is_active', true)
        ->with('category')
        ->inRandomOrder()
        ->take(12)
        ->get();
    return view('welcome', compact('slides', 'banners', 'bottomBanners', 'opportunityItems', 'bestSelling', 'featuredProducts', 'recommendedProducts'));
});

Route::get('/dashboard', [AccountController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::get('/hesabim', [AccountController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('account.index');

Route::get('/hesabim/siparisler', [AccountController::class, 'orders'])
    ->middleware(['auth', 'verified'])
    ->name('account.orders.index');

Route::get('/hesabim/siparisler/{order}', [AccountController::class, 'orderShow'])
    ->middleware(['auth', 'verified'])
    ->name('account.orders.show');

Route::get('/hesabim/odemeler', [AccountController::class, 'payments'])
    ->middleware(['auth', 'verified'])
    ->name('account.payments.index');

Route::get('/hesabim/adreslerim', [AccountAddressController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('account.addresses.index');

Route::get('/hesabim/adreslerim/yeni', [AccountAddressController::class, 'create'])
    ->middleware(['auth', 'verified'])
    ->name('account.addresses.create');

Route::post('/hesabim/adreslerim', [AccountAddressController::class, 'store'])
    ->middleware(['auth', 'verified'])
    ->name('account.addresses.store');

Route::get('/hesabim/adreslerim/{address}/duzenle', [AccountAddressController::class, 'edit'])
    ->middleware(['auth', 'verified'])
    ->name('account.addresses.edit');

Route::put('/hesabim/adreslerim/{address}', [AccountAddressController::class, 'update'])
    ->middleware(['auth', 'verified'])
    ->name('account.addresses.update');

Route::patch('/hesabim/adreslerim/{address}', [AccountAddressController::class, 'update'])
    ->middleware(['auth', 'verified'])
    ->name('account.addresses.update.patch');

Route::delete('/hesabim/adreslerim/{address}', [AccountAddressController::class, 'destroy'])
    ->middleware(['auth', 'verified'])
    ->name('account.addresses.destroy');

Route::get('/pc-topla', [\App\Http\Controllers\BuilderController::class , 'index'])->name('builder');
Route::get('/api/builder/filter', \App\Http\Controllers\Api\BuilderFilterController::class)->name('api.builder.filter');
Route::get('/api/products/filter', \App\Http\Controllers\Api\CatalogFilterController::class)->name('api.products.filter');
Route::post('/sepet/builder-ekle', [\App\Http\Controllers\CartController::class , 'addFromBuilder'])->name('cart.addFromBuilder');
Route::get('/sepet', [\App\Http\Controllers\CartController::class , 'index'])->name('cart.index');
Route::post('/sepet/kargo', [\App\Http\Controllers\CartController::class , 'updateShipping'])->name('cart.update-shipping');
Route::post('/sepet/adet/{item}', [\App\Http\Controllers\CartController::class , 'updateQuantity'])->name('cart.update-quantity');
Route::post('/sepet/kaldir/{item}', [\App\Http\Controllers\CartController::class , 'removeItem'])->name('cart.remove');
Route::post('/sepet/bosalt', [\App\Http\Controllers\CartController::class , 'emptyCart'])->name('cart.empty');
Route::post('/checkout', [CheckoutController::class, 'store'])
    ->middleware(['auth', 'verified'])
    ->name('checkout.store');
Route::get('/odeme/{order}', [CheckoutController::class, 'cardPaymentShow'])
    ->middleware(['auth', 'verified'])
    ->name('checkout.card.show');
Route::get('/urunler', [\App\Http\Controllers\ProductController::class , 'index'])->name('products.index');
Route::get('/kategori/{slug}', [\App\Http\Controllers\ProductController::class , 'category'])->name('products.category');
Route::get('/urun/{slug}', [\App\Http\Controllers\ProductController::class , 'show'])->name('products.show');
Route::post('/urun/{slug}/degerlendirme', [\App\Http\Controllers\ProductController::class, 'storeReview'])->middleware('throttle:5,1')->name('products.reviews.store');
Route::post('/urun/{slug}/soru', [\App\Http\Controllers\ProductController::class, 'storeQuestion'])->middleware('throttle:5,1')->name('products.questions.store');
Route::get('/karsilastir', [ProductComparisonController::class, 'index'])->name('products.compare.index');
Route::post('/karsilastir/ekle/{product}', [ProductComparisonController::class, 'add'])->name('products.compare.add');
Route::post('/karsilastir/cikar/{product}', [ProductComparisonController::class, 'remove'])->name('products.compare.remove');
Route::post('/karsilastir/temizle', [ProductComparisonController::class, 'clear'])->name('products.compare.clear');

Route::middleware(['auth', \App\Http\Middleware\AdminMiddleware::class])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class , 'index'])->name('dashboard');

    // Site Yönetimi: Site Ayarları, Üst Menü, Slide ve Banner
    Route::get('/site-ayarlar', [SiteSettingsController::class, 'edit'])->name('settings.edit');
    Route::put('/site-ayarlar', [SiteSettingsController::class, 'update'])->name('settings.update');
    Route::get('/footer', [FooterController::class, 'edit'])->name('footer.edit');
    Route::put('/footer', [FooterController::class, 'update'])->name('footer.update');
    Route::resource('top-menu', TopMenuController::class)->except(['show'])->names('top-menu');
    Route::get('/slide-banner', [SlideBannerController::class, 'index'])->name('slide-banner.index');
    Route::get('/slide-banner/slaytlar/yeni', [HomeSlideController::class, 'create'])->name('home-slides.create');
    Route::post('/slide-banner/slaytlar', [HomeSlideController::class, 'store'])->name('home-slides.store');
    Route::get('/slide-banner/slaytlar/{home_slide}/duzenle', [HomeSlideController::class, 'edit'])->name('home-slides.edit');
    Route::put('/slide-banner/slaytlar/{home_slide}', [HomeSlideController::class, 'update'])->name('home-slides.update');
    Route::delete('/slide-banner/slaytlar/{home_slide}', [HomeSlideController::class, 'destroy'])->name('home-slides.destroy');
    Route::get('/slide-banner/bannerlar/yeni', [HomeBannerController::class, 'create'])->name('home-banners.create');
    Route::post('/slide-banner/bannerlar', [HomeBannerController::class, 'store'])->name('home-banners.store');
    Route::get('/slide-banner/bannerlar/{home_banner}/duzenle', [HomeBannerController::class, 'edit'])->name('home-banners.edit');
    Route::put('/slide-banner/bannerlar/{home_banner}', [HomeBannerController::class, 'update'])->name('home-banners.update');
    Route::delete('/slide-banner/bannerlar/{home_banner}', [HomeBannerController::class, 'destroy'])->name('home-banners.destroy');
    Route::get('/slide-banner/alt-bannerlar/yeni', [HomeBottomBannerController::class, 'create'])->name('home-bottom-banners.create');
    Route::post('/slide-banner/alt-bannerlar', [HomeBottomBannerController::class, 'store'])->name('home-bottom-banners.store');
    Route::get('/slide-banner/alt-bannerlar/{home_bottom_banner}/duzenle', [HomeBottomBannerController::class, 'edit'])->name('home-bottom-banners.edit');
    Route::put('/slide-banner/alt-bannerlar/{home_bottom_banner}', [HomeBottomBannerController::class, 'update'])->name('home-bottom-banners.update');
    Route::delete('/slide-banner/alt-bannerlar/{home_bottom_banner}', [HomeBottomBannerController::class, 'destroy'])->name('home-bottom-banners.destroy');

    // PC Toplama Yönetimi
    Route::get('/pc-toplama', [App\Http\Controllers\Admin\BuilderPartController::class, 'index'])->name('builder-parts.index');
    Route::get('/pc-toplama/yeni', [App\Http\Controllers\Admin\BuilderPartController::class, 'create'])->name('builder-parts.create');
    Route::post('/pc-toplama', [App\Http\Controllers\Admin\BuilderPartController::class, 'store'])->name('builder-parts.store');
    Route::get('/pc-toplama/{builder_part}/duzenle', [App\Http\Controllers\Admin\BuilderPartController::class, 'edit'])->name('builder-parts.edit');
    Route::put('/pc-toplama/{builder_part}', [App\Http\Controllers\Admin\BuilderPartController::class, 'update'])->name('builder-parts.update');
    Route::delete('/pc-toplama/{builder_part}', [App\Http\Controllers\Admin\BuilderPartController::class, 'destroy'])->name('builder-parts.destroy');

    // Kategoriler
    Route::delete('/categories/delete-all', [CategoryController::class, 'deleteAll'])->name('categories.deleteAll');
    Route::resource('categories', CategoryController::class);

    // Ürünler
    Route::delete('/products/delete-all', [ProductAdminController::class , 'deleteAll'])->name('products.deleteAll');
    Route::post('/products/{product}/extract-specs-from-description', [ProductAdminController::class, 'extractSpecsFromDescription'])->name('products.extractSpecsFromDescription');
    Route::resource('products', ProductAdminController::class);
    Route::get('/product-reviews', [ProductReviewAdminController::class, 'index'])->name('product-reviews.index');
    Route::patch('/product-reviews/{review}', [ProductReviewAdminController::class, 'update'])->name('product-reviews.update');
    Route::delete('/product-reviews/{review}', [ProductReviewAdminController::class, 'destroy'])->name('product-reviews.destroy');
    Route::get('/product-questions', [ProductQuestionAdminController::class, 'index'])->name('product-questions.index');
    Route::patch('/product-questions/{question}', [ProductQuestionAdminController::class, 'update'])->name('product-questions.update');
    Route::delete('/product-questions/{question}', [ProductQuestionAdminController::class, 'destroy'])->name('product-questions.destroy');

    // Siparişler
    Route::get('/orders', [OrderController::class , 'index'])->name('orders.index');
    Route::get('/orders/{order}', [OrderController::class , 'show'])->name('orders.show');
    Route::patch('/orders/{order}/status', [OrderController::class , 'updateStatus'])->name('orders.status');

    // Müşteriler
    Route::get('/customers', [CustomerController::class, 'index'])->name('customers.index');
    Route::get('/customers/{customer}', [CustomerController::class, 'show'])->name('customers.show');

    // Ödemeler
    Route::get('/payments', [PaymentController::class , 'index'])->name('payments.index');
    Route::get('/payments/{payment}', [PaymentController::class , 'show'])->name('payments.show');
    Route::patch('/payments/{payment}/status', [PaymentController::class , 'updateStatus'])->name('payments.status');

    // Ödeme yöntemleri (banka / sanal POS tanımları)
    Route::resource('payment-options', PaymentOptionController::class)->except(['show'])->names('payment-options');

    // Kargo
    Route::resource('shipping', ShippingController::class)->except(['show'])->names('shipping');

    // Muhasebe
    Route::get('/muhasebe', [AccountingController::class, 'index'])->name('accounting.index');
    Route::get('/muhasebe/gelen-siparisler', [AccountingController::class, 'orders'])->name('accounting.orders');
    Route::get('/muhasebe/kar-zarar', [AccountingController::class, 'profitLoss'])->name('accounting.profit-loss');
    Route::get('/muhasebe/giderler', [AccountingController::class, 'expenses'])->name('accounting.expenses');
    Route::get('/muhasebe/giderler/yeni', [AccountingController::class, 'createExpense'])->name('accounting.expenses.create');
    Route::post('/muhasebe/giderler', [AccountingController::class, 'storeExpense'])->name('accounting.expenses.store');
    Route::get('/muhasebe/giderler/{expense}/duzenle', [AccountingController::class, 'editExpense'])->name('accounting.expenses.edit');
    Route::put('/muhasebe/giderler/{expense}', [AccountingController::class, 'updateExpense'])->name('accounting.expenses.update');
    Route::delete('/muhasebe/giderler/{expense}', [AccountingController::class, 'destroyExpense'])->name('accounting.expenses.destroy');
    Route::get('/muhasebe/alacaklar', [AccountingController::class, 'receivables'])->name('accounting.receivables');
    Route::get('/muhasebe/alacaklar/yeni', [AccountingController::class, 'createReceivable'])->name('accounting.receivables.create');
    Route::post('/muhasebe/alacaklar', [AccountingController::class, 'storeReceivable'])->name('accounting.receivables.store');
    Route::get('/muhasebe/alacaklar/{receivable}/duzenle', [AccountingController::class, 'editReceivable'])->name('accounting.receivables.edit');
    Route::put('/muhasebe/alacaklar/{receivable}', [AccountingController::class, 'updateReceivable'])->name('accounting.receivables.update');
    Route::delete('/muhasebe/alacaklar/{receivable}', [AccountingController::class, 'destroyReceivable'])->name('accounting.receivables.destroy');
    Route::get('/muhasebe/borclar', [AccountingController::class, 'payables'])->name('accounting.payables');
    Route::get('/muhasebe/borclar/yeni', [AccountingController::class, 'createPayable'])->name('accounting.payables.create');
    Route::post('/muhasebe/borclar', [AccountingController::class, 'storePayable'])->name('accounting.payables.store');
    Route::get('/muhasebe/borclar/{payable}/duzenle', [AccountingController::class, 'editPayable'])->name('accounting.payables.edit');
    Route::put('/muhasebe/borclar/{payable}', [AccountingController::class, 'updatePayable'])->name('accounting.payables.update');
    Route::delete('/muhasebe/borclar/{payable}', [AccountingController::class, 'destroyPayable'])->name('accounting.payables.destroy');

    // Yeni XML İthalat Modülü (Multiple Feeds)
    Route::get('/xml-ithalat', [XmlImportController::class , 'index'])->name('xml-import.index');
    Route::get('/xml-ithalat/yeni', [XmlImportController::class , 'create'])->name('xml-import.create');
    Route::post('/xml-ithalat/kaydet', [XmlImportController::class , 'store'])->name('xml-import.store');
    Route::get('/xml-ithalat/{feed}/duzenle', [XmlImportController::class , 'edit'])->name('xml-import.edit');
    Route::put('/xml-ithalat/{feed}/guncelle', [XmlImportController::class , 'update'])->name('xml-import.update');
    Route::delete('/xml-ithalat/{feed}/sil', [XmlImportController::class , 'destroy'])->name('xml-import.destroy');
    Route::get('/xml-ithalat/{feed}/analiz', [XmlImportController::class , 'analyze'])->name('xml-import.analyze');
    Route::post('/xml-ithalat/{feed}/indir', [XmlImportController::class , 'download'])->name('xml-import.download');
    Route::post('/xml-ithalat/{feed}/aktar', [XmlImportController::class , 'startImport'])->name('xml-import.start-import');
    Route::get('/xml-ithalat/{feed}/kategoriler', [XmlImportController::class , 'getCategories'])->name('xml-import.categories');
    Route::post('/xml-ithalat/{feed}/aktar/parca', [XmlImportController::class , 'processChunk'])->name('xml-import.process-chunk');
    Route::post('/xml-ithalat/{feed}/aktar/tamamlandi', [XmlImportController::class , 'logImportCompleted'])->name('xml-import.log-completed');

    // Döviz Kurları
    Route::get('/kurlar', [App\Http\Controllers\Admin\ExchangeRateController::class , 'index'])->name('exchange-rates.index');
    Route::put('/kurlar', [App\Http\Controllers\Admin\ExchangeRateController::class , 'update'])->name('exchange-rates.update');
    Route::get('/kurlar/senkronize', [App\Http\Controllers\Admin\ExchangeRateController::class , 'syncTcmb'])->name('exchange-rates.sync');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class , 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class , 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class , 'destroy'])->name('profile.destroy');
});

Route::middleware('guest')->group(function () {
    Route::get('/auth/{provider}', [SocialAuthController::class, 'redirectToProvider'])
        ->whereIn('provider', ['google', 'facebook', 'github', 'twitter'])
        ->name('social.redirect');

    Route::get('/auth/{provider}/callback', [SocialAuthController::class, 'handleCallback'])
        ->whereIn('provider', ['google', 'facebook', 'github', 'twitter'])
        ->name('social.callback');
});

require __DIR__ . '/auth.php';
