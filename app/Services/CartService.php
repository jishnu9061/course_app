<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\Course;
use App\Models\Order;
use App\Models\OrderItem;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CartService
{
    /**
     * Get the current user's cart or create one.
     */
    public function getOrCreateCart(): Cart
    {
        return Cart::firstOrCreate(['user_id' => Auth::id()]);
    }

    /**
     * Add a course to the cart.
     */
    public function addToCart(int $courseId, int $quantity = 1): void
    {
        $cart = $this->getOrCreateCart();
        $course = Course::findOrFail($courseId);

        $cartItem = $cart->cartItems()->where('course_id', $courseId)->first();

        if ($cartItem) {
            $cartItem->increment('quantity', $quantity);
        } else {
            $cart->cartItems()->create([
                'course_id' => $courseId,
                'quantity' => $quantity,
                'price' => $course->price,
            ]);
        }
    }

    /**
     * Get the total price of all items in the cart.
     */
    public function getTotal(): float
    {
        $cart = $this->getOrCreateCart();
        return (float) $cart->cartItems()->sum(DB::raw('price * quantity'));
    }

    /**
     * Get all items in the cart with their associated courses.
     */
    public function getCartItems()
    {
        return $this->getOrCreateCart()->cartItems()->with('course')->get();
    }

    /**
     * Remove a course from the cart.
     */
    public function removeFromCart(int $courseId): void
    {
        $cart = $this->getOrCreateCart();
        $cart->cartItems()->where('course_id', $courseId)->delete();
    }

    /**
     * Process the checkout: create order and clear cart.
     */
    public function checkout(): Order
    {
        return DB::transaction(function () {
            $cart = $this->getOrCreateCart();
            $items = $cart->cartItems;

            if ($items->isEmpty()) {
                throw new \Exception("Cart is empty");
            }

            $order = Order::create([
                'user_id' => Auth::id(),
                'total_price' => $this->getTotal(),
                'status' => 'completed',
            ]);

            foreach ($items as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'course_id' => $item->course_id,
                    'price' => $item->price,
                    'quantity' => $item->quantity,
                ]);
            }

            $this->clearCart();

            return $order;
        });
    }

    /**
     * Clear all items from the current user's cart.
     */
    public function clearCart(): void
    {
        $cart = $this->getOrCreateCart();
        $cart->cartItems()->delete();
    }
}
