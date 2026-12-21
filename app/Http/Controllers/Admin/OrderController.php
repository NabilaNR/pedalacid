<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q'));
        $status = in_array($request->query('status'), Order::STATUSES, true) ? $request->query('status') : null;

        $orders = Order::withCount('items')->latest()
            ->when($status, fn ($b) => $b->where('status', $status))
            ->when($q !== '', fn ($b) => $b->where(fn ($w) => $w
                ->whereRaw('LOWER(number) LIKE ?', ['%'.mb_strtolower($q).'%'])
                ->orWhereRaw('LOWER(email) LIKE ?', ['%'.mb_strtolower($q).'%'])
                ->orWhereRaw('LOWER(name) LIKE ?', ['%'.mb_strtolower($q).'%'])))
            ->paginate(20)->withQueryString();

        $counts = Order::selectRaw('status, COUNT(*) as n')->groupBy('status')->pluck('n', 'status');

        return view('admin.orders.index', compact('orders', 'q', 'status', 'counts'));
    }

    public function show(Order $order): View
    {
        return view('admin.orders.show', ['order' => $order->load('items.product', 'user')]);
    }

    public function update(Request $request, Order $order): RedirectResponse
    {
        $data = $request->validate(['status' => ['required', Rule::in(Order::STATUSES)]]);
        $order->update($data);

        return back()->with('ok', "Order {$order->number} marked as {$data['status']}.");
    }
}
