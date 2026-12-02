<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Sale;
use App\Models\StockEntry;
use App\Models\Supplier;
use App\Models\User;
use App\Services\InventoryService;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $owner = User::firstOrCreate(
            ['email' => 'dueno@aceites.com'],
            [
                'name' => 'Carlos Mendoza (Dueño)',
                'password' => 'password',
                'role' => User::ROLE_OWNER,
                'phone' => '700-10001',
                'is_active' => true,
            ]
        );

        $worker = User::firstOrCreate(
            ['email' => 'trabajador@aceites.com'],
            [
                'name' => 'Luis Rojas (Trabajador)',
                'password' => 'password',
                'role' => User::ROLE_WORKER,
                'phone' => '700-20002',
                'is_active' => true,
            ]
        );

        $categories = [
            'aceites-motor' => Category::firstOrCreate(
                ['slug' => 'aceites-motor'],
                ['name' => 'Aceites de Motor', 'type' => 'aceite', 'description' => 'Lubricantes a granel por litros y envasados para gasolina y diésel']
            ),
            'aceites-industriales' => Category::firstOrCreate(
                ['slug' => 'aceites-industriales'],
                ['name' => 'Aceites Industriales e Hidráulicos', 'type' => 'aceite', 'description' => 'Aceites hidráulicos ISO VG, compresores y maquinaria pesada']
            ),
            'aceites-transmision' => Category::firstOrCreate(
                ['slug' => 'aceites-transmision'],
                ['name' => 'Aceites de Transmisión y Caja', 'type' => 'aceite', 'description' => 'ATF, 80W-90 y 85W-140 para cajas y diferenciales']
            ),
            'filtros-aceite-aire' => Category::firstOrCreate(
                ['slug' => 'filtros-aceite-aire'],
                ['name' => 'Filtros de Aceite y Aire', 'type' => 'filtro', 'description' => 'Filtros automotrices y de maquinaria']
            ),
            'filtros-combustible' => Category::firstOrCreate(
                ['slug' => 'filtros-combustible'],
                ['name' => 'Filtros de Combustible', 'type' => 'filtro', 'description' => 'Filtros de gasolina y separadores de diésel']
            ),
            'aditivos-refrigerantes' => Category::firstOrCreate(
                ['slug' => 'aditivos-refrigerantes'],
                ['name' => 'Refrigerantes, Frenos y Aditivos', 'type' => 'aditivo', 'description' => 'Coolant, líquido de frenos DOT 4 y limpiadores']
            ),
            'componentes-minimos' => Category::firstOrCreate(
                ['slug' => 'componentes-minimos'],
                ['name' => 'Componentes Mínimos y Grasas', 'type' => 'componente', 'description' => 'Bujías, arandelas de cárter, grasas y abrazaderas']
            ),
        ];

        $brands = [
            'Shell' => Brand::firstOrCreate(['name' => 'Shell'], ['country' => 'Reino Unido / Países Bajos']),
            'Mobil' => Brand::firstOrCreate(['name' => 'Mobil'], ['country' => 'Estados Unidos']),
            'Castrol' => Brand::firstOrCreate(['name' => 'Castrol'], ['country' => 'Reino Unido']),
            'Petronas' => Brand::firstOrCreate(['name' => 'Petronas'], ['country' => 'Malasia']),
            'Mann-Filter' => Brand::firstOrCreate(['name' => 'Mann-Filter'], ['country' => 'Alemania']),
            'Fram' => Brand::firstOrCreate(['name' => 'Fram'], ['country' => 'Estados Unidos']),
            'Bosch' => Brand::firstOrCreate(['name' => 'Bosch'], ['country' => 'Alemania']),
            'Prestone' => Brand::firstOrCreate(['name' => 'Prestone'], ['country' => 'Estados Unidos']),
            'NGK' => Brand::firstOrCreate(['name' => 'NGK'], ['country' => 'Japón']),
        ];

        $supplierLubri = Supplier::firstOrCreate(
            ['name' => 'Lubricantes Industriales del Norte S.A.'],
            [
                'tax_id' => '20548912301',
                'contact_name' => 'Roberto Silva',
                'phone' => '555-3100',
                'email' => 'ventas@lubrinorte.com',
                'address' => 'Av. Industrial 450',
                'is_active' => true,
            ]
        );

        $supplierFiltros = Supplier::firstOrCreate(
            ['name' => 'Importadora Automotriz & Filtros Rex'],
            [
                'tax_id' => '20412398711',
                'contact_name' => 'María Torres',
                'phone' => '555-8820',
                'email' => 'pedidos@filtrosrex.com',
                'address' => 'Zona Parque Automotor Lt. 14',
                'is_active' => true,
            ]
        );

        $productsData = [
            [
                'category_id' => $categories['aceites-motor']->id,
                'brand_id' => $brands['Shell']->id,
                'default_supplier_id' => $supplierLubri->id,
                'sku' => 'ACE-15W40-L',
                'name' => 'Aceite Shell Rimula R4 X 15W-40 (A Granel)',
                'viscosity' => '15W-40',
                'presentation' => 'A granel (Litro)',
                'unit' => 'L',
                'allow_decimal' => true,
                'stock' => 0,
                'min_stock' => 30,
                'cost_price' => 5.20,
                'sale_price' => 7.50,
                'location' => 'Tambor #1',
                'description' => 'Aceite multigrado pesado diésel/mixto vendido por litros exactos.',
            ],
            [
                'category_id' => $categories['aceites-motor']->id,
                'brand_id' => $brands['Castrol']->id,
                'default_supplier_id' => $supplierLubri->id,
                'sku' => 'ACE-5W30-L',
                'name' => 'Aceite Castrol Magnatec 5W-30 Sintético (A Granel)',
                'viscosity' => '5W-30',
                'presentation' => 'A granel (Litro)',
                'unit' => 'L',
                'allow_decimal' => true,
                'stock' => 0,
                'min_stock' => 20,
                'cost_price' => 7.80,
                'sale_price' => 11.50,
                'location' => 'Tambor #2',
                'description' => 'Ideal para autos modernos gasolina con venta fraccionada por litro.',
            ],
            [
                'category_id' => $categories['aceites-motor']->id,
                'brand_id' => $brands['Mobil']->id,
                'default_supplier_id' => $supplierLubri->id,
                'sku' => 'ACE-20W50-4L',
                'name' => 'Aceite Mobil Super 1000 20W-50 Galonera 4L',
                'viscosity' => '20W-50',
                'presentation' => 'Bidón 4L',
                'unit' => 'Und',
                'allow_decimal' => false,
                'stock' => 0,
                'min_stock' => 6,
                'cost_price' => 21.00,
                'sale_price' => 29.00,
                'location' => 'Estante A-1',
            ],
            [
                'category_id' => $categories['aceites-industriales']->id,
                'brand_id' => $brands['Mobil']->id,
                'default_supplier_id' => $supplierLubri->id,
                'sku' => 'IND-HID68-L',
                'name' => 'Aceite Hidráulico Mobil DTE 26 ISO VG 68 (A Granel)',
                'viscosity' => 'ISO VG 68',
                'presentation' => 'A granel (Litro)',
                'unit' => 'L',
                'allow_decimal' => true,
                'stock' => 0,
                'min_stock' => 40,
                'cost_price' => 4.60,
                'sale_price' => 6.80,
                'location' => 'Tambor #3',
                'description' => 'Para sistemas hidráulicos industriales, prensas y maquinaria.',
            ],
            [
                'category_id' => $categories['aceites-industriales']->id,
                'brand_id' => $brands['Shell']->id,
                'default_supplier_id' => $supplierLubri->id,
                'sku' => 'IND-HID46-20L',
                'name' => 'Aceite Hidráulico Shell Tellus S2 MX 46 Balde 20L',
                'viscosity' => 'ISO VG 46',
                'presentation' => 'Balde 20L',
                'unit' => 'Und',
                'allow_decimal' => false,
                'stock' => 0,
                'min_stock' => 3,
                'cost_price' => 86.00,
                'sale_price' => 118.00,
                'location' => 'Zona B-2',
            ],
            [
                'category_id' => $categories['aceites-transmision']->id,
                'brand_id' => $brands['Petronas']->id,
                'default_supplier_id' => $supplierLubri->id,
                'sku' => 'TRN-80W90-L',
                'name' => 'Aceite de Transmisión 80W-90 GL-5 (A Granel)',
                'viscosity' => '80W-90',
                'presentation' => 'A granel (Litro)',
                'unit' => 'L',
                'allow_decimal' => true,
                'stock' => 0,
                'min_stock' => 15,
                'cost_price' => 5.40,
                'sale_price' => 8.20,
                'location' => 'Tambor #4',
            ],
            [
                'category_id' => $categories['filtros-aceite-aire']->id,
                'brand_id' => $brands['Mann-Filter']->id,
                'default_supplier_id' => $supplierFiltros->id,
                'sku' => 'FLT-AC-W712',
                'name' => 'Filtro de Aceite Mann W712/95',
                'viscosity' => 'W712/95',
                'presentation' => 'Unidad',
                'unit' => 'Und',
                'allow_decimal' => false,
                'stock' => 0,
                'min_stock' => 8,
                'cost_price' => 5.50,
                'sale_price' => 9.50,
                'location' => 'Estante F-1',
            ],
            [
                'category_id' => $categories['filtros-aceite-aire']->id,
                'brand_id' => $brands['Fram']->id,
                'default_supplier_id' => $supplierFiltros->id,
                'sku' => 'FLT-AC-PH3593',
                'name' => 'Filtro de Aceite Fram PH3593A (Toyota/Nissan/Honda)',
                'viscosity' => 'PH3593A',
                'presentation' => 'Unidad',
                'unit' => 'Und',
                'allow_decimal' => false,
                'stock' => 0,
                'min_stock' => 10,
                'cost_price' => 4.20,
                'sale_price' => 7.50,
                'location' => 'Estante F-2',
            ],
            [
                'category_id' => $categories['filtros-aceite-aire']->id,
                'brand_id' => $brands['Mann-Filter']->id,
                'default_supplier_id' => $supplierFiltros->id,
                'sku' => 'FLT-AIR-C27',
                'name' => 'Filtro de Aire Motor C27009',
                'viscosity' => 'C27009',
                'presentation' => 'Unidad',
                'unit' => 'Und',
                'allow_decimal' => false,
                'stock' => 0,
                'min_stock' => 5,
                'cost_price' => 8.50,
                'sale_price' => 14.00,
                'location' => 'Estante F-4',
            ],
            [
                'category_id' => $categories['filtros-combustible']->id,
                'brand_id' => $brands['Bosch']->id,
                'default_supplier_id' => $supplierFiltros->id,
                'sku' => 'FLT-DSL-WK820',
                'name' => 'Filtro de Combustible Diésel WK 820/14',
                'viscosity' => 'WK 820/14',
                'presentation' => 'Unidad',
                'unit' => 'Und',
                'allow_decimal' => false,
                'stock' => 0,
                'min_stock' => 5,
                'cost_price' => 11.00,
                'sale_price' => 18.00,
                'location' => 'Estante F-6',
            ],
            [
                'category_id' => $categories['aditivos-refrigerantes']->id,
                'brand_id' => $brands['Prestone']->id,
                'default_supplier_id' => $supplierFiltros->id,
                'sku' => 'REF-5050-GAL',
                'name' => 'Refrigerante Coolant 50/50 Rojo Galón',
                'viscosity' => '50/50',
                'presentation' => 'Galón 3.78L',
                'unit' => 'Und',
                'allow_decimal' => false,
                'stock' => 0,
                'min_stock' => 6,
                'cost_price' => 9.00,
                'sale_price' => 14.50,
                'location' => 'Estante C-1',
            ],
            [
                'category_id' => $categories['aditivos-refrigerantes']->id,
                'brand_id' => $brands['Bosch']->id,
                'default_supplier_id' => $supplierFiltros->id,
                'sku' => 'FRN-DOT4-500',
                'name' => 'Líquido de Frenos DOT 4 (500 ml)',
                'viscosity' => 'DOT 4',
                'presentation' => 'Frasco 500ml',
                'unit' => 'Und',
                'allow_decimal' => false,
                'stock' => 0,
                'min_stock' => 8,
                'cost_price' => 3.80,
                'sale_price' => 6.50,
                'location' => 'Estante C-3',
            ],
            [
                'category_id' => $categories['componentes-minimos']->id,
                'brand_id' => $brands['NGK']->id,
                'default_supplier_id' => $supplierFiltros->id,
                'sku' => 'CMP-BUJ-NGK',
                'name' => 'Bujía Estándar NGK BKR6E',
                'viscosity' => 'BKR6E',
                'presentation' => 'Unidad',
                'unit' => 'Und',
                'allow_decimal' => false,
                'stock' => 0,
                'min_stock' => 12,
                'cost_price' => 2.40,
                'sale_price' => 4.50,
                'location' => 'Gaveta G-1',
            ],
            [
                'category_id' => $categories['componentes-minimos']->id,
                'brand_id' => $brands['Mobil']->id,
                'default_supplier_id' => $supplierLubri->id,
                'sku' => 'GRS-LIT-KG',
                'name' => 'Grasa Automotriz Complejo de Litio EP2 (Por Kg)',
                'viscosity' => 'NLGI 2',
                'presentation' => 'A granel (Kg)',
                'unit' => 'Kg',
                'allow_decimal' => true,
                'stock' => 0,
                'min_stock' => 10,
                'cost_price' => 4.50,
                'sale_price' => 7.20,
                'location' => 'Zona Grasa',
            ],
        ];

        $productsBySku = [];
        foreach ($productsData as $pData) {
            $productsBySku[$pData['sku']] = Product::firstOrCreate(
                ['sku' => $pData['sku']],
                $pData
            );
        }

        $customer1 = Customer::firstOrCreate(
            ['document_number' => '20112233441'],
            [
                'name' => 'Taller El Pistón S.R.L.',
                'phone' => '701-55410',
                'email' => 'contacto@elpiston.com',
                'address' => 'Av. Circunvalación Km 4',
            ]
        );
        $vehicle1 = $customer1->vehicles()->firstOrCreate(
            ['plate' => 'XYZ-890'],
            [
                'brand_model' => 'Camión Hino 500',
                'year' => 2021,
                'engine_type' => 'Diésel',
                'recommended_viscosity' => '15W-40',
                'last_mileage' => 142000,
            ]
        );

        $customer2 = Customer::firstOrCreate(
            ['document_number' => '45889912'],
            [
                'name' => 'Juan Pérez',
                'phone' => '712-90876',
            ]
        );
        $vehicle2 = $customer2->vehicles()->firstOrCreate(
            ['plate' => 'ABC-412'],
            [
                'brand_model' => 'Toyota Corolla 1.8',
                'year' => 2019,
                'engine_type' => 'Gasolina',
                'recommended_viscosity' => '5W-30',
                'last_mileage' => 78500,
            ]
        );

        if (StockEntry::count() === 0 && Sale::count() === 0) {
            $inventory = app(InventoryService::class);

            $inventory->recordEntry($owner, [
                'supplier_id' => $supplierLubri->id,
                'invoice_number' => 'F001-000124',
                'entry_date' => now()->toDateString(),
                'notes' => 'Carga inicial de tambores de aceite, filtros y repuestos',
                'items' => [
                    ['product_id' => $productsBySku['ACE-15W40-L']->id, 'quantity' => 180, 'unit_cost' => 5.20],
                    ['product_id' => $productsBySku['ACE-5W30-L']->id, 'quantity' => 120, 'unit_cost' => 7.80],
                    ['product_id' => $productsBySku['ACE-20W50-4L']->id, 'quantity' => 18, 'unit_cost' => 21.00],
                    ['product_id' => $productsBySku['IND-HID68-L']->id, 'quantity' => 200, 'unit_cost' => 4.60],
                    ['product_id' => $productsBySku['IND-HID46-20L']->id, 'quantity' => 6, 'unit_cost' => 86.00],
                    ['product_id' => $productsBySku['TRN-80W90-L']->id, 'quantity' => 18, 'unit_cost' => 5.40],
                    ['product_id' => $productsBySku['FLT-AC-W712']->id, 'quantity' => 20, 'unit_cost' => 5.50],
                    ['product_id' => $productsBySku['FLT-AC-PH3593']->id, 'quantity' => 8, 'unit_cost' => 4.20],
                    ['product_id' => $productsBySku['FLT-AIR-C27']->id, 'quantity' => 10, 'unit_cost' => 8.50],
                    ['product_id' => $productsBySku['FLT-DSL-WK820']->id, 'quantity' => 4, 'unit_cost' => 11.00],
                    ['product_id' => $productsBySku['REF-5050-GAL']->id, 'quantity' => 14, 'unit_cost' => 9.00],
                    ['product_id' => $productsBySku['FRN-DOT4-500']->id, 'quantity' => 16, 'unit_cost' => 3.80],
                    ['product_id' => $productsBySku['CMP-BUJ-NGK']->id, 'quantity' => 32, 'unit_cost' => 2.40],
                    ['product_id' => $productsBySku['GRS-LIT-KG']->id, 'quantity' => 25, 'unit_cost' => 4.50],
                ],
            ]);

            $inventory->recordSale($worker, [
                'customer_id' => $customer1->id,
                'vehicle_id' => $vehicle1->id,
                'mileage_at_service' => 147500,
                'payment_method' => 'efectivo',
                'notes' => 'Cambio de aceite y filtro diésel',
                'items' => [
                    ['product_id' => $productsBySku['ACE-15W40-L']->id, 'quantity' => 12.5],
                    ['product_id' => $productsBySku['FLT-AC-W712']->id, 'quantity' => 1],
                ],
            ]);

            $inventory->recordSale($worker, [
                'customer_id' => $customer2->id,
                'vehicle_id' => $vehicle2->id,
                'mileage_at_service' => 83500,
                'payment_method' => 'transferencia',
                'notes' => 'Servicio 10,000 km',
                'items' => [
                    ['product_id' => $productsBySku['ACE-5W30-L']->id, 'quantity' => 4.5],
                    ['product_id' => $productsBySku['FLT-AC-PH3593']->id, 'quantity' => 1],
                    ['product_id' => $productsBySku['CMP-BUJ-NGK']->id, 'quantity' => 4],
                ],
            ]);
        }
    }
}
