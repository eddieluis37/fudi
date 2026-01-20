<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Session;

/**
 * ========================================
 * CART SERVICE - Gestión del Carrito
 * ========================================
 * 
 * Service para manejar todas las operaciones del carrito de compras.
 * Utiliza sesión de Laravel para persistir el carrito entre requests.
 * 
 * @package App\Services
 * @version 2.0
 */
class Cart
{
    // ========================================
    // PROPIEDADES
    // ========================================

    /**
     * Colección que almacena los items del carrito
     */
    protected Collection $cart;

    /**
     * Clave de sesión donde se guarda el carrito
     */
    protected string $sessionKey = 'velocity_cart';

    // ========================================
    // CONSTRUCTOR
    // ========================================

    /**
     * Constructor - Inicializa el carrito desde la sesión
     */
    public function __construct()
    {
        if (Session::has($this->sessionKey)) {
            $this->cart = Session::get($this->sessionKey);
        } else {
            $this->cart = new Collection();
        }
    }

    // ========================================
    // MÉTODOS DE CONSULTA
    // ========================================

    /**
     * Obtiene el contenido completo del carrito ordenado por nombre
     * 
     * @return Collection
     */
    public function getContent(): Collection
    {
        return $this->cart->sortBy('name')->values();
    }

    /**
     * Verifica si existe un producto en el carrito
     * 
     * @param int $productId
     * @return bool
     */
    public function exists(int $productId): bool
    {
        return $this->cart->contains('id', $productId);
    }

    /**
     * Obtiene la cantidad de un producto específico en el carrito
     * 
     * @param int $productId
     * @return int
     */
    public function getProductQuantity(int $productId): int
    {
        $item = $this->cart->firstWhere('id', $productId);
        return $item ? $item->qty : 0;
    }

    /**
     * Obtiene el total de items (suma de cantidades)
     * 
     * @return int
     */
    public function getTotalItems(): int
    {
        return $this->cart->sum('qty');
    }

    /**
     * Obtiene el total de productos diferentes
     * 
     * @return int
     */
    public function getTotalProducts(): int
    {
        return $this->cart->count();
    }

    /**
     * Calcula el monto total del carrito
     * 
     * @return float
     */
    public function getTotalAmount(): float
    {
        $total = $this->cart->sum(function ($item) {
            return $item->price * $item->qty;
        });

        return round($total, 2);
    }

    /**
     * Verifica si el carrito está vacío
     * 
     * @return bool
     */
    public function isEmpty(): bool
    {
        return $this->cart->isEmpty();
    }

    // ========================================
    // MÉTODOS DE MODIFICACIÓN
    // ========================================

    /**
     * Agrega un producto al carrito
     * 
     * @param Product $product
     * @param int $quantity
     * @param string $changes
     * @return void
     * @throws \Exception
     */
    public function add(Product $product, int $quantity = 1, string $changes = ''): void
    {
        // Validar que el producto tenga stock suficiente
        if ($product->stock < $quantity) {
            throw new \Exception("Stock insuficiente. Disponible: {$product->stock}");
        }

        // Si ya existe, actualizar cantidad
        if ($this->exists($product->id)) {
            $this->updateQuantity($product->id, $quantity);
            return;
        }

        // Preparar item para el carrito
        $item = $this->prepareItem($product, $quantity, $changes);

        // Validar item antes de agregar
        $this->validateItem($item);

        // Agregar al carrito
        $this->cart->push($item);
        $this->save();
    }

    /**
     * Actualiza la cantidad de un producto (incrementa)
     * 
     * @param int $productId
     * @param int $quantity
     * @return void
     * @throws \Exception
     */
    public function updateQuantity(int $productId, int $quantity = 1): void
    {
        $item = $this->cart->firstWhere('id', $productId);

        if (!$item) {
            throw new \Exception("Producto no encontrado en el carrito");
        }

        // Obtener producto actual para validar stock
        $product = Product::find($productId);
        $newQuantity = $item->qty + $quantity;

        if ($product && $product->stock < $newQuantity) {
            throw new \Exception("Stock insuficiente. Disponible: {$product->stock}");
        }

        // Actualizar cantidad
        $item->qty = $newQuantity;
        $this->validateItem($item);

        $this->cart = $this->cart->map(function ($cartItem) use ($item) {
            return $cartItem->id === $item->id ? $item : $cartItem;
        });

        $this->save();
    }

    /**
     * Reemplaza la cantidad de un producto (establece cantidad exacta)
     * 
     * @param int $productId
     * @param int $quantity
     * @return void
     * @throws \Exception
     */
    public function setQuantity(int $productId, int $quantity): void
    {
        $item = $this->cart->firstWhere('id', $productId);

        if (!$item) {
            throw new \Exception("Producto no encontrado en el carrito");
        }

        // Si cantidad es 0 o negativa, eliminar
        if ($quantity <= 0) {
            $this->remove($productId);
            return;
        }

        // Validar stock disponible
        $product = Product::find($productId);
        if ($product && $product->stock < $quantity) {
            throw new \Exception("Stock insuficiente. Disponible: {$product->stock}");
        }

        // Actualizar cantidad
        $item->qty = $quantity;
        $this->validateItem($item);

        $this->cart = $this->cart->map(function ($cartItem) use ($item) {
            return $cartItem->id === $item->id ? $item : $cartItem;
        });

        $this->save();
    }

