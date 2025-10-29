<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Coupon;
use App\Models\ProductVariant;
use Carbon\Carbon;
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
        $coupons = Coupon::where('status', 1)
            ->where('end_date', '>=', Carbon::now())
            ->orderBy('created_at', 'desc')
            ->get();
        $appliedCouponCode = session('applied_coupon');
        $discountAmount = session('discount_amount', 0);

        if ($appliedCouponCode && $discountAmount > 0) {
            $total = max($total - $discountAmount, 0);
        }
        return view('client.cart.view', compact('cart', 'total', 'coupons'));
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
    public function applyCoupon(Request $request)
    {
        $couponCode = $request->input('coupon');
        $cart = auth()->user()->cart()->with('items')->first(); // hoặc session nếu chưa login

        if (!$cart || $cart->items->isEmpty()) {
            return response()->json(['message' => 'Giỏ hàng trống'], 400);
        }

        $coupon = Coupon::where('code', $couponCode)
            ->where('status', 1)
            ->where('end_date', '>=', Carbon::now())
            ->first();

        if (!$coupon) {
            return response()->json(['message' => 'Mã giảm giá không hợp lệ hoặc đã hết hạn'], 400);
        }

        $total = $cart->items->sum(function ($item) {
            return $item->price * $item->quantity;
        });

        // Kiểm tra đơn tối thiểu
        if ($coupon->min_order_amount && $total < $coupon->min_order_amount) {
            return response()->json([
                'message' => 'Đơn hàng của bạn chưa đạt mức tối thiểu để áp dụng mã này.'
            ], 400);
        }

        // Tính giảm
        $discount = 0;
        if ($coupon->type === 'percent') {
            $discount = $total * ($coupon->value / 100);
            if ($coupon->max_discount) {
                $discount = min($discount, $coupon->max_discount);
            }
        } else {
            $discount = $coupon->value;
        }

        $newTotal = max($total - $discount, 0);

        // Có thể lưu lại coupon đã chọn vào session (để giữ khi checkout)
        session([
            'applied_coupon' => $couponCode,
            'discount_amount' => $discount,
            'total_after_discount' => $newTotal,

        ]);

        return response()->json([
            'success' => true,
            'message' => 'Áp dụng mã giảm giá thành công!',
            'discount' => $discount,
            'total' => $newTotal
        ]);
    }
    public function summary(Request $request)
    {
        $cart = $this->getCart($request);

        $total = $cart->items->sum(fn($it) => $it->price * $it->quantity);
        $couponCode = session('applied_coupon');
        $discount = session('discount_amount', 0);

        // Nếu có coupon, kiểm tra lại tính hợp lệ
        if ($couponCode) {
            $coupon = Coupon::where('code', $couponCode)
                ->where('status', 1)
                ->where('end_date', '>=', now())
                ->first();

            if (!$coupon) {
                // Voucher hết hạn hoặc không còn hợp lệ → xóa
                session()->forget(['applied_coupon', 'discount_amount', 'total_after_discount']);
                $discount = 0;
                $couponCode = null;
            } else {
                // Tính lại giảm
                if ($coupon->type === 'percent') {
                    $discount = $total * ($coupon->value / 100);
                    if ($coupon->max_discount) {
                        $discount = min($discount, $coupon->max_discount);
                    }
                } else {
                    $discount = $coupon->value;
                }

                // Nếu không đạt min order → hủy luôn
                if ($coupon->min_order_amount && $total < $coupon->min_order_amount) {
                    session()->forget(['applied_coupon', 'discount_amount', 'total_after_discount']);
                    $discount = 0;
                    $couponCode = null;
                } else {
                    session([
                        'discount_amount' => $discount,
                        'total_after_discount' => max($total - $discount, 0),
                    ]);
                }
            }
        }

        $totalAfter = max($total - $discount, 0);

        return response()->json([
            'total' => $total,
            'discount' => $discount,
            'total_after_discount' => $totalAfter,
            'coupon' => $couponCode,
        ]);
    }
}
