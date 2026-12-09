<?php

namespace App\Http\Controllers;

use App\Http\Requests\CartItemRequest;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(): View
    {
        $cartItems = CartItem::query()
            ->where('user_id', Auth::id())
            ->with('product.media')
            ->orderByDesc('id')
            ->get();

        // Ara toplama sadece satın alınabilir satırlar, ürünün o anki fiyatıyla girer
        $subtotal = 0;
        foreach ($cartItems as $cartItem) {
            if ($cartItem->unavailableReason() === null) {
                $subtotal += $cartItem->lineTotal();
            }
        }

        $addresses = Auth::user()->addresses()
            ->orderByDesc('is_default')
            ->orderByDesc('id')
            ->get();

        return view('cart', compact('cartItems', 'subtotal', 'addresses'));
    }

    public function store(Product $product): RedirectResponse
    {
        if (! $product->is_active || $product->stock < 1) {
            return redirect()
                ->back()
                ->with('error', trans('This product cannot be added to the cart.'));
        }

        $cartItem = CartItem::query()
            ->where('user_id', Auth::id())
            ->where('product_id', $product->id)
            ->first();

        // Ürün sepette yoksa yeni satır açılır, varsa adedi 1 artırılır
        if ($cartItem === null) {
            $cartItem = new CartItem([
                'user_id' => Auth::id(),
                'product_id' => $product->id,
                'quantity' => 0,
            ]);
        }

        if ($cartItem->quantity + 1 > $product->stock) {
            return redirect()
                ->back()
                ->with('error', trans('Only :count left in stock.', ['count' => $product->stock]));
        }

        $cartItem->quantity = $cartItem->quantity + 1;
        $cartItem->save();

        return redirect()
            ->back()
            ->with('status', trans('Product added to cart.'));
    }

    public function update(CartItemRequest $request, CartItem $cartItem): RedirectResponse
    {
        // Başka kullanıcının sepet satırı yokmuş gibi davranılır
        if ($cartItem->user_id !== Auth::id()) {
            abort(404);
        }

        $cartItem->update($request->validated());

        return redirect()->route('sepet');
    }

    public function destroy(CartItem $cartItem): RedirectResponse
    {
        // Başka kullanıcının sepet satırı yokmuş gibi davranılır
        if ($cartItem->user_id !== Auth::id()) {
            abort(404);
        }

        $cartItem->delete();

        return redirect()
            ->route('sepet')
            ->with('status', trans('Product removed from cart.'));
    }
}
