<?php

namespace App\Traits;

use App\Models\Product;
use App\Services\Cart;

/**
 * ========================================
 * CART TRAIT - Funciones de Carrito
 * ========================================
 * 
 * Trait para facilitar el uso del Cart Service desde componentes Livewire.
 * Proporciona métodos wrapper con notificaciones automáticas.
 * 
 * @package App\Traits
 * @version 2.0
 */
trait CartTrait
{
    // ========================================
    // MÉTODOS DE CONSULTA
    // ========================================

    /**
     * Obtiene el contenido completo del carrito
     * 
     * @return \Illuminate\Support\Collection
     */
    public function getCartContent()
    {
        return Cart::instance()->getContent();
    }

    /**
     * Obtiene el total del carrito
     * 
     * @return float
     */
    public function getCartTotal(): float
    {
        return Cart::instance()->getTotalAmount();
    }

    /**
     * Obtiene el total de items (suma de cantidades)
     * 
     * @return int
     */
    public function getCartItems(): int
    {
        return Cart::instance()->getTotalItems();
    }

    /**
     * Obtiene el total de productos diferentes
     * 
     * @return int
     */
    public function getCartProducts(): int
    {
        return Cart::instance()->getTotalProducts();
    }

    /**
     * Verifica si existe un producto en el carrito
     * 
     * @param int $productId
     * @return bool
     */
    public function isInCart(int $productId): bool
    {
        return Cart::instance()->exists($productId);
    }

    /**
     * Obtiene la cantidad de un producto en el carrito
     * 
     * @param int $productId
     * @return int
     */
    public function getProductQty(int $productId): int
    {
        return Cart::instance()->getProductQuantity($productId);
    }

    /**
     * Verifica si el carrito está vacío
     * 
     * @return bool
     */
    public function isCartEmpty(): bool
    {
        return Cart::instance()->isEmpty();
    }

    /**
     * Obtiene un resumen del carrito
     * 
     * @return array
     */
    public function getCartSummary(): array
    {
        return Cart::instance()->getSummary();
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
     */
    public function addToCart(Product $product, int $quantity = 1, string $changes = ''): void
    {
        try {
            $cart = Cart::instance();

            if ($cart->exists($product->id)) {
                $cart->updateQuantity($product->id, $quantity);
                $this->notifySuccess('Cantidad actualizada');
            } else {
                $cart->add($product, $quantity, $changes);
                $this->notifySuccess("{$product->name} agregado al carrito");
            }
        } catch (\Exception $e) {
            $this->notifyError($e->getMessage());
        }
    }

    /**
     * Actualiza la cantidad de un producto (incrementa)
     * 
     * @param Product $product
     * @param int $quantity
     * @return void
     */
    public function incrementCartQty(Product $product, int $quantity = 1): void
    {
        try {
            Cart::instance()->updateQuantity($product->id, $quantity);
            $this->notifySuccess('Cantidad actualizada');
        } catch (\Exception $e) {
            $this->notifyError($e->getMessage());
        }
    }

    /**
     * Establece una cantidad exacta para un producto
     * 
     * @param int $productId
     * @param int $quantity
     * @return void
     */
    public function setCartQty(int $productId, int $quantity): void
    {
        try {
            if ($quantity <= 0) {
                Cart::instance()->remove($productId);
                $this->notifySuccess('Producto eliminado');
            } else {
                Cart::instance()->setQuantity($productId, $quantity);
                $this->notifySuccess('Cantidad actualizada');
            }
        } catch (\Exception $e) {
            $this->notifyError($e->getMessage());
        }
    }

    /**
     * Decrementa la cantidad de un producto
     * 
     * @param int $productId
     * @param int $quantity
     * @return void
     */
    public function decrementCartQty(int $productId, int $quantity = 1): void
    {
        try {
            Cart::instance()->decreaseQuantity($productId, $quantity);
            $this->notifySuccess('Cantidad actualizada');
        } catch (\Exception $e) {
            $this->notifyError($e->getMessage());
        }
    }

    /**
     * Agrega o actualiza modificaciones de un producto
     * 
     * @param int $productId
     * @param string $changes
     * @return void
     */
    public function setCartChanges(int $productId, string $changes): void
    {
        try {
            Cart::instance()->setChanges($productId, $changes);
            $this->notifySuccess('Cambios guardados');
        } catch (\Exception $e) {
            $this->notifyError($e->getMessage());
        }
    }

    /**
     * Elimina las modificaciones de un producto
     * 
     * @param int $productId
     * @return void
     */
    public function clearCartChanges(int $productId): void
    {
        try {
            Cart::instance()->clearChanges($productId);
            $this->notifySuccess('Cambios eliminados');
        } catch (\Exception $e) {
            $this->notifyError($e->getMessage());
        }
    }

    /**
     * Elimina un producto del carrito
     * 
     * @param int $productId
     * @return void
     */
    public function removeFromCart(int $productId): void
    {
        Cart::instance()->remove($productId);
        $this->notifySuccess('Producto eliminado del carrito');
    }

    /**
     * Vacía completamente el carrito
     * 
     * @return void
     */
    public function clearCart(): void
    {
        Cart::instance()->clear();
        $this->notifySuccess('Carrito limpiado');
    }

    // ========================================
    // VALIDACIONES
    // ========================================

    /**
     * Valida el stock de todos los productos del carrito
     * 
     * @return array
     */
    public function validateCartStock(): array
    {
        return Cart::instance()->validateStock();
    }

    /**
     * Valida que el carrito no esté vacío
     * 
     * @return bool
     */
    public function validateCartNotEmpty(): bool
    {
        if ($this->isCartEmpty()) {
            $this->notifyError('El carrito está vacío');
            return false;
        }
        return true;
    }

    // ========================================
    // NOTIFICACIONES
    // ========================================

    /**
     * Envía una notificación de éxito
     * 
     * @param string $message
     * @return void
     */
    protected function notifySuccess(string $message): void
    {
        $this->dispatch('notify', [
            'type' => 'success',
            'message' => $message
        ]);
    }

    /**
     * Envía una notificación de error
     * 
     * @param string $message
     * @return void
     */
    protected function notifyError(string $message): void
    {
        $this->dispatch('notify', [
            'type' => 'error',
            'message' => $message
        ]);
    }

    /**
     * Envía una notificación de advertencia
     * 
     * @param string $message
     * @return void
     */
    protected function notifyWarning(string $message): void
    {
        $this->dispatch('notify', [
            'type' => 'warning',
            'message' => $message
        ]);
    }

    /**
     * Envía una notificación de información
     * 
     * @param string $message
     * @return void
     */
    protected function notifyInfo(string $message): void
    {
        $this->dispatch('notify', [
            'type' => 'info',
            'message' => $message
        ]);
    }
}
