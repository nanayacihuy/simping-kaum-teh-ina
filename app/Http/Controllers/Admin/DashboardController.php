<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use App\Models\Message;
use App\Models\Order;
use App\Models\Post;
use App\Models\Product;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $isAdmin = $request->user()->isAdmin();

        // Data disiapkan per role: Admin menerima ringkasan pemesanan, Editor menerima ringkasan konten.
        $roleData = $isAdmin ? [
            'orderStats' => [
                'new' => Order::where('status', 'baru')->count(),
                'today' => Order::whereDate('ordered_at', today())->count(),
                'monthRevenue' => (float) Order::counted()->whereBetween('ordered_at', [now()->startOfMonth(), now()->endOfMonth()])->sum('total'),
                'unpaid' => Order::where('payment_status', 'belum_dibayar')->where('status', '!=', 'dibatalkan')->count(),
            ],
            'recentOrders' => Order::latest('ordered_at')->latest('id')->take(5)->get(),
        ] : [
            'contentStats' => [
                'publishedPosts' => Post::published()->count(),
                'draftPosts' => Post::where('status', 'draft')->count(),
                'galleries' => Gallery::count(),
            ],
        ];

        return view('admin.dashboard', $roleData + [
            'stats' => [
                'products' => Product::count(),
                'activeProducts' => Product::active()->count(),
                'unpriced' => Product::whereNull('price')->count(),
                'reviews' => Message::count(),
                'unreadReviews' => Message::where('is_read', false)->count(),
            ],
            'recentReviews' => Message::latest()->take(5)->get(),
        ]);
    }
}
