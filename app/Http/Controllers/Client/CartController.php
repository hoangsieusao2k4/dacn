<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\ProductVariant;
use Illuminate\Http\Request;

class CartController extends Controller
{
    //
    protected function getCart(Request $request): Cart
    {
        if ($request->user()) {
            $cart = Cart::firstOrCreate(
                ['user_id' => $request->user()->id],
                []
            );

            // merge guest cart if exists
            $sessionId = session()->getId();
            if ($guestCart = Cart::where('session_id', $sessionId)->first()) {
                if ($guestCart->id !== $cart->id) {
                    foreach ($guestCart->items as $item) {
                        $existing = $cart->items()->where('product_variant_id', $item->product_variant_id)->first();
                        if ($existing) {
                            $existing->quantity += $item->quantity;
                            $existing->save();
                        } else {
                            $cart->items()->create($item->toArray());
                        }
                    }
                    $guestCart->delete();
                }
            }
        } else {
            $sessionId = session()->getId();
            $cart = Cart::firstOrCreate(['session_id' => $sessionId]);
        }

        $cart->load('items');
        return $cart;
    }

    public function add(Request $request)
    {
        $request->validate([
            'variant_id' => 'required|exists:product_variants,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $variant = ProductVariant::with('product', 'product.images')->findOrFail($request->variant_id);
        $product = $variant->product;

        // (optional) check stock if you have stock field
        if (isset($variant->stock) && $variant->stock < $request->quantity) {
            return response()->json(['message' => 'Không đủ tồn kho'], 422);
        }

        $cart = $this->getCart($request);

        $item = $cart->items()->where('product_variant_id', $variant->id)->first();

        $snapshot = [
            'product_id' => $product->id,
            'product_variant_id' => $variant->id,
            'name' => $product->name,
            'size' => $variant->size,
            'color' => $variant->color,
            'price' => $variant->price,
            'image' => optional($product->images->first())->image_path,
        ];

        if ($item) {
            $item->quantity += $request->quantity;
            $item->save();
        } else {
            $cart->items()->create(array_merge($snapshot, ['quantity' => $request->quantity]));
        }

        return response()->json([
            'message' => 'Đã thêm vào giỏ hàng',
            'cart' => $cart->fresh()->load('items'),
        ]);
    }

    public function view(Request $request)
    {
        $cart = $this->getCart($request);
        $total = $cart->items->reduce(fn($carry, $it) => $carry + $it->price * $it->quantity, 0);
        return view('client.cart.view', compact('cart', 'total'));
    }

    public function updateItem(Request $request, $itemId)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $cart = $this->getCart($request);
        $item = $cart->items()->findOrFail($itemId);

        // kiểm tra tồn kho nếu có
        if ($item->product_variant_id) {
            $variant = ProductVariant::find($item->product_variant_id);
            if ($variant && isset($variant->stock) && $variant->stock < $request->quantity) {
                return response()->json(['message' => 'Không đủ tồn kho'], 422);
            }
        }

        $item->quantity = $request->quantity;
        $item->save();
        return response()->json(['message' => 'Cập nhật thành công', 'item' => $item]);
    }

    public function removeItem(Request $request, $itemId)
    {
        $cart = $this->getCart($request);
        $item = $cart->items()->findOrFail($itemId);
        $item->delete();

        return response()->json(['message' => 'Đã xóa', 'cart' => $cart->fresh()->load('items')]);
    }
}
