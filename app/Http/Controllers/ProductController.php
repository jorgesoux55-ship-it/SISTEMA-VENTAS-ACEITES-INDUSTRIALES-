<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Category;
use App\Models\InventoryMovement;
use App\Models\Product;
use App\Models\Supplier;
use App\Services\InventoryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $categoryId = $request->query('category_id');
        $brandId = $request->query('brand_id');
        $stockFilter = $request->query('stock_status');
        $includeInactive = $request->user()->isOwner() && $request->boolean('show_inactive');

        $query = Product::with(['category', 'brand', 'defaultSupplier'])
            ->when(! $includeInactive, fn ($q) => $q->where('is_active', true))
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('sku', 'like', "%{$search}%")
                        ->orWhere('viscosity', 'like', "%{$search}%")
                        ->orWhereHas('brand', fn ($bq) => $bq->where('name', 'like', "%{$search}%"));
                });
            })
            ->when($categoryId, fn ($q) => $q->where('category_id', $categoryId))
            ->when($brandId, fn ($q) => $q->where('brand_id', $brandId))
            ->when($stockFilter === 'low', fn ($q) => $q->whereColumn('stock', '<=', 'min_stock')->where('stock', '>', 0))
            ->when($stockFilter === 'out', fn ($q) => $q->where('stock', '<=', 0))
            ->when($stockFilter === 'critical', fn ($q) => $q->whereColumn('stock', '<=', 'min_stock'))
            ->when($stockFilter === 'ok', fn ($q) => $q->whereColumn('stock', '>', 'min_stock'))
            ->orderBy('name');

        $products = $query->paginate(15)->withQueryString();
        $categories = Category::orderBy('name')->get();
        $brands = Brand::where('is_active', true)->orderBy('name')->get();

        return view('products.index', compact(
            'products',
            'categories',
            'brands',
            'search',
            'categoryId',
            'brandId',
            'stockFilter',
            'includeInactive'
        ));
    }

    public function create(): View
    {
        $categories = Category::orderBy('name')->get();
        $brands = Brand::where('is_active', true)->orderBy('name')->get();
        $suppliers = Supplier::where('is_active', true)->orderBy('name')->get();

        return view('products.create', compact('categories', 'brands', 'suppliers'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateProduct($request);
        $validated['image_path'] = $this->handleImageUpload($request);

        $product = DB::transaction(function () use ($validated, $request) {
            $initialStock = round((float) ($validated['stock'] ?? 0), 2);
            $product = Product::create($validated);

            if ($initialStock > 0) {
                InventoryMovement::create([
                    'product_id' => $product->id,
                    'user_id' => $request->user()->id,
                    'type' => 'entrada',
                    'source' => 'initial',
                    'quantity' => $initialStock,
                    'stock_before' => 0,
                    'stock_after' => $initialStock,
                    'unit_cost' => (float) $product->cost_price,
                    'reason' => 'Stock inicial al crear producto',
                ]);
            }

            return $product;
        });

        return redirect()
            ->route('products.show', $product)
            ->with('success', "Producto \"{$product->name}\" creado correctamente.");
    }

    public function show(Product $product): View
    {
        $product->load(['category', 'brand', 'defaultSupplier']);
        $movements = $product->movements()
            ->with(['user', 'sale', 'stockEntry'])
            ->latest()
            ->paginate(15);

        return view('products.show', compact('product', 'movements'));
    }

    public function edit(Product $product): View
    {
        $categories = Category::orderBy('name')->get();
        $brands = Brand::where('is_active', true)->orderBy('name')->get();
        $suppliers = Supplier::where('is_active', true)->orderBy('name')->get();

        return view('products.edit', compact('product', 'categories', 'brands', 'suppliers'));
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $validated = $this->validateProduct($request, $product);
        unset($validated['stock']);

        if ($request->hasFile('image')) {
            $validated['image_path'] = $this->handleImageUpload($request, $product->image_path);
        }

        $product->update($validated);

        return redirect()
            ->route('products.show', $product)
            ->with('success', "Producto \"{$product->name}\" actualizado correctamente.");
    }

    public function destroy(Product $product): RedirectResponse
    {
        $name = $product->name;
        $product->delete();

        return redirect()
            ->route('products.index')
            ->with('success', "Producto \"{$name}\" eliminado del catálogo.");
    }

    public function adjust(Request $request, Product $product, InventoryService $inventoryService): RedirectResponse
    {
        $data = $request->validate([
            'type' => ['required', Rule::in(['ajuste_positivo', 'ajuste_negativo'])],
            'quantity' => ['required', 'numeric', 'gt:0'],
            'reason' => ['required', 'string', 'max:180'],
            'notes' => ['nullable', 'string', 'max:500'],
        ], [
            'quantity.gt' => 'La cantidad debe ser mayor a cero.',
            'reason.required' => 'Indica el motivo del ajuste (ej. Conteo físico, merma, derrame).',
        ]);

        $inventoryService->recordAdjustment(
            $product,
            $request->user(),
            $data['type'],
            (float) $data['quantity'],
            $data['reason'],
            $data['notes'] ?? null
        );

        return redirect()
            ->route('products.show', $product)
            ->with('success', 'Ajuste de inventario registrado correctamente.');
    }

    private function handleImageUpload(Request $request, ?string $oldPath = null): ?string
    {
        if (! $request->hasFile('image')) {
            return $oldPath;
        }

        $dir = public_path('images/products');
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $file = $request->file('image');
        $filename = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '-' . uniqid() . '.' . $file->getClientOriginalExtension();
        $file->move($dir, $filename);

        if ($oldPath && str_starts_with($oldPath, 'images/products/') && file_exists(public_path($oldPath))) {
            @unlink(public_path($oldPath));
        }

        return 'images/products/' . $filename;
    }

    private function validateProduct(Request $request, ?Product $product = null): array
    {
        $data = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'brand_id' => ['nullable', 'exists:brands,id'],
            'default_supplier_id' => ['nullable', 'exists:suppliers,id'],
            'sku' => [
                'required',
                'string',
                'max:60',
                Rule::unique('products', 'sku')->ignore($product?->id),
            ],
            'name' => ['required', 'string', 'max:180'],
            'viscosity' => ['nullable', 'string', 'max:60'],
            'presentation' => ['required', 'string', 'max:80'],
            'unit' => ['required', Rule::in(array_keys(Product::UNITS))],
            'allow_decimal' => ['nullable', 'boolean'],
            'stock' => [$product ? 'nullable' : 'required', 'numeric', 'min:0'],
            'min_stock' => ['required', 'numeric', 'min:0'],
            'cost_price' => ['required', 'numeric', 'min:0'],
            'sale_price' => ['required', 'numeric', 'min:0'],
            'location' => ['nullable', 'string', 'max:80'],
            'image' => ['nullable', 'image', 'max:2048'],
            'description' => ['nullable', 'string', 'max:1000'],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'sku.unique' => 'Ya existe un producto con ese código SKU.',
            'name.required' => 'El nombre del producto es obligatorio.',
            'category_id.required' => 'Selecciona una categoría.',
            'image.image' => 'El archivo debe ser una imagen válida (JPG, PNG, WEBP).',
        ]);

        unset($data['image']);
        $data['allow_decimal'] = $request->boolean('allow_decimal');
        $data['is_active'] = $request->has('is_active') ? $request->boolean('is_active') : true;

        return $data;
    }
}
