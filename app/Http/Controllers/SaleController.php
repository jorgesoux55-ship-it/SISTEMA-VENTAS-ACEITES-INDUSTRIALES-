<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Product;
use App\Models\Sale;
use App\Models\Vehicle;
use App\Services\InventoryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SaleController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $status = $request->query('status');
        $paymentMethod = $request->query('payment_method');

        $sales = Sale::with(['user', 'customer', 'vehicle'])
            ->withCount('items')
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('sale_number', 'like', "%{$search}%")
                        ->orWhere('customer_name', 'like', "%{$search}%")
                        ->orWhere('vehicle_info', 'like', "%{$search}%")
                        ->orWhereHas('customer', fn ($cq) => $cq->where('name', 'like', "%{$search}%"))
                        ->orWhereHas('vehicle', fn ($vq) => $vq->where('plate', 'like', "%{$search}%")->orWhere('brand_model', 'like', "%{$search}%"));
                });
            })
            ->when($status, fn ($q) => $q->where('status', $status))
            ->when($paymentMethod, fn ($q) => $q->where('payment_method', $paymentMethod))
            ->latest('sale_date')
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('sales.index', compact('sales', 'search', 'status', 'paymentMethod'));
    }

    public function create(): View
    {
        $products = Product::active()
            ->with(['category', 'brand'])
            ->where('stock', '>', 0)
            ->orderBy('name')
            ->get();

        $categories = \App\Models\Category::orderBy('name')->get();
        $customers = Customer::where('is_active', true)->orderBy('name')->get(['id', 'name', 'document_number', 'phone']);
        $vehicles = Vehicle::with('customer:id,name')->orderBy('plate')->get(['id', 'customer_id', 'plate', 'brand_model', 'recommended_viscosity', 'last_mileage']);

        return view('sales.create', compact('products', 'categories', 'customers', 'vehicles'));
    }

    public function store(Request $request, InventoryService $inventoryService): RedirectResponse
    {
        $data = $request->validate([
            'customer_id' => ['nullable', 'exists:customers,id'],
            'vehicle_id' => ['nullable', 'exists:vehicles,id'],
            'customer_name' => ['nullable', 'string', 'max:150'],
            'vehicle_info' => ['nullable', 'string', 'max:120'],
            'mileage_at_service' => ['nullable', 'integer', 'min:0'],
            'payment_method' => ['required', Rule::in(array_keys(Sale::PAYMENT_METHODS))],
            'notes' => ['nullable', 'string', 'max:1000'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'exists:products,id'],
            'items.*.quantity' => ['required', 'numeric', 'gt:0'],
            'items.*.unit_price' => ['nullable', 'numeric', 'min:0'],
        ], [
            'items.required' => 'Agrega al menos un producto a la venta.',
            'items.*.product_id.required' => 'Selecciona un producto válido.',
            'items.*.quantity.gt' => 'Todas las cantidades deben ser mayores a cero.',
        ]);

        $sale = $inventoryService->recordSale($request->user(), $data);

        return redirect()
            ->route('sales.show', $sale)
            ->with('success', "Venta {$sale->sale_number} registrada correctamente.");
    }

    public function show(Sale $sale): View
    {
        $sale->load(['user', 'customer', 'vehicle', 'cancelledByUser', 'items.product.category', 'items.product.brand']);

        return view('sales.show', compact('sale'));
    }

    public function cancel(Request $request, Sale $sale, InventoryService $inventoryService): RedirectResponse
    {
        $data = $request->validate([
            'reason' => ['nullable', 'string', 'max:255'],
        ]);

        $inventoryService->cancelSale($sale, $request->user(), $data['reason'] ?? null);

        return redirect()
            ->route('sales.show', $sale)
            ->with('success', "Venta {$sale->sale_number} anulada y stock restaurado.");
    }
}