    /**
     * Decrementa la cantidad de un producto
     * 
     * @param int $productId
     * @param int $quantity
     * @return void
     */
    public function decreaseQuantity(int $productId, int $quantity = 1): void
    {
        $item = $this->cart->firstWhere('id', $productId);

        if (!$item) {
            return;
        }

        $newQuantity = $item->qty - $quantity;

        // Si la cantidad llega a 0 o menos, eliminar
        if ($newQuantity <= 0) {
            $this->remove($productId);
            return;
        }

        // Actualizar cantidad
        $item->qty = $newQuantity;

        $this->cart = $this->cart->map(function ($cartItem) use ($item) {
            return $cartItem->id === $item->id ? $item : $cartItem;
        });

        $this->save();
    }

    /**
     * Agrega o actualiza modificaciones/cambios de un producto
     * 
     * @param int $productId
     * @param string $changes
     * @return void
     * @throws \Exception
     */
    public function setChanges(int $productId, string $changes): void
    {
        $item = $this->cart->firstWhere('id', $productId);

        if (!$item) {
            throw new \Exception("Producto no encontrado en el carrito");
        }

        // Actualizar cambios
        $item->changes = trim($changes);

        $this->cart = $this->cart->map(function ($cartItem) use ($item) {
            return $cartItem->id === $item->id ? $item : $cartItem;
        });

        $this->save();
    }

    /**
     * Elimina las modificaciones de un producto
     * 
     * @param int $productId
     * @return void
     */
    public function clearChanges(int $productId): void
    {
        $this->setChanges($productId, '');
    }

    /**
     * Elimina un producto del carrito
     * 
     * @param int $productId
     * @return void
     */
    public function remove(int $productId): void
    {
        $this->cart = $this->cart->reject(function ($item) use ($productId) {
            return $item->id === $productId;
        });

        $this->save();
    }

    /**
     * Vacía completamente el carrito
     * 
     * @return void
     */
    public function clear(): void
    {
        $this->cart = new Collection();
        $this->save();
    }

    // ========================================
    // MÉTODOS PRIVADOS
    // ========================================

    /**
     * Guarda el carrito en la sesión
     * 
     * @return void
     */
    protected function save(): void
    {
        Session::put($this->sessionKey, $this->cart);
        Session::save();
    }

    /**
     * Prepara un item para agregar al carrito
     * 
     * @param Product $product
     * @param int $quantity
     * @param string $changes
     * @return object
     */
    protected function prepareItem(Product $product, int $quantity, string $changes): object
    {
        return (object) [
            'id' => $product->id,
            'name' => $product->name,
            'code' => $product->code,
            'price' => $product->price,
            'qty' => $quantity,
            'changes' => trim($changes),
            'image' => $product->img ?? null,
            'category' => $product->category->name ?? 'Sin categoría',
            'stock' => $product->stock
        ];
    }

    /**
     * Valida un item antes de agregarlo/actualizarlo
     * 
     * @param object $item
     * @return void
     * @throws \Exception
     */
    protected function validateItem(object $item): void
    {
        $validator = Validator::make((array) $item, [
            'id' => 'required|integer',
            'name' => 'required|string|max:100',
            'price' => 'required|numeric|min:0',
            'qty' => 'required|integer|min:1',
        ]);

        if ($validator->fails()) {
            throw new \Exception($validator->errors()->first());
        }
    }

    // ========================================
    // MÉTODOS ESTÁTICOS DE UTILIDAD
    // ========================================

    /**
     * Obtiene una instancia del carrito
     * 
     * @return static
     */
    public static function instance(): static
    {
        return new static();
    }

    /**
     * Obtiene el contenido del carrito como array
     * 
     * @return array
     */
    public function toArray(): array
    {
        return $this->cart->toArray();
    }

    /**
     * Obtiene un resumen del carrito
     * 
     * @return array
     */
    public function getSummary(): array
    {
        return [
            'items' => $this->getTotalItems(),
            'products' => $this->getTotalProducts(),
            'total' => $this->getTotalAmount(),
            'isEmpty' => $this->isEmpty()
        ];
    }

    /**
     * Valida el stock de todos los productos del carrito
     * 
     * @return array Array con productos sin stock suficiente
     */
    public function validateStock(): array
    {
        $productsWithIssues = [];

        foreach ($this->cart as $item) {
            $product = Product::find($item->id);

            if (!$product) {
                $productsWithIssues[] = [
                    'product' => $item->name,
                    'issue' => 'Producto no encontrado'
                ];
                continue;
            }

            if ($product->stock < $item->qty) {
                $productsWithIssues[] = [
                    'product' => $item->name,
                    'requested' => $item->qty,
                    'available' => $product->stock,
                    'issue' => "Stock insuficiente"
                ];
            }
        }

        return $productsWithIssues;
    }
}
