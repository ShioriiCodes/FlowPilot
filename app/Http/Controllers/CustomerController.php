<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Http\Requests\StoreCustomerRequest;
use App\Http\Requests\UpdateCustomerRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class CustomerController extends Controller
{
    /**
     * Display a listing of customers.
     */
    public function index(): View
    {
        $businessId = Auth::user()->getBusinessId();
        $customers = Customer::where('business_id', $businessId)
            ->orderBy('name')
            ->paginate(15);

        return view('customers.index', compact('customers'));
    }

    /**
     * Show the form for creating a new customer.
     */
    public function create(): View
    {
        return view('customers.create');
    }

    /**
     * Store a newly created customer.
     */
    public function store(StoreCustomerRequest $request): RedirectResponse
    {
        Customer::create([
            'business_id' => Auth::user()->getBusinessId(),
            'user_id' => Auth::id(),
            'name' => $request->validated('name'),
            'email' => $request->validated('email'),
            'phone' => $request->validated('phone'),
            'notes' => $request->validated('notes'),
        ]);

        return redirect()->route('customers.index')
            ->with('success', __('Customer created successfully.'));
    }

    /**
     * Show the form for editing the specified customer.
     */
    public function edit(Customer $customer): View|RedirectResponse
    {
        if ($customer->business_id !== Auth::user()->getBusinessId()) {
            abort(403);
        }

        return view('customers.edit', compact('customer'));
    }

    /**
     * Update the specified customer.
     */
    public function update(UpdateCustomerRequest $request, Customer $customer): RedirectResponse
    {
        if ($customer->business_id !== Auth::user()->getBusinessId()) {
            abort(403);
        }

        $customer->update($request->validated());

        return redirect()->route('customers.index')
            ->with('success', __('Customer updated successfully.'));
    }

    /**
     * Remove the specified customer.
     */
    public function destroy(Customer $customer): RedirectResponse
    {
        if ($customer->business_id !== Auth::user()->getBusinessId()) {
            abort(403);
        }

        $customer->delete();

        return redirect()->route('customers.index')
            ->with('success', __('Customer deleted successfully.'));
    }
}
