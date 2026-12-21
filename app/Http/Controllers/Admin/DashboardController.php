<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NewsletterSubscriber;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $paid = Order::where('status', '!=', 'Cancelled');

        return view('admin.dashboard', [
            'revenue' => (int) (clone $paid)->sum('total'),
            'revenue30' => (int) (clone $paid)->where('created_at', '>=', now()->subDays(30))->sum('total'),
            'orderCount' => Order::count(),
            'openOrders' => Order::where('status', 'Processing')->count(),
            'customers' => User::where('is_admin', false)->count(),
            'subscribers' => NewsletterSubscriber::count(),
            'topProducts' => OrderItem::query()
                ->join('orders', 'orders.id', '=', 'order_items.order_id')
                ->where('orders.status', '!=', 'Cancelled')
                ->select('order_items.product_name', DB::raw('SUM(order_items.quantity) as qty'), DB::raw('SUM(order_items.quantity * order_items.unit_price) as sales'))
                ->groupBy('order_items.product_name')
                ->orderByDesc('qty')->limit(5)->get(),
            'recent' => Order::with('items')->latest()->limit(6)->get(),
        ]);
    }
}
