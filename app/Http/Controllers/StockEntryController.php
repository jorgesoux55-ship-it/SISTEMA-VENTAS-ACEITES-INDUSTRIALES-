<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockEntry;
use App\Models\Supplier;
use App\Services\InventoryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StockEntryController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $status = $request->query('status');

        $entries = StockEntry::with(['supplier', 'user'])
            ->withCount('items')
            ->when($search !== '', function ($q) use ($search) {
                $q->where('entry_number', 'like', "%{$search}%")
                    ->orWhere('invoice_number', 'like', "%{$search}%")
                    ->orWhereHas('supplier', fn ($sq) => $sq->where('name', 'like', "%{$search}%"));
            })
            ->when($status, fn ($q) => $q->where('status', $status))
            ->latest('entry_date')
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('entries.index', compact('entries', 'search', 'status'));
    }

    public function create(): View
    {
        $suppliers = Supplier::where('is_active', true)->orderBy('name')->get();
        $products = Product::active()->with('category')->orderBy('name')->get();

        return view('entries.create', compact('suppliers', 'products'));
    }

    public function store(Request $request, InventoryService $inventoryService): RedirectResponse
    {
        $data = $request->validate([
            'supplier_id' => ['nullable', 'exists:suppliers,id'],
            'invoice_number' => ['nullable', 'string', 'max:80'],
            'entry_date' => ['required', 'date'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'exists:products,id'],
            'items.*.quantity' => ['required', 'numeric', 'gt:0'],
            'items.*.unit_cost' => ['nullable', 'numeric', 'min:0'],
        ], [
            'items.required' => 'Agrega al menos un producto a la entrada.',
            'items.*.product_id.required' => 'Selecciona un producto válido en todas las filas.',
            'items.*.quantity.gt' => 'Todas las cantidades deben ser mayores a cero.',
        ]);

        $entry = $inventoryService->recordEntry($request->user(), $data);

        return redirect()
            ->route('entries.show', $entry)
            ->with('success', "Entrada {$entry->entry_number} registrada y stock actualizado.");
    }

    public function show(StockEntry $entry): View
    {
        $entry->load(['supplier', 'user', 'cancelledByUser', 'items.product.category']);

        return view('entries.show', compact('entry'));
    }

    public function cancel(Request $request, StockEntry $entry, InventoryService $inventoryService): RedirectResponse
    {
        $data = $request->validate([
            'reason' => ['nullable', 'string', 'max:255'],
        ]);

        $inventoryService->cancelEntry($entry, $request->user(), $data['reason'] ?? null);

        return redirect()
            ->route('entries.show', $entry)
            ->with('success', "Entrada {$entry->entry_number} anulada y stock revertido.");
    }
}
