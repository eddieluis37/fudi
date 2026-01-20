<?php

namespace App\Livewire;

use App\Models\User;
use App\Models\Image;
use App\Models\Order;
use App\Models\Product;
use Livewire\Component;
use App\Models\Category;
use App\Models\Customer;
use App\Models\OrderDetail;
use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class SystemReset extends Component
{
    public bool $showConfirmModal = false;
    public bool $isResetting = false;
    public int $progress = 0;
    public string $currentStep = '';
    public array $steps = [];
    public string $confirmText = '';
    public bool $canReset = false;

    public function mount()
    {
        $this->steps = [
            'Preparando sistema...',
            'Limpiando base de datos...',
            'Creando categorías...',
            'Generando productos...',
            'Insertando clientes...',
            'Creando ventas de prueba...',
            'Finalizando reset...',
        ];
    }

    public function openConfirmModal()
    {
        $this->showConfirmModal = true;
        $this->confirmText = '';
        $this->canReset = false;
    }

    public function closeConfirmModal()
    {
        $this->showConfirmModal = false;
        $this->confirmText = '';
        $this->canReset = false;
    }

    public function updatedConfirmText($value)
    {
        $this->canReset = strtoupper($value) === 'RESET';
    }

    public function startReset()
    {
        if (!$this->canReset) {
            $this->dispatch('notify', [
                'type' => 'error',
                'message' => 'Debes escribir RESET para confirmar'
            ]);
            return;
        }

        // Cerrar modal y mostrar mensaje de procesamiento
        $this->showConfirmModal = false;

        // Mostrar mensaje profesional de inicio
        $this->dispatch('notify', [
            'type' => 'info',
            'message' => '⚙️ Procesando reset del sistema...'
        ]);

        // Iniciar reset
        $this->isResetting = true;
        $this->progress = 0;

        try {
            // Paso 1: Preparando
            $this->updateProgress(0, $this->steps[0]);

            // Paso 2: Limpiar base de datos (excepto usuario actual)
            $this->updateProgress(14, $this->steps[1]);
            $this->cleanDatabase();

            // Paso 3: Crear categorías
            $this->updateProgress(28, $this->steps[2]);
            $this->seedCategories();

            // Paso 4: Generar productos
            $this->updateProgress(42, $this->steps[3]);
            $this->seedProducts();

            // Paso 5: Insertar clientes
            $this->updateProgress(56, $this->steps[4]);
            $this->seedCustomers();

            // Paso 6: Crear ventas de prueba
            $this->updateProgress(70, $this->steps[5]);
            $this->seedSales();

            // Paso 7: Finalizar
            $this->updateProgress(85, $this->steps[6]);

            // Completado
            $this->updateProgress(100, '✓ Sistema restablecido exitosamente');

            $this->dispatch('notify', [
                'type' => 'success',
                'message' => '✅ ¡Sistema restablecido con éxito!'
            ]);

            // Recargar contadores y página después de 1 segundo
            $this->dispatch('resetComplete');
        } catch (\Exception $e) {
            $this->isResetting = false;
            $this->progress = 0;

            // Log del error para debugging
            Log::error('Error en System Reset', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);

            $this->dispatch('notify', [
                'type' => 'error',
                'message' => '❌ Error al restablecer: ' . $e->getMessage()
            ]);
        }
    }

    private function updateProgress(int $progress, string $step)
    {
        $this->progress = $progress;
        $this->currentStep = $step;
        $this->dispatch('progressUpdate', [
            'progress' => $progress,
            'step' => $step
        ]);
    }

    private function cleanDatabase()
    {
        $currentUserId = auth()->id();

        try {
            // Deshabilitar foreign key checks para evitar errores de constraint
            DB::statement('SET FOREIGN_KEY_CHECKS=0');

            // PASO 1: Eliminar tablas dependientes primero (de hija a padre)
            // Esto asegura que no haya referencias huérfanas

            // Eliminar detalles de órdenes (tabla más dependiente)
            DB::table('order_details')->truncate();

            // Eliminar órdenes
            DB::table('orders')->truncate();

            // Eliminar imágenes polimórficas (pueden referenciar productos/categorías)
            DB::table('images')
                ->whereIn('model_type', [
                    'App\\Models\\Product',
                    'App\\Models\\Category',
                    'App\\Models\\User'
                ])
                ->delete();

            // PASO 2: Eliminar tablas principales

            // Productos (pueden tener relaciones con categorías)
            DB::table('products')->truncate();

            // Categorías
            DB::table('categories')->truncate();

            // Clientes
            DB::table('customers')->truncate();

            // PASO 3: Eliminar usuarios (EXCEPTO el actual)
            DB::table('users')
                ->where('id', '!=', $currentUserId)
                ->delete();

            // PASO 4: Resetear AUTO_INCREMENT de todas las tablas
            // Esto asegura que los IDs empiecen desde 1
            $tables = [
                'order_details',
                'orders',
                'images',
                'products',
                'categories',
                'customers'
            ];

            foreach ($tables as $table) {
                DB::statement("ALTER TABLE {$table} AUTO_INCREMENT = 1");
            }

            // PASO 5: Verificar que el usuario actual sigue existiendo
            $userExists = DB::table('users')->where('id', $currentUserId)->exists();

            if (!$userExists) {
                throw new \Exception('Error crítico: El usuario actual fue eliminado incorrectamente');
            }
        } catch (\Exception $e) {
            // Rehabilitar foreign keys antes de lanzar la excepción
            DB::statement('SET FOREIGN_KEY_CHECKS=1');

            Log::error('Error al limpiar base de datos', [
                'message' => $e->getMessage(),
                'user_id' => $currentUserId,
                'trace' => $e->getTraceAsString()
            ]);

            throw new \Exception('Error al limpiar la base de datos: ' . $e->getMessage());
        }

        // Rehabilitar foreign key checks
        DB::statement('SET FOREIGN_KEY_CHECKS=1');

        // Log de éxito
        Log::info('Base de datos limpiada exitosamente', [
            'user_id' => $currentUserId,
            'timestamp' => now()
        ]);
    }

    private function seedCategories()
    {
        $categories = [
            ['name' => 'Bebidas', 'order' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Hamburguesas', 'order' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Pizzas', 'order' => 3, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Tacos', 'order' => 4, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Cortes', 'order' => 5, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Postres', 'order' => 6, 'created_at' => now(), 'updated_at' => now()],
        ];

        // Inserción batch para mejor rendimiento
        DB::table('categories')->insert($categories);

        // Verificar que se insertaron correctamente
        $count = DB::table('categories')->count();
        if ($count !== count($categories)) {
            throw new \Exception("Error: Se esperaban {count($categories)} categorías pero se insertaron {$count}");
        }
    }

    private function seedProducts()
    {
        $now = now();
        $products = [
            // Bebidas
            ['code' => '001', 'name' => 'Cerveza Artesanal*', 'cost' => 25.00, 'price' => 45.00, 'price2' => 40.00, 'stock' => 100, 'minstock' => 10, 'category_id' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['code' => '002', 'name' => 'Refresco Cola', 'cost' => 12.00, 'price' => 25.00, 'price2' => 20.00, 'stock' => 150, 'minstock' => 20, 'category_id' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['code' => '003', 'name' => 'Agua Mineral', 'cost' => 10.00, 'price' => 20.00, 'price2' => 18.00, 'stock' => 200, 'minstock' => 30, 'category_id' => 1, 'created_at' => $now, 'updated_at' => $now],

            // Hamburguesas
            ['code' => '101', 'name' => 'Hamburguesa Clásica', 'cost' => 50.00, 'price' => 89.00, 'price2' => 80.00, 'stock' => 80, 'minstock' => 10, 'category_id' => 2, 'created_at' => $now, 'updated_at' => $now],
            ['code' => '102', 'name' => 'Hamburguesa BBQ', 'cost' => 55.00, 'price' => 99.00, 'price2' => 90.00, 'stock' => 75, 'minstock' => 10, 'category_id' => 2, 'created_at' => $now, 'updated_at' => $now],
            ['code' => '103', 'name' => 'Hamburguesa Vegetariana', 'cost' => 45.00, 'price' => 85.00, 'price2' => 75.00, 'stock' => 60, 'minstock' => 10, 'category_id' => 2, 'created_at' => $now, 'updated_at' => $now],

            // Pizzas
            ['code' => '201', 'name' => 'Pizza Margarita', 'cost' => 60.00, 'price' => 120.00, 'price2' => 110.00, 'stock' => 50, 'minstock' => 5, 'category_id' => 3, 'created_at' => $now, 'updated_at' => $now],
            ['code' => '202', 'name' => 'Pizza Pepperoni', 'cost' => 70.00, 'price' => 135.00, 'price2' => 125.00, 'stock' => 45, 'minstock' => 5, 'category_id' => 3, 'created_at' => $now, 'updated_at' => $now],
            ['code' => '203', 'name' => 'Pizza Hawaiana', 'cost' => 65.00, 'price' => 130.00, 'price2' => 120.00, 'stock' => 40, 'minstock' => 5, 'category_id' => 3, 'created_at' => $now, 'updated_at' => $now],

            // Tacos
            ['code' => '301', 'name' => 'Tacos al Pastor', 'cost' => 35.00, 'price' => 65.00, 'price2' => 60.00, 'stock' => 100, 'minstock' => 15, 'category_id' => 4, 'created_at' => $now, 'updated_at' => $now],
            ['code' => '302', 'name' => 'Tacos de Asada', 'cost' => 40.00, 'price' => 70.00, 'price2' => 65.00, 'stock' => 95, 'minstock' => 15, 'category_id' => 4, 'created_at' => $now, 'updated_at' => $now],
            ['code' => '303', 'name' => 'Tacos de Carnitas', 'cost' => 38.00, 'price' => 68.00, 'price2' => 63.00, 'stock' => 90, 'minstock' => 15, 'category_id' => 4, 'created_at' => $now, 'updated_at' => $now],

            // Cortes
            ['code' => '401', 'name' => 'Rib Eye Premium', 'cost' => 200.00, 'price' => 350.00, 'price2' => 320.00, 'stock' => 30, 'minstock' => 5, 'category_id' => 5, 'created_at' => $now, 'updated_at' => $now],
            ['code' => '402', 'name' => 'New York Strip', 'cost' => 180.00, 'price' => 320.00, 'price2' => 300.00, 'stock' => 25, 'minstock' => 5, 'category_id' => 5, 'created_at' => $now, 'updated_at' => $now],
            ['code' => '403', 'name' => 'T-Bone', 'cost' => 220.00, 'price' => 380.00, 'price2' => 350.00, 'stock' => 20, 'minstock' => 5, 'category_id' => 5, 'created_at' => $now, 'updated_at' => $now],

            // Postres
            ['code' => '501', 'name' => 'Cheesecake', 'cost' => 40.00, 'price' => 75.00, 'price2' => 70.00, 'stock' => 35, 'minstock' => 5, 'category_id' => 6, 'created_at' => $now, 'updated_at' => $now],
            ['code' => '502', 'name' => 'Brownie con Helado', 'cost' => 35.00, 'price' => 65.00, 'price2' => 60.00, 'stock' => 40, 'minstock' => 8, 'category_id' => 6, 'created_at' => $now, 'updated_at' => $now],
            ['code' => '503', 'name' => 'Flan Napolitano', 'cost' => 30.00, 'price' => 55.00, 'price2' => 50.00, 'stock' => 45, 'minstock' => 10, 'category_id' => 6, 'created_at' => $now, 'updated_at' => $now],
        ];

        // Inserción batch para mejor rendimiento
        DB::table('products')->insert($products);

        // Verificar que se insertaron correctamente
        $count = DB::table('products')->count();
        if ($count !== count($products)) {
            throw new \Exception("Error: Se esperaban " . count($products) . " productos pero se insertaron {$count}");
        }
    }

    private function seedCustomers()
    {
        $now = now();
        $customers = [
            ['name' => 'Juan Pérez', 'phone' => '4431234567', 'street' => 'Calle Principal', 'number' => '123', 'colony' => 'Centro', 'city' => 'Morelia', 'state' => 'Michoacán', 'zipcode' => '58000', 'country' => 'México', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'María García', 'phone' => '4432345678', 'street' => 'Av. Reforma', 'number' => '456', 'colony' => 'Chapultepec', 'city' => 'Morelia', 'state' => 'Michoacán', 'zipcode' => '58260', 'country' => 'México', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Carlos López', 'phone' => '4433456789', 'street' => 'Calz. Juárez', 'number' => '789', 'colony' => 'Villas del Pedregal', 'city' => 'Morelia', 'state' => 'Michoacán', 'zipcode' => '58140', 'country' => 'México', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Ana Martínez', 'phone' => '4434567890', 'street' => 'Blvd. García de León', 'number' => '321', 'colony' => 'Altozano', 'city' => 'Morelia', 'state' => 'Michoacán', 'zipcode' => '58090', 'country' => 'México', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Roberto Sánchez', 'phone' => '4435678901', 'street' => 'Av. Camelinas', 'number' => '654', 'colony' => 'Camelinas', 'city' => 'Morelia', 'state' => 'Michoacán', 'zipcode' => '58290', 'country' => 'México', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Laura Rodríguez', 'phone' => '4436789012', 'street' => 'Periférico Paseo', 'number' => '987', 'colony' => 'La Loma', 'city' => 'Morelia', 'state' => 'Michoacán', 'zipcode' => '58110', 'country' => 'México', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Pedro Ramírez', 'phone' => '4437890123', 'street' => 'Av. Madero', 'number' => '147', 'colony' => 'Industrial', 'city' => 'Morelia', 'state' => 'Michoacán', 'zipcode' => '58200', 'country' => 'México', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Sofia Hernández', 'phone' => '4438901234', 'street' => 'Av. del Valle', 'number' => '258', 'colony' => 'Residencial del Valle', 'city' => 'Morelia', 'state' => 'Michoacán', 'zipcode' => '58270', 'country' => 'México', 'created_at' => $now, 'updated_at' => $now],
        ];

        // Inserción batch para mejor rendimiento
        DB::table('customers')->insert($customers);

        // Verificar que se insertaron correctamente
        $count = DB::table('customers')->count();
        if ($count !== count($customers)) {
            throw new \Exception("Error: Se esperaban " . count($customers) . " clientes pero se insertaron {$count}");
        }
    }

    private function seedSales()
    {
        // Verificar que existen datos necesarios
        $customersCount = DB::table('customers')->count();
        $productsCount = DB::table('products')->count();

        if ($customersCount === 0) {
            throw new \Exception('No hay clientes en la base de datos para crear órdenes');
        }

        if ($productsCount === 0) {
            throw new \Exception('No hay productos en la base de datos para crear órdenes');
        }

        $customers = DB::table('customers')->select('id')->get()->pluck('id')->toArray();
        $products = DB::table('products')->select('id', 'price')->get();

        $ordersCreated = 0;
        $detailsCreated = 0;

        // Crear 20 órdenes de prueba
        for ($i = 0; $i < 20; $i++) {
            try {
                $customerId = $customers[array_rand($customers)];
                $numProducts = rand(1, 5);

                $total = 0;
                $items = 0;
                $createdAt = now()->subDays(rand(0, 30));

                // Crear la orden
                $orderId = DB::table('orders')->insertGetId([
                    'user_id' => auth()->id(),
                    'customer_id' => $customerId,
                    'total' => 0,
                    'shipping' => 0,
                    'items' => 0,
                    'discount' => 0,
                    'type' => 'POS',
                    'status' => 'Delivered',
                    'created_at' => $createdAt,
                    'updated_at' => $createdAt,
                ]);

                $ordersCreated++;

                // Preparar detalles para inserción batch
                $orderDetails = [];

                for ($j = 0; $j < $numProducts; $j++) {
                    $product = $products->random();
                    $quantity = rand(1, 3);
                    $price = $product->price;

                    $orderDetails[] = [
                        'order_id' => $orderId,
                        'product_id' => $product->id,
                        'quantity' => $quantity,
                        'price' => $price,
                        'changes' => null,
                        'created_at' => $createdAt,
                        'updated_at' => $createdAt,
                    ];

                    $total += ($price * $quantity);
                    $items += $quantity;
                }

                // Insertar detalles en batch
                DB::table('order_details')->insert($orderDetails);
                $detailsCreated += count($orderDetails);

                // Actualizar totales de la orden
                DB::table('orders')
                    ->where('id', $orderId)
                    ->update([
                        'total' => $total,
                        'items' => $items,
                        'updated_at' => $createdAt,
                    ]);
            } catch (\Exception $e) {
                Log::error("Error creando orden #{$i}", [
                    'message' => $e->getMessage(),
                    'trace' => $e->getTraceAsString()
                ]);
                throw new \Exception("Error al crear orden #{$i}: " . $e->getMessage());
            }
        }

        // Verificación final
        $finalOrdersCount = DB::table('orders')->count();
        $finalDetailsCount = DB::table('order_details')->count();

        if ($finalOrdersCount !== 20) {
            throw new \Exception("Error: Se esperaban 20 órdenes pero se crearon {$finalOrdersCount}");
        }

        Log::info('Órdenes creadas exitosamente', [
            'orders' => $ordersCreated,
            'details' => $detailsCreated
        ]);
    }

    #[Layout('layouts.admin')]
    public function render()
    {
        return view('livewire.system-reset', [
            'categoriesCount' => Category::count(),
            'productsCount' => Product::count(),
            'customersCount' => Customer::count(),
            'ordersCount' => Order::count(),
        ]);
    }
}
