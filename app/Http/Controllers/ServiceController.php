<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Http\Requests\StoreServiceRequest;
use App\Http\Requests\UpdateServiceRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ServiceController extends Controller
{
    /**
     * Display a listing of services.
     */
    public function index(): View
    {
        $businessId = auth()->user()->getBusinessId();
        $services = Service::where('business_id', $businessId)
            ->orderBy('name')
            ->paginate(15);

        return view('services.index', compact('services'));
    }

    /**
     * Show the form for creating a new service.
     */
    public function create(): View
    {
        return view('services.create');
    }

    /**
     * Store a newly created service.
     */
    public function store(StoreServiceRequest $request): RedirectResponse
    {
        Service::create([
            'business_id' => auth()->user()->getBusinessId(),
            'user_id' => auth()->id(),
            'name' => $request->validated('name'),
            'price' => $request->validated('price'),
            'duration_minutes' => $request->validated('duration_minutes'),
            'description' => $request->validated('description'),
        ]);

        return redirect()->route('services.index')
            ->with('success', __('Service created successfully.'));
    }

    /**
     * Show the form for editing the specified service.
     */
    public function edit(Service $service): View|RedirectResponse
    {
        if ($service->business_id !== auth()->user()->getBusinessId()) {
            abort(403);
        }

        return view('services.edit', compact('service'));
    }

    /**
     * Update the specified service.
     */
    public function update(UpdateServiceRequest $request, Service $service): RedirectResponse
    {
        if ($service->business_id !== auth()->user()->getBusinessId()) {
            abort(403);
        }

        $service->update($request->validated());

        return redirect()->route('services.index')
            ->with('success', __('Service updated successfully.'));
    }

    /**
     * Remove the specified service.
     */
    public function destroy(Service $service): RedirectResponse
    {
        if ($service->business_id !== auth()->user()->getBusinessId()) {
            abort(403);
        }

        $service->delete();

        return redirect()->route('services.index')
            ->with('success', __('Service deleted successfully.'));
    }
}
