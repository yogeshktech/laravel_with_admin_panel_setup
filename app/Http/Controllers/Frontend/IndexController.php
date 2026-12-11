<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Brands;
use App\Models\Category;
use App\Models\Product;
use App\Models\ContactMessage;
use App\Models\Page;
use App\Models\Setting;
use App\Support\Catalog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class IndexController extends Controller
{
    public function index()
    {
        $cardRelations = ['brand:id,brandname', 'category:id,categoryname'];

        // Hot Deals: sabse zyada discount wale
        $hotDeals = Product::active()->with($cardRelations)
            ->whereColumn('sale_price', '<', 'mrp')
            ->orderByDesc('discount_off_percentage')
            ->limit(10)
            ->get();

        // Category-wise tabs: top 5 main categories, har ek ke 8 products
        $categoryTabs = Catalog::menuCategories(5)->map(function ($category) use ($cardRelations) {
            $category->tab_products = Product::active()->with($cardRelations)
                ->whereIn('category_id', Category::withDescendantIds([$category->id]))
                ->latest('id')
                ->limit(8)
                ->get();

            return $category;
        });

        $newArrivals = Product::active()->with($cardRelations)->latest('id')->limit(10)->get();

        return view('frontend.index', [
            'sliders' => \App\Models\Slider::where('status', 1)->latest()->get(),
            'categoryTiles' => Catalog::categoryTiles(12),
            'brands' => Catalog::topBrands(18),
            'hotDeals' => $hotDeals,
            'categoryTabs' => $categoryTabs,
            'newArrivals' => $newArrivals,
            'stats' => [
                'products' => Product::active()->count(),
                'brands' => Brands::whereHas('products', fn ($q) => $q->where('status', 1))->count(),
                'categories' => count(Catalog::categoryTotals()),
            ],
        ]);
    }

    public function Aboutus()
    {
        return $this->renderPage('about-us');
    }

    public function PrivacyPolicy()
    {
        return $this->renderPage('privacy-policy');
    }

    public function TermsConditions()
    {
        return $this->renderPage('terms-conditions');
    }

    // Admin ke banaye baaki pages: /page/shipping-policy
    public function showPage($slug)
    {
        return $this->renderPage($slug);
    }

    private function renderPage($slug)
    {
        $page = Page::where('slug', $slug)->where('status', 1)->firstOrFail();

        return view('frontend.page', compact('page'));
    }

    public function Contactus()
    {
        return view('frontend.contact');
    }

    public function ContactSubmit(Request $request)
    {
        // Honeypot: bots ye chhupa field bhar dete hain, insaan nahi
        if ($request->filled('website')) {
            return redirect()->route('contact')->with('success', 'Thank you! Hum jaldi aapse contact karenge.');
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'regex:/^[0-9+\-\s]{10,15}$/'],
            'subject' => ['nullable', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:5000'],
        ], ['phone.regex' => 'Sahi phone number daalein.']);

        $msg = ContactMessage::create($data + [
            'user_id' => $request->user()?->id,
            'ip' => $request->ip(),
        ]);

        // Admin ko email (agar Settings me notify email dala hai aur mail configure hai)
        $to = Setting::get('contact_notify_email');
        if ($to) {
            try {
                Mail::raw(
                    "New enquiry from {$msg->name}\nEmail: {$msg->email}\nPhone: {$msg->phone}\nSubject: {$msg->subject}\n\n{$msg->message}",
                    fn ($m) => $m->to($to)->replyTo($msg->email, $msg->name)->subject('New enquiry: ' . ($msg->subject ?: $msg->name))
                );
            } catch (\Throwable $e) {
                report($e); // mail fail ho to bhi message DB me save hai
            }
        }

        return redirect()->route('contact')->with('success', 'Thank you! Aapka message mil gaya, hum jaldi contact karenge.');
    }
}
