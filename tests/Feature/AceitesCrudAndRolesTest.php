<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Customer;
use App\Models\InventoryMovement;
use App\Models\Product;
use App\Models\Sale;
use App\Models\StockEntry;
use App\Models\Supplier;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AceitesCrudAndRolesTest extends TestCase
{
    use RefreshDatabase;

    private function createCategory(string $name = 'Aceites de Motor', string $type = 'aceite'): Category
    {
        return Category::create([
            'name' => $name,
            'type' => $type,
        ]);
    }

    private function createBrand(string $name = 'Shell'): Brand
    {
        return Brand::create(['name' => $name, 'is_active' => true]);
    }

    private function createProduct(Category $category, array $overrides = []): Product
    {
        $brandId = $overrides['brand_id'] ?? $this->createBrand('Shell-' . uniqid())->id;

        return Product::create(array_merge([
            'category_id' => $category->id,
            'brand_id' => $brandId,
            'sku' => 'ACE-' . uniqid(),
            'name' => 'Aceite 15W-40 A Granel',
            'viscosity' => '15W-40',
            'presentation' => 'A granel (Litro)',
            'unit' => 'L',
            'allow_decimal' => true,
            'stock' => 50.00,
            'min_stock' => 10.00,
            'cost_price' => 5.00,
            'sale_price' => 8.00,
            'is_active' => true,
        ], $overrides));
    }

    public function test_login_works_and_inactive_user_cannot_login(): void
    {
        $owner = User::factory()->owner()->create(['password' => 'secret123']);
        $inactive = User::factory()->worker()->inactive()->create(['password' => 'secret123']);

        $this->post(route('login.attempt'), [
            'email' => $inactive->email,
            'password' => 'secret123',
        ])->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->post(route('login.attempt'), [
            'email' => $owner->email,
            'password' => 'secret123',
        ])->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($owner);
    }

    public function test_worker_cannot_access_owner_only_routes_but_can_operate_store_and_customers(): void
    {
        $worker = User::factory()->worker()->create();
        $category = $this->createCategory();
        $product = $this->createProduct($category);

        $this->actingAs($worker);

        // Allowed for worker
        $this->get(route('dashboard'))->assertOk();
        $this->get(route('products.index'))->assertOk()->assertDontSee('Costo');
        $this->get(route('products.show', $product))->assertOk();
        $this->get(route('customers.index'))->assertOk();
        $this->get(route('sales.create'))->assertOk();
        $this->get(route('entries.create'))->assertOk();
        $this->get(route('movements.index'))->assertOk();

        // Forbidden for worker (Owner only)
        $this->get(route('products.create'))->assertForbidden();
        $this->post(route('products.store'), [])->assertForbidden();
        $this->get(route('products.edit', $product))->assertForbidden();
        $this->get(route('categories.index'))->assertForbidden();
        $this->get(route('brands.index'))->assertForbidden();
        $this->get(route('suppliers.index'))->assertForbidden();
        $this->get(route('users.index'))->assertForbidden();
        $this->post(route('products.adjust', $product), [])->assertForbidden();
    }

    public function test_owner_can_create_edit_adjust_and_delete_product_with_brand_and_supplier_links(): void
    {
        $owner = User::factory()->owner()->create();
        $category = $this->createCategory('Filtros', 'filtro');
        $brand = $this->createBrand('Bosch');
        $supplier = Supplier::create(['name' => 'Importadora Rex', 'is_active' => true]);

        $this->actingAs($owner);

        $response = $this->post(route('products.store'), [
            'category_id' => $category->id,
            'brand_id' => $brand->id,
            'default_supplier_id' => $supplier->id,
            'sku' => 'FLT-TEST-01',
            'name' => 'Filtro de Aceite Bosch',
            'viscosity' => 'P3274',
            'presentation' => 'Unidad',
            'unit' => 'Und',
            'allow_decimal' => '0',
            'stock' => 15,
            'min_stock' => 5,
            'cost_price' => 4.50,
            'sale_price' => 9.00,
            'is_active' => '1',
        ]);

        $product = Product::where('sku', 'FLT-TEST-01')->firstOrFail();
        $response->assertRedirect(route('products.show', $product));
        $this->assertEquals($brand->id, $product->brand_id);
        $this->assertEquals($supplier->id, $product->default_supplier_id);
        $this->assertDatabaseHas('inventory_movements', [
            'product_id' => $product->id,
            'type' => 'entrada',
            'source' => 'initial',
            'quantity' => 15.00,
            'stock_after' => 15.00,
        ]);

        // Manual adjustment
        $this->post(route('products.adjust', $product), [
            'type' => 'ajuste_negativo',
            'quantity' => 2,
            'reason' => 'Caja dañada',
        ])->assertRedirect(route('products.show', $product));

        $this->assertEquals(13.0, (float) $product->fresh()->stock);

        // Update metadata
        $this->put(route('products.update', $product), [
            'category_id' => $category->id,
            'brand_id' => $brand->id,
            'default_supplier_id' => $supplier->id,
            'sku' => 'FLT-TEST-01',
            'name' => 'Filtro de Aceite Bosch Actualizado',
            'presentation' => 'Unidad',
            'unit' => 'Und',
            'min_stock' => 6,
            'cost_price' => 4.75,
            'sale_price' => 9.50,
            'is_active' => '1',
        ])->assertRedirect(route('products.show', $product));

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'name' => 'Filtro de Aceite Bosch Actualizado',
            'sale_price' => 9.50,
        ]);

        // Soft delete
        $this->delete(route('products.destroy', $product))->assertRedirect(route('products.index'));
        $this->assertSoftDeleted('products', ['id' => $product->id]);
    }

    public function test_stock_entry_links_kardex_foreign_key_and_owner_can_cancel(): void
    {
        $owner = User::factory()->owner()->create();
        $worker = User::factory()->worker()->create();
        $category = $this->createCategory();
        $supplier = Supplier::create(['name' => 'Lubricantes Norte', 'is_active' => true]);
        $oil = $this->createProduct($category, ['stock' => 20.00, 'cost_price' => 5.00]);

        $this->actingAs($worker)->post(route('entries.store'), [
            'supplier_id' => $supplier->id,
            'invoice_number' => 'F-100',
            'entry_date' => now()->toDateString(),
            'items' => [
                ['product_id' => $oil->id, 'quantity' => 35.50],
            ],
        ])->assertRedirect();

        $oil->refresh();
        $this->assertEquals(55.50, (float) $oil->stock);

        $entry = StockEntry::firstOrFail();
        $this->assertDatabaseHas('inventory_movements', [
            'product_id' => $oil->id,
            'stock_entry_id' => $entry->id,
            'source' => 'stock_entry',
            'type' => 'entrada',
        ]);

        // Worker cannot cancel entry
        $this->actingAs($worker)->post(route('entries.cancel', $entry))->assertForbidden();

        // Owner cancels entry
        $this->actingAs($owner)->post(route('entries.cancel', $entry), [
            'reason' => 'Error de digitación',
        ])->assertRedirect(route('entries.show', $entry));

        $this->assertEquals(20.00, (float) $oil->fresh()->stock);
        $this->assertEquals('anulada', $entry->fresh()->status);
    }

    public function test_sale_links_customer_vehicle_and_kardex_and_updates_mileage(): void
    {
        $owner = User::factory()->owner()->create();
        $worker = User::factory()->worker()->create();
        $oilCat = $this->createCategory('Aceites', 'aceite');
        $filterCat = $this->createCategory('Filtros', 'filtro');

        $oil = $this->createProduct($oilCat, [
            'sku' => 'OIL-15W40',
            'stock' => 10.00,
            'sale_price' => 8.00,
            'allow_decimal' => true,
        ]);
        $filter = $this->createProduct($filterCat, [
            'sku' => 'FLT-01',
            'name' => 'Filtro W712',
            'unit' => 'Und',
            'presentation' => 'Unidad',
            'stock' => 5.00,
            'sale_price' => 10.00,
            'allow_decimal' => false,
        ]);

        $customer = Customer::create(['name' => 'Pedro Gómez', 'document_number' => '99887766']);
        $vehicle = $customer->vehicles()->create([
            'plate' => 'PQR-111',
            'brand_model' => 'Toyota Hilux',
            'recommended_viscosity' => '15W-40',
            'last_mileage' => 50000,
        ]);

        $this->actingAs($worker);

        // Reject decimal quantity on integer-only filter
        $this->post(route('sales.store'), [
            'payment_method' => 'efectivo',
            'items' => [
                ['product_id' => $filter->id, 'quantity' => 1.5],
            ],
        ])->assertSessionHasErrors('items');

        // Reject oversell
        $this->post(route('sales.store'), [
            'payment_method' => 'efectivo',
            'items' => [
                ['product_id' => $oil->id, 'quantity' => 12.0],
            ],
        ])->assertSessionHasErrors('items');
        $this->assertEquals(10.00, (float) $oil->fresh()->stock);

        // Valid sale linked to customer & vehicle with mileage
        $this->post(route('sales.store'), [
            'customer_id' => $customer->id,
            'vehicle_id' => $vehicle->id,
            'mileage_at_service' => 55200,
            'payment_method' => 'efectivo',
            'items' => [
                ['product_id' => $oil->id, 'quantity' => 4.5, 'unit_price' => 1.00],
                ['product_id' => $filter->id, 'quantity' => 2],
            ],
        ])->assertRedirect();

        $sale = Sale::firstOrFail();
        $this->assertEquals($customer->id, $sale->customer_id);
        $this->assertEquals($vehicle->id, $sale->vehicle_id);
        $this->assertEquals(55200, $vehicle->fresh()->last_mileage);
        $this->assertEquals(56.00, (float) $sale->total_amount);
        $this->assertEquals(5.50, (float) $oil->fresh()->stock);
        $this->assertEquals(3.00, (float) $filter->fresh()->stock);
        $this->assertEquals(2, InventoryMovement::where('sale_id', $sale->id)->count());

        // Owner cancels sale -> restores stock
        $this->actingAs($owner)->post(route('sales.cancel', $sale), [
            'reason' => 'Devolución cliente',
        ])->assertRedirect(route('sales.show', $sale));

        $this->assertEquals(10.00, (float) $oil->fresh()->stock);
        $this->assertEquals(5.00, (float) $filter->fresh()->stock);
        $this->assertEquals('anulada', $sale->fresh()->status);
    }

    public function test_owner_can_manage_brands_categories_suppliers_customers_and_users(): void
    {
        $owner = User::factory()->owner()->create();
        $this->actingAs($owner);

        // Brand CRUD
        $this->post(route('brands.store'), [
            'name' => 'Valvoline',
            'country' => 'EE.UU.',
            'is_active' => '1',
        ])->assertRedirect(route('brands.index'));
        $this->assertDatabaseHas('brands', ['name' => 'Valvoline']);

        // Category CRUD
        $this->post(route('categories.store'), [
            'name' => 'Grasas Industriales',
            'type' => 'otro',
        ])->assertRedirect(route('categories.index'));
        $this->assertDatabaseHas('categories', ['name' => 'Grasas Industriales']);

        // Supplier CRUD
        $this->post(route('suppliers.store'), [
            'name' => 'Proveedor Central',
            'phone' => '555-0001',
            'is_active' => '1',
        ])->assertRedirect(route('suppliers.index'));
        $this->assertDatabaseHas('suppliers', ['name' => 'Proveedor Central']);

        // Customer & Vehicle creation
        $this->post(route('customers.store'), [
            'name' => 'Flota Transportes Sur',
            'document_number' => '20998877665',
            'plate' => 'SUR-900',
            'brand_model' => 'Volvo FH16',
            'engine_type' => 'Diésel',
            'recommended_viscosity' => '15W-40',
        ])->assertRedirect();
        $this->assertDatabaseHas('vehicles', ['plate' => 'SUR-900']);

        // User CRUD
        $this->post(route('users.store'), [
            'name' => 'Nuevo Trabajador',
            'email' => 'nuevo@aceites.com',
            'role' => User::ROLE_WORKER,
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
            'is_active' => '1',
        ])->assertRedirect(route('users.index'));

        $worker = User::where('email', 'nuevo@aceites.com')->firstOrFail();
        $this->assertTrue($worker->isWorker());

        $this->patch(route('users.toggle', $worker))->assertRedirect(route('users.index'));
        $this->assertFalse($worker->fresh()->is_active);
    }

    public function test_seeder_and_all_views_render_cleanly(): void
    {
        $this->seed();

        $owner = User::where('email', 'dueno@aceites.com')->firstOrFail();
        $worker = User::where('email', 'trabajador@aceites.com')->firstOrFail();
        $product = Product::firstOrFail();
        $category = Category::firstOrFail();
        $brand = Brand::firstOrFail();
        $supplier = Supplier::firstOrFail();
        $customer = Customer::firstOrFail();
        $sale = Sale::firstOrFail();
        $entry = StockEntry::firstOrFail();

        $this->actingAs($owner);
        $this->get(route('dashboard'))->assertOk();
        $this->get(route('products.index', ['search' => '15W-40', 'stock_status' => 'critical']))->assertOk();
        $this->get(route('products.create'))->assertOk();
        $this->get(route('products.edit', $product))->assertOk();
        $this->get(route('products.show', $product))->assertOk();
        $this->get(route('categories.index'))->assertOk();
        $this->get(route('categories.create'))->assertOk();
        $this->get(route('categories.edit', $category))->assertOk();
        $this->get(route('brands.index'))->assertOk();
        $this->get(route('brands.create'))->assertOk();
        $this->get(route('brands.edit', $brand))->assertOk();
        $this->get(route('suppliers.index'))->assertOk();
        $this->get(route('suppliers.create'))->assertOk();
        $this->get(route('suppliers.edit', $supplier))->assertOk();
        $this->get(route('customers.index'))->assertOk();
        $this->get(route('customers.create'))->assertOk();
        $this->get(route('customers.show', $customer))->assertOk();
        $this->get(route('customers.edit', $customer))->assertOk();
        $this->get(route('entries.index'))->assertOk();
        $this->get(route('entries.create'))->assertOk();
        $this->get(route('entries.show', $entry))->assertOk();
        $this->get(route('sales.index'))->assertOk();
        $this->get(route('sales.create'))->assertOk();
        $this->get(route('sales.show', $sale))->assertOk();
        $this->get(route('movements.index'))->assertOk();
        $this->get(route('users.index'))->assertOk();
        $this->get(route('users.create'))->assertOk();
        $this->get(route('users.edit', $worker))->assertOk();

        $this->actingAs($worker);
        $this->get(route('dashboard'))->assertOk();
        $this->get(route('customers.index'))->assertOk();
        $this->get(route('customers.show', $customer))->assertOk();
        $this->get(route('sales.show', $sale))->assertOk();
        $this->get(route('entries.show', $entry))->assertOk();
    }
}
