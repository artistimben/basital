<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Product;
use App\Models\Category;
use App\Models\ProductReview;
use App\Models\ProductQuestion;
use App\Models\Setting;
use App\Models\OrderItem;
use App\Models\PaymentOption;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Schema;

class ProductController extends Controller
{
    private function botGuard(Request $request, string $key, string $activeTab)
    {
        // Honeypot: bot gizli alanı doldurursa engelle.
        if (trim((string) $request->input('website', '')) !== '') {
            return back()
                ->with('error', 'İşlem doğrulanamadı.')
                ->with('active_tab', $activeTab);
        }

        // Form çok hızlı submit edildiyse bot olasılığı.
        $formTs = (int) $request->input('form_ts', 0);
        if ($formTs > 0) {
            $delta = now()->timestamp - $formTs;
            if ($delta < 2 || $delta > 7200) {
                return back()
                    ->with('error', 'İşlem doğrulanamadı. Lütfen formu tekrar gönderin.')
                    ->with('active_tab', $activeTab);
            }
        }

        // Basit rate limit (IP + kullanıcı).
        $limiterKey = $key . '|' . $request->ip() . '|' . (auth()->id() ?? 'guest');
        if (RateLimiter::tooManyAttempts($limiterKey, 5)) {
            $seconds = RateLimiter::availableIn($limiterKey);
            return back()
                ->with('error', "Çok sık gönderim tespit edildi. {$seconds} saniye sonra tekrar deneyin.")
                ->with('active_tab', $activeTab);
        }
        RateLimiter::hit($limiterKey, 60);

        return null;
    }

    // Tüm ürünler: Filtreler ve ürün listesi Alpine.js ile API'den yüklenir (products.category ile aynı filtre yapısı).
    public function index(Request $request)
    {
        return view('products.index');
    }

    // Ürün detay sayfası
    public function show(string $slug)
    {
        $product = Product::where('slug', $slug)
            ->where('is_active', true)
            ->with(['category', 'specs', 'approvedReviews' => function ($q) {
                $q->latest()->take(12);
            }, 'approvedQuestions' => function ($q) {
                $q->latest()->take(20);
            }])
            ->firstOrFail();

        // İlgili ürünler (aynı kategoriden)
        $related = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->where('is_active', true)
            ->take(4)
            ->get();

        $reviewsEnabled = (bool) Setting::get('product_reviews_enabled', true);
        $comparisonEnabled = (bool) Setting::get('product_comparison_enabled', true);

        $reviewStats = ProductReview::query()
            ->where('product_id', $product->id)
            ->where('is_approved', true)
            ->selectRaw('COUNT(*) as total_reviews, ROUND(AVG(rating), 1) as avg_rating')
            ->first();

        $questionCount = ProductQuestion::query()
            ->where('product_id', $product->id)
            ->where('is_approved', true)
            ->count();

        $comparedIds = collect(session('product_compare_ids', []))->map(fn ($id) => (int) $id)->all();
        $hasInstallmentColumn = Schema::hasColumn('payment_options', 'installment_options');
        $cardInstallments = PaymentOption::query()
            ->where('is_active', true)
            ->where('type', 'virtual_pos')
            ->orderBy('sort_order')
            ->orderBy('title')
            ->get($hasInstallmentColumn
                ? ['title', 'pos_provider', 'installment_options']
                : ['title', 'pos_provider']);

        if (! $hasInstallmentColumn) {
            $cardInstallments->each(function ($option) {
                $option->installment_options = [];
            });
        }

        return view('products.show', compact(
            'product',
            'related',
            'reviewsEnabled',
            'comparisonEnabled',
            'reviewStats',
            'questionCount',
            'comparedIds',
            'cardInstallments'
        ));
    }

