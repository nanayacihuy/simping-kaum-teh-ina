<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use App\Models\Message;
use App\Models\Order;
use App\Models\Post;
use App\Models\Product;
use Illuminate\Http\Request;

/** Dashboard. Isi data berbeda untuk Admin dan Editor. */
class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        // Data yang dilihat Admin maupun Editor
        $viewData = [
            'stats' => [
                'products' => Product::count(),
                'activeProducts' => Product::active()->count(),
                'unpriced' => Product::whereNull('price')->count(),
                'reviews' => Message::count(),
                'unreadReviews' => Message::where('is_read', false)->count(),
            ],
            'recentReviews' => Message::latest()->take(5)->get(),
        ];

        if ($request->user()->isAdmin()) {
            // Tambahan untuk Admin: ringkasan pemesanan
            $monthRevenue = Order::counted()
                ->whereBetween('ordered_at', [now()->startOfMonth(), now()->endOfMonth()])
                ->sum('total');

            $viewData['orderStats'] = [
                'new' => Order::where('status', 'baru')->count(),
                'today' => Order::whereDate('ordered_at', today())->count(),
                'monthRevenue' => (float) $monthRevenue,
                'unpaid' => Order::where('payment_status', 'belum_dibayar')->where('status', '!=', 'dibatalkan')->count(),
            ];
            $viewData['recentOrders'] = Order::latest('ordered_at')->latest('id')->take(5)->get();
        } else {
            // Tambahan untuk Editor: ringkasan konten
            $viewData['contentStats'] = [
                'publishedPosts' => Post::published()->count(),
                'draftPosts' => Post::where('status', 'draft')->count(),
                'galleries' => Gallery::count(),
            ];
        }

        return view('admin.dashboard', $viewData);
    }
}
