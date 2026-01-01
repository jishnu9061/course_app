<?php

namespace App\Http\Controllers;

use App\Services\CartService;

use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CartController extends Controller
{
    protected $cartService;

    public function __construct(CartService $cartService)
    {
        $this->cartService = $cartService;
    }

    /**
     * Display the cart/checkout page.
     */
    public function checkout(): View
    {
        $items = $this->cartService->getCartItems();
        $total = $this->cartService->getTotal();
        return view('cart.checkout', compact('items', 'total'));
    }

    /**
     * Add a course to the cart.
     */
    public function add(int $courseId): RedirectResponse
    {
        $this->cartService->addToCart($courseId);
        return redirect()->back()->with('success', 'Course added to cart!');
    }

    /**
     * Remove a course from the cart.
     */
    public function remove(int $courseId): RedirectResponse
    {
        $this->cartService->removeFromCart($courseId);
        return redirect()->back()->with('success', 'Course removed from cart!');
    }

    /**
     * Complete the subscription (record purchase and clear cart).
     */
    public function checkoutComplete(): RedirectResponse
    {
        try {
            $this->cartService->checkout();
            return redirect()->route('dashboard.index')->with('success', 'Subscription completed successfully! Welcome to your courses.');
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['cart' => $e->getMessage()]);
        }
    }
}
