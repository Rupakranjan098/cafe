<?php

namespace App\Http\Controllers;

use App\Models\CafeSetting;
use App\Models\Category;
use App\Models\ContactMessage;
use App\Models\Event;
use App\Models\Gallery;
use App\Models\NewsletterSubscriber;
use App\Models\Offer;
use App\Models\OpeningHour;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;

class FrontendController extends Controller
{
    public function home()
    {
        $signatureCategory = Category::where('slug', 'signature-drinks')->first();
        $signatureDrinks = Product::where('is_available', true)
            ->when($signatureCategory, function ($query) use ($signatureCategory) {
                return $query->where('category_id', $signatureCategory->id);
            })
            ->take(6)
            ->get();

        if ($signatureDrinks->count() < 6) {
            $extra = Product::where('is_available', true)
                ->whereNotIn('id', $signatureDrinks->pluck('id'))
                ->take(6 - $signatureDrinks->count())
                ->get();
            $signatureDrinks = $signatureDrinks->merge($extra);
        }

        $categories = Category::where('is_active', true)->orderBy('sort_order')->take(6)->get();
        $bestsellers = Product::where('is_available', true)->where('is_bestseller', true)->take(4)->get();
        $featured = Product::where('is_available', true)->where('is_featured', true)->take(6)->get();
        $offers = Offer::where('is_active', true)->take(3)->get();
        $galleries = Gallery::where('is_featured', true)->orderBy('sort_order')->take(6)->get();
        $reviews = Review::where('is_approved', true)->with('user')->latest()->take(4)->get();
        $openingHours = OpeningHour::all();

        return view('frontend.home', compact(
            'signatureDrinks',
            'categories',
            'bestsellers',
            'featured',
            'offers',
            'galleries',
            'reviews',
            'openingHours'
        ));
    }

    public function about()
    {
        $openingHours = OpeningHour::all();
        $team = [
            [
                'name' => 'Alexander Brewmaster',
                'role' => 'Master Roaster & Founder',
                'image' => 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=400&q=80',
                'bio' => 'Over 15 years sourcing single-origin lots across Latin America and East Africa.'
            ],
            [
                'name' => 'Sophia Barista',
                'role' => 'Head of Coffee & Latte Art Champion',
                'image' => 'https://images.unsplash.com/photo-1580489944761-15a19d654956?auto=format&fit=crop&w=400&q=80',
                'bio' => 'National Latte Art Champion dedicated to milk texture alchemy and sensory training.'
            ],
            [
                'name' => 'Jean-Luc Moreau',
                'role' => 'Executive Pastry Chef',
                'image' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=400&q=80',
                'bio' => 'Parisian-trained artisan baker crafting 72-layer laminated croissants every dawn.'
            ],
        ];

        return view('frontend.about', compact('openingHours', 'team'));
    }

    public function menu(Request $request)
    {
        $categories = Category::where('is_active', true)->orderBy('sort_order')->get();
        
        $query = Product::where('is_available', true)->with('category');

        if ($request->filled('category')) {
            $catSlug = $request->category;
            $query->whereHas('category', function ($q) use ($catSlug) {
                $q->where('slug', $catSlug);
            });
        }

        if ($request->filled('search')) {
            $term = $request->search;
            $query->where(function ($q) use ($term) {
                $q->where('name', 'like', "%{$term}%")
                  ->orWhere('description', 'like', "%{$term}%")
                  ->orWhere('short_description', 'like', "%{$term}%");
            });
        }

        if ($request->filled('type') && in_array($request->type, ['veg', 'non-veg'])) {
            $query->where('type', $request->type);
        }

        if ($request->filled('sort')) {
            switch ($request->sort) {
                case 'price_low':
                    $query->orderBy('price', 'asc');
                    break;
                case 'price_high':
                    $query->orderBy('price', 'desc');
                    break;
                case 'rating':
                    $query->orderBy('rating', 'desc');
                    break;
                case 'popular':
                default:
                    $query->orderBy('is_bestseller', 'desc')->latest();
                    break;
            }
        } else {
            $query->orderBy('is_bestseller', 'desc')->latest();
        }

        $products = $query->paginate(9)->withQueryString();

        return view('frontend.menu', compact('categories', 'products'));
    }

    public function productDetails($slug)
    {
        $product = Product::where('slug', $slug)
            ->with(['category', 'images', 'reviews.user'])
            ->firstOrFail();

        $relatedProducts = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->where('is_available', true)
            ->take(4)
            ->get();

        return view('frontend.product-details', compact('product', 'relatedProducts'));
    }

    public function gallery(Request $request)
    {
        $query = Gallery::query();

        if ($request->filled('category') && $request->category !== 'all') {
            $query->where('category', $request->category);
        }

        $galleries = $query->orderBy('sort_order')->latest()->paginate(12)->withQueryString();

        return view('frontend.gallery', compact('galleries'));
    }

    public function offers()
    {
        $offers = Offer::where('is_active', true)->latest()->get();
        $coupons = \App\Models\Coupon::where('is_active', true)->get();

        return view('frontend.offers', compact('offers', 'coupons'));
    }

    public function events()
    {
        $events = Event::where('is_active', true)->orderBy('event_date', 'asc')->get();
        return view('frontend.events', compact('events'));
    }

    public function reviews()
    {
        $reviews = Review::where('is_approved', true)->with(['user', 'product'])->latest()->paginate(10);
        $averageRating = Review::where('is_approved', true)->avg('rating') ?? 4.9;
        $totalReviews = Review::where('is_approved', true)->count();

        return view('frontend.reviews', compact('reviews', 'averageRating', 'totalReviews'));
    }

    public function contact()
    {
        $openingHours = OpeningHour::all();
        return view('frontend.contact', compact('openingHours'));
    }

    public function contactSubmit(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'subject' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:2000'],
        ]);

        ContactMessage::create($validated);

        return back()->with('success', 'Thank you! Your message has been sent to our barista team.');
    }

    public function subscribeNewsletter(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        NewsletterSubscriber::updateOrCreate(
            ['email' => strtolower(trim($request->email))],
            ['is_active' => true]
        );

        if ($request->wantsJson()) {
            return response()->json(['status' => 'success', 'message' => 'Subscribed! Check your inbox for your 20% discount code.']);
        }

        return back()->with('success', 'Welcome to our coffee club! 20% off coupon code sent.');
    }

    public function faq()
    {
        return view('frontend.faq');
    }

    public function privacy()
    {
        return view('frontend.privacy');
    }

    public function terms()
    {
        return view('frontend.terms');
    }
}
