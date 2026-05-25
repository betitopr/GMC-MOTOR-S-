<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\Reception;
use App\Models\ReceptionDetail;
use App\Models\Sale;
use App\Models\SaleDetail;
use App\Models\Supplier;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use RuntimeException;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class GmcMotorsSeeder extends Seeder
{
    public function run(): void
    {
        if (! $this->isDemoSeedEnabled()) {
            $this->command?->warn('GmcMotorsSeeder omitido: GMC_SEED_DEMO_ENABLED no está activo.');

            return;
        }

        $password = env('GMC_SEED_DEMO_PASSWORD');
        if (! is_string($password) || $password === '') {
            throw new RuntimeException(
                'Define GMC_SEED_DEMO_PASSWORD en .env cuando GMC_SEED_DEMO_ENABLED=true.'
            );
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $this->clearPreviousDemoSeed();

        $categories = collect([
            'Frenos',
            'Motor',
            'Transmisión',
            'Eléctrico',
            'Carrocería',
        ])->map(fn (string $name) => Category::query()->create(['name' => $name]));

        $suppliers = collect([
            ['name' => 'Kigcol', 'contact' => 'Ventas Kigcol', 'phone' => '999111222'],
            ['name' => 'BJR', 'contact' => 'Distribución BJR', 'phone' => '999333444'],
            ['name' => 'Grupo Socopur', 'contact' => 'Logística', 'phone' => '999555666'],
        ])->map(fn (array $s) => Supplier::query()->create($s));

        $admin = User::query()->create([
            'name' => 'Administrador GMC (demo)',
            'email' => 'admin@gmcmotors.pe',
            'password' => Hash::make($password),
            'role' => User::ROLE_ADMIN,
        ]);

        $vendor = User::query()->create([
            'name' => 'Vendedor GMC (demo)',
            'email' => 'vendor@gmcmotors.pe',
            'password' => Hash::make($password),
            'role' => User::ROLE_VENDOR,
        ]);

        $superAdmin = Role::query()->firstOrCreate(
            ['name' => 'super_admin', 'guard_name' => 'web'],
        );
        $admin->assignRole($superAdmin);

        $productDefs = [
            ['name' => 'Pastillas de freno delanteras', 'cat' => 0, 'unit' => 'PAIR', 'purchase' => 45.00, 'sale' => 89.90, 'barcode' => "13211'CBF150'STD"],
            ['name' => 'Disco de freno 260mm', 'cat' => 0, 'unit' => 'UNIT', 'purchase' => 120.00, 'sale' => 210.00, 'barcode' => "13212'CBF260'PRO"],
            ['name' => 'Cable de acelerador universal', 'cat' => 1, 'unit' => 'UNIT', 'purchase' => 8.50, 'sale' => 18.00, 'barcode' => '21001-ACEL-UNIV'],
            ['name' => 'Filtro de aceite HF204', 'cat' => 1, 'unit' => 'UNIT', 'purchase' => 22.00, 'sale' => 42.00, 'barcode' => '21002-HF204-OIL'],
            ['name' => 'Kit cadena 428 — 118 eslabones', 'cat' => 2, 'unit' => 'KIT', 'purchase' => 95.00, 'sale' => 165.00, 'barcode' => '32001-KIT428-118'],
            ['name' => 'Piñón 15T paso 428', 'cat' => 2, 'unit' => 'UNIT', 'purchase' => 35.00, 'sale' => 65.00, 'barcode' => '32002-PIN15T-428'],
            ['name' => 'Corona 42T paso 428', 'cat' => 2, 'unit' => 'UNIT', 'purchase' => 78.00, 'sale' => 135.00, 'barcode' => '32003-COR42T-428'],
            ['name' => 'Bujía NGK CR8E', 'cat' => 3, 'unit' => 'UNIT', 'purchase' => 18.00, 'sale' => 32.00, 'barcode' => '41001-NGK-CR8E'],
            ['name' => 'Batería 12V 7Ah AGM', 'cat' => 3, 'unit' => 'UNIT', 'purchase' => 85.00, 'sale' => 145.00, 'barcode' => '41002-BAT12V-7AH'],
            ['name' => 'Interruptor de luces ON/OFF', 'cat' => 3, 'unit' => 'UNIT', 'purchase' => 6.00, 'sale' => 14.00, 'barcode' => '41003-SW-LUZ'],
            ['name' => 'Espejo retrovisor derecho', 'cat' => 4, 'unit' => 'UNIT', 'purchase' => 25.00, 'sale' => 48.00, 'barcode' => '51001-ESP-DER'],
            ['name' => 'Guardabarros delantero negro', 'cat' => 4, 'unit' => 'UNIT', 'purchase' => 55.00, 'sale' => 98.00, 'barcode' => '51002-GUARD-DEL'],
            ['name' => 'Manillar 22mm acero', 'cat' => 4, 'unit' => 'UNIT', 'purchase' => 42.00, 'sale' => 79.00, 'barcode' => '51003-MAN-22MM'],
            ['name' => 'Cubre asiento antideslizante', 'cat' => 4, 'unit' => 'UNIT', 'purchase' => 28.00, 'sale' => 52.00, 'barcode' => '51004-ASIENTO-AD'],
            ['name' => 'Porta matrícula aluminio', 'cat' => 4, 'unit' => 'UNIT', 'purchase' => 15.00, 'sale' => 28.00, 'barcode' => '51005-PORTA-MAT'],
        ];

        $products = collect();
        foreach ($productDefs as $def) {
            $products->push(Product::query()->create([
                'category_id' => $categories[$def['cat']]->id,
                'name' => $def['name'],
                'description' => 'Repuesto GMC Motor\'s — demo',
                'barcode' => $def['barcode'],
                'unit_type' => $def['unit'],
                'purchase_price' => $def['purchase'],
                'sale_price' => $def['sale'],
                'stock' => 0,
                'stock_min' => 5,
            ]));
        }

        $this->seedStockAndSales($admin, $vendor, $products, $suppliers);

        $this->command?->info('GmcMotorsSeeder completado (solo demo local).');
        $this->command?->warn('Usuarios demo: admin@gmcmotors.pe / vendor@gmcmotors.pe — usa GMC_SEED_DEMO_PASSWORD.');
    }

    private function isDemoSeedEnabled(): bool
    {
        if (app()->environment('production')) {
            return false;
        }

        return filter_var(env('GMC_SEED_DEMO_ENABLED', false), FILTER_VALIDATE_BOOL);
    }

    /**
     * @param  \Illuminate\Support\Collection<int, Product>  $products
     * @param  \Illuminate\Support\Collection<int, Supplier>  $suppliers
     */
    private function seedStockAndSales(User $admin, User $vendor, $products, $suppliers): void
    {
        $reception = Reception::query()->create([
            'supplier_id' => $suppliers->first()->id,
            'user_id' => $admin->id,
            'date' => Carbon::now()->subDays(10),
            'notes' => 'Recepción demo',
        ]);

        foreach ($products->take(12) as $p) {
            $qty = random_int(8, 25);
            ReceptionDetail::query()->create([
                'reception_id' => $reception->id,
                'product_id' => $p->id,
                'quantity' => $qty,
                'unit_cost' => $p->purchase_price,
            ]);
            $p->stockChangeContext = [
                'user_id' => $admin->id,
                'reference_type' => 'RECEPTION',
                'reference_id' => $reception->id,
                'notes' => 'Stock inicial demo',
            ];
            $p->increment('stock', $qty);
        }

        $sale = Sale::query()->create([
            'user_id' => $vendor->id,
            'date' => Carbon::now()->subDays(2),
            'total' => 0,
            'type' => 'BOLETA',
            'payment_method' => 'CASH',
            'customer_name' => 'Cliente demo',
            'customer_document' => null,
        ]);

        $total = 0.0;
        foreach ($products->take(3) as $p) {
            $qty = 1;
            $subtotal = round($qty * (float) $p->sale_price, 2);
            $total += $subtotal;
            SaleDetail::query()->create([
                'sale_id' => $sale->id,
                'product_id' => $p->id,
                'quantity' => $qty,
                'unit_price' => $p->sale_price,
                'subtotal' => $subtotal,
                'labor_cost' => null,
            ]);
            $p->stockChangeContext = [
                'user_id' => $vendor->id,
                'reference_type' => 'SALE',
                'reference_id' => $sale->id,
                'notes' => null,
            ];
            $p->decrement('stock', $qty);
        }
        $sale->update(['total' => $total]);

        foreach ($products->slice(10, 3) as $p) {
            $p->refresh();
            $target = 3;
            $remove = max(0, $p->stock - $target);
            if ($remove > 0) {
                $p->stockChangeContext = [
                    'user_id' => $admin->id,
                    'reference_type' => 'ADJUSTMENT',
                    'reference_id' => null,
                    'notes' => 'Demo stock crítico',
                ];
                $p->decrement('stock', $remove);
            }
            $p->update(['stock_min' => 15]);
        }
    }

    /**
     * Permite ejecutar el seeder varias veces sin violar índices únicos.
     */
    private function clearPreviousDemoSeed(): void
    {
        if (! User::query()->where('email', 'admin@gmcmotors.pe')->exists()) {
            return;
        }

        DB::transaction(function (): void {
            DB::table('stock_movements')->delete();
            DB::table('sales')->delete();
            DB::table('receptions')->delete();

            Product::query()->where('description', 'like', 'Repuesto GMC Motor%')->delete();

            $categoryNames = ['Frenos', 'Motor', 'Transmisión', 'Eléctrico', 'Carrocería'];
            Category::query()->whereIn('name', $categoryNames)->delete();

            $supplierNames = ['Kigcol', 'BJR', 'Grupo Socopur'];
            Supplier::query()->whereIn('name', $supplierNames)->delete();

            $demoIds = User::query()
                ->whereIn('email', ['admin@gmcmotors.pe', 'vendor@gmcmotors.pe'])
                ->pluck('id');

            if ($demoIds->isNotEmpty()) {
                DB::table('model_has_roles')
                    ->where('model_type', User::class)
                    ->whereIn('model_id', $demoIds->all())
                    ->delete();
            }

            User::query()->whereIn('email', ['admin@gmcmotors.pe', 'vendor@gmcmotors.pe'])->delete();
        });
    }
}
