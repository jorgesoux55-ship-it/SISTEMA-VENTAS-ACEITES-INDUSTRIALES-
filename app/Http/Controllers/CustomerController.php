<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Vehicle;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CustomerController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));

        $customers = Customer::withCount(['vehicles', 'sales'])
            ->when($search !== '', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('document_number', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhereHas('vehicles', fn ($vq) => $vq->where('plate', 'like', "%{$search}%"));
            })
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('customers.index', compact('customers', 'search'));
    }

    public function create(): View
    {
        return view('customers.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateCustomer($request);
        $customer = Customer::create($data);

        if ($request->filled('plate') && $request->filled('brand_model')) {
            $vehicleData = $request->validate([
                'plate' => ['required', 'string', 'max:30', 'unique:vehicles,plate'],
                'brand_model' => ['required', 'string', 'max:120'],
                'year' => ['nullable', 'integer', 'min:1950', 'max:' . (date('Y') + 1)],
                'engine_type' => ['nullable', 'string', 'max:40'],
                'recommended_viscosity' => ['nullable', 'string', 'max:40'],
                'last_mileage' => ['nullable', 'integer', 'min:0'],
            ]);
            $customer->vehicles()->create($vehicleData);
        }

        return redirect()
            ->route('customers.show', $customer)
            ->with('success', 'Cliente registrado correctamente.');
    }

    public function show(Customer $customer): View
    {
        $customer->load(['vehicles', 'sales' => fn ($q) => $q->with('vehicle')->latest('sale_date')->limit(20)]);

        return view('customers.show', compact('customer'));
    }

    public function edit(Customer $customer): View
    {
        return view('customers.edit', compact('customer'));
    }

    public function update(Request $request, Customer $customer): RedirectResponse
    {
        $data = $this->validateCustomer($request, $customer);
        $customer->update($data);

        return redirect()
            ->route('customers.show', $customer)
            ->with('success', 'Cliente actualizado correctamente.');
    }

    public function storeVehicle(Request $request, Customer $customer): RedirectResponse
    {
        $data = $request->validate([
            'plate' => ['required', 'string', 'max:30', 'unique:vehicles,plate'],
            'brand_model' => ['required', 'string', 'max:120'],
            'year' => ['nullable', 'integer', 'min:1950', 'max:' . (date('Y') + 1)],
            'engine_type' => ['nullable', 'string', 'max:40'],
            'recommended_viscosity' => ['nullable', 'string', 'max:40'],
            'last_mileage' => ['nullable', 'integer', 'min:0'],
            'notes' => ['nullable', 'string', 'max:500'],
        ], [
            'plate.unique' => 'Ya existe un vehículo registrado con esa placa.',
        ]);

        $data['plate'] = strtoupper(trim($data['plate']));
        $customer->vehicles()->create($data);

        return redirect()
            ->route('customers.show', $customer)
            ->with('success', 'Vehículo agregado al cliente.');
    }

    public function destroyVehicle(Customer $customer, Vehicle $vehicle): RedirectResponse
    {
        if ($vehicle->customer_id !== $customer->id) {
            abort(404);
        }

        $vehicle->delete();

        return redirect()
            ->route('customers.show', $customer)
            ->with('success', 'Vehículo eliminado.');
    }

    private function validateCustomer(Request $request, ?Customer $customer = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'document_number' => [
                'nullable',
                'string',
                'max:30',
                Rule::unique('customers', 'document_number')->ignore($customer?->id),
            ],
            'phone' => ['nullable', 'string', 'max:40'],
            'email' => ['nullable', 'email', 'max:150'],
            'address' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $data['is_active'] = $request->has('is_active') ? $request->boolean('is_active') : true;

        return $data;
    }
}
