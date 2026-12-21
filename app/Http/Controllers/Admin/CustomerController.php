<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CustomerController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q'));
        $customers = User::query()
            ->withCount('orders')
            ->withSum(['orders as spent' => fn ($o) => $o->where('status', '!=', 'Cancelled')], 'total')
            ->when($q !== '', fn ($b) => $b->where(fn ($w) => $w
                ->whereRaw('LOWER(name) LIKE ?', ['%'.mb_strtolower($q).'%'])
                ->orWhereRaw('LOWER(email) LIKE ?', ['%'.mb_strtolower($q).'%'])))
            ->latest()->paginate(25)->withQueryString();

        return view('admin.customers.index', compact('customers', 'q'));
    }

    public function show(User $customer): View
    {
        return view('admin.customers.show', [
            'customer' => $customer,
            'orders' => $customer->orders()->withCount('items')->get(),
            'wishlist' => $customer->wishlist()->get(),
        ]);
    }
}
