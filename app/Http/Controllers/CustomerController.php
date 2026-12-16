<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Customer;
use App\Models\User;
use Illuminate\Validation\Rule;

class CustomerController extends Controller
{
   public function index(Request $request)
    {
        $search = $request->input('search');

        $customers = Customer::query()
            ->with('user')
            ->withCount(['bookings', 'orders'])
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('customer_code', 'like', "%{$search}%")
                        ->orWhere('name', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('identity_number', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('customers.index', compact('customers', 'search'));
    }

    public function create()
    {
        $users = User::where('role', 'customer')
            ->doesntHave('customer')
            ->orderBy('name')
            ->get();

        $nextCode = 'CST-' . str_pad((Customer::max('id') ?? 0) + 1, 3, '0', STR_PAD_LEFT);

        return view('customers.create', compact('users', 'nextCode'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => ['nullable', 'exists:users,id', 'unique:customers,user_id'],
            'customer_code' => ['required', 'string', 'max:50', 'unique:customers,customer_code'],
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['required', 'string'],
            'identity_number' => ['required', 'string', 'max:100'],
        ]);

        Customer::create($validated);

        return redirect()
            ->route('customers.index')
            ->with('success', 'Data pelanggan berhasil ditambahkan.');
    }

    public function show(Customer $customer)
    {
        $customer->load([
            'user',
            'bookings' => fn ($q) => $q->latest(),
            'orders' => fn ($q) => $q->latest(),
        ]);

        return view('customers.show', compact('customer'));
    }

    public function edit(Customer $customer)
    {
        $users = User::where('role', 'customer')
            ->where(function ($q) use ($customer) {
                $q->doesntHave('customer')
                    ->orWhere('id', $customer->user_id);
            })
            ->orderBy('name')
            ->get();

        return view('customers.edit', compact('customer', 'users'));
    }

    public function update(Request $request, Customer $customer)
    {
        $validated = $request->validate([
            'user_id' => [
                'nullable',
                'exists:users,id',
                Rule::unique('customers', 'user_id')->ignore($customer->id),
            ],
            'customer_code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('customers', 'customer_code')->ignore($customer->id),
            ],
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['required', 'string'],
            'identity_number' => ['required', 'string', 'max:100'],
        ]);

        $customer->update($validated);

        return redirect()
            ->route('customers.index')
            ->with('success', 'Data pelanggan berhasil diperbarui.');
    }

    public function destroy(Customer $customer)
    {
        $hasBookings = $customer->bookings()->exists();
        $hasOrders = $customer->orders()->exists();

        if ($hasBookings || $hasOrders) {
            return redirect()
                ->route('customers.index')
                ->with('error', 'Pelanggan tidak dapat dihapus karena memiliki riwayat booking atau transaksi.');
        }

        $customer->delete();

        return redirect()
            ->route('customers.index')
            ->with('success', 'Data pelanggan berhasil dihapus.');
    } 
}