    public function storeReview(Request $request, string $slug)
    {
        if ($guard = $this->botGuard($request, 'product-review', 'reviews')) {
            return $guard;
        }

        $enabled = (bool) Setting::get('product_reviews_enabled', true);
        if (! $enabled) {
            return back()
                ->with('error', 'Ürün değerlendirme sistemi şu an kapalı.')
                ->with('active_tab', 'reviews');
        }

        $product = Product::where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        $validator = Validator::make($request->all(), [
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string|min:10|max:2000',
            'name' => 'nullable|string|max:120',
            'email' => 'nullable|email|max:180',
        ], [
            'rating.required' => 'Puan seçmelisiniz.',
            'comment.required' => 'Yorum alanı boş bırakılamaz.',
            'comment.min' => 'Yorum en az 10 karakter olmalı.',
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput()
                ->with('active_tab', 'reviews');
        }

        // Satın alma kontrolü: ürünü sipariş etmiş (iptal edilmemiş) kullanıcılar yorum yapabilir.
        if (!auth()->check()) {
            return back()
                ->with('error', 'Değerlendirme için giriş yapmalısınız.')
                ->with('active_tab', 'reviews');
        }

        $hasPurchased = OrderItem::query()
            ->where('product_id', $product->id)
            ->whereHas('order', function ($q) {
                $q->where('user_id', auth()->id())
                    ->where('status', '!=', 'cancelled');
            })
            ->exists();

        if (! $hasPurchased) {
            return back()
                ->with('error', 'Bu ürüne değerlendirme yazamazsınız. Önce ürünü satın almış olmalısınız.')
                ->with('active_tab', 'reviews');
        }

        $autoApprove = (bool) Setting::get('product_review_auto_approve', false);

        // Aynı kullanıcı aynı ürün için tekrar gönderirse kaydı güncelleyelim.
        $review = ProductReview::query()
            ->firstOrNew([
                'product_id' => $product->id,
                'user_id' => auth()->id(),
            ]);

        $review->rating = (int) $request->input('rating');
        $review->name = auth()->user()->name;
        $review->email = auth()->user()->email;
        $review->comment = trim((string) $request->input('comment'));
        $review->is_approved = $autoApprove;
        $review->approved_at = $autoApprove ? now() : null;
        $review->save();

        if ($review->is_approved) {
            return back()
                ->with('success', 'Değerlendirmeniz eklendi.')
                ->with('active_tab', 'reviews');
        }

        return back()
            ->with('success', 'Değerlendirmeniz alındı. Moderasyon sonrası yayınlanacaktır.')
            ->with('active_tab', 'reviews');
    }

    public function storeQuestion(Request $request, string $slug)
    {
        if ($guard = $this->botGuard($request, 'product-question', 'qa')) {
            return $guard;
        }

        $product = Product::where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        if (! auth()->check()) {
            return back()
                ->with('error', 'Soru sormak için giriş yapmalısınız.')
                ->with('active_tab', 'qa');
        }

        $validator = Validator::make($request->all(), [
            'question' => 'required|string|min:8|max:2000',
        ], [
            'question.required' => 'Soru alanı boş bırakılamaz.',
            'question.min' => 'Soru en az 8 karakter olmalı.',
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput()
                ->with('active_tab', 'qa');
        }

        ProductQuestion::create([
            'product_id' => $product->id,
            'user_id' => auth()->id(),
            'name' => auth()->user()->name,
            'email' => auth()->user()->email,
            'question' => trim((string) $request->input('question')),
            'status' => 'pending',
            'is_approved' => false,
        ]);

        return back()
            ->with('success', 'Sorunuz alındı. Admin onayından sonra yayınlanacaktır.')
            ->with('active_tab', 'qa');
    }

    /**
     * Kategori sayfası: Tek view; ürünler ve filtreler Alpine.js ile API'den yüklenir (faceted filtering).
     */
    public function category(Request $request, string $slug)
    {
        $category = Category::where('slug', $slug)
            ->with(['children' => fn ($q) => $q->orderBy('sort_order')->orderBy('name')])
            ->firstOrFail();

        return view('products.category', compact('category'));
    }
}
