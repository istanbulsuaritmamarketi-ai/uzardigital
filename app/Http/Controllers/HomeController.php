<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Category;
use App\Models\Faq;
use App\Models\Post;
use App\Models\Product;
use App\Models\Project;
use App\Models\Setting;
use App\Models\Testimonial;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $siteMode = config('app.site_mode', 'service');

        $siteMatrix = config('site_matrix.sites', [
            [
                'name' => 'İstanbul Su Arıtma Marketi',
                'domain' => 'istanbulsuaritmamarketi.com',
                'type' => 'E-Ticaret & Yerel Servis',
                'server' => 'Cenuta cPanel 1',
                'status' => 'Canlıda (Aktif)',
                'badge' => 'bg-emerald-100 text-emerald-800',
            ],
            [
                'name' => 'Onur İnşaat Mimarlık',
                'domain' => 'onurinsaat.com.tr',
                'type' => 'Kurumsal & Danışmanlık',
                'server' => 'Cenuta cPanel 2',
                'status' => 'Geliştirme Aşamasında',
                'badge' => 'bg-blue-100 text-blue-800',
            ],
            [
                'name' => 'İTÜ Petek',
                'domain' => 'itupetek.com',
                'type' => 'Mobil App & API',
                'server' => 'Cenuta cPanel 2',
                'status' => 'Aktif Geliştirme',
                'badge' => 'bg-purple-100 text-purple-800',
            ],
            [
                'name' => 'Esenyurt Çiçekçisi',
                'domain' => 'esenyurtcicekcisi.com',
                'type' => 'E-Ticaret Vitrini',
                'server' => 'Cenuta cPanel 1',
                'status' => 'Hazırlık Aşamasında',
                'badge' => 'bg-amber-100 text-amber-800',
            ],
            [
                'name' => 'Reform İnşaat',
                'domain' => 'reforminsaat.com',
                'type' => 'Kurumsal Portföy',
                'server' => 'Cenuta cPanel 2',
                'status' => 'Hazırlık Aşamasında',
                'badge' => 'bg-blue-100 text-blue-800',
            ],
            [
                'name' => 'Yiğit Dijital Ajans',
                'domain' => 'yigitdijital.com',
                'type' => 'Danışmanlık & Web Servisleri',
                'server' => 'Cenuta cPanel 2',
                'status' => 'Planlama',
                'badge' => 'bg-slate-100 text-slate-800',
            ],
        ]);

        $categories = Category::where('is_active', true)->orderBy('sort_order')->get();

        $productQuery = Product::where('is_active', true)->latest();
        if ($request->filled('search')) {
            $productQuery->where('name', 'like', '%'.$request->search.'%')
                ->orWhere('short_description', 'like', '%'.$request->search.'%');
        }
        $featuredProducts = $productQuery->take(12)->get();

        $settings = Setting::all()->pluck('value', 'key');
        $topDealIds = array_values(array_filter([
            $settings['top_deal_1'] ?? null,
            $settings['top_deal_2'] ?? null,
            $settings['top_deal_3'] ?? null,
            $settings['top_deal_4'] ?? null,
        ]));

        if (! empty($topDealIds)) {
            $topDealProducts = Product::whereIn('id', $topDealIds)
                ->where('is_active', true)
                ->get()
                ->sortBy(function ($product) use ($topDealIds) {
                    return array_search($product->id, $topDealIds);
                })
                ->values();
        } else {
            $topDealProducts = Product::where('is_active', true)->take(4)->get();
        }

        $banners = Banner::where('is_active', true)->orderBy('order')->get();
        $faqs = Faq::where('is_active', true)->orderBy('sort_order')->get();

        $homeCat1Id = $settings['home_cat_1'] ?? null;
        $homeCat2Id = $settings['home_cat_2'] ?? null;

        $homeCat1 = $homeCat1Id ? Category::find($homeCat1Id) : $categories->first();
        $homeCat2 = $homeCat2Id ? Category::find($homeCat2Id) : $categories->skip(1)->first();

        $featuredProjects = Project::where('is_active', true)->where('is_featured', true)->orderBy('sort_order')->take(9)->get();
        $latestPosts = Post::where('is_published', true)->latest()->take(3)->get();
        $testimonials = Testimonial::where('is_active', true)->take(3)->get();

        return view('welcome', compact('categories', 'homeCat1', 'homeCat2', 'featuredProducts', 'topDealProducts', 'banners', 'faqs', 'featuredProjects', 'latestPosts', 'testimonials', 'siteMatrix', 'siteMode'));
    }
}
