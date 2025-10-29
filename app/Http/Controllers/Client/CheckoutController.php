<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use App\Models\OrderItem;
use App\Models\ProductVariant;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    //
    public function index(Request $request)
    {
        $cart = Cart::with('items.product')->where('user_id', auth()->id())->first();

        if (!$cart || $cart->items->isEmpty()) {
            return redirect()->route('cart.view')->with('error', 'Giỏ hàng của bạn đang trống.');
        }

        // Lấy thông tin mã giảm giá từ session (do CartController lưu)
        $couponCode = session('applied_coupon');
        $discount = session('discount_amount', 0);
        $totalAfter = session('total_after_discount');

        // Tính lại tổng phụ
        $subtotal = $cart->items->sum(fn($i) => $i->price * $i->quantity);

        // Nếu total_after_discount không có thì tự tính lại
        if (!$totalAfter) {
            $totalAfter = max($subtotal - $discount, 0);
        }

        return view('client.checkout.checkout', [
            'cart' => $cart,
            'subtotal' => $subtotal,
            'discount' => $discount,
            'total' => $totalAfter,
            'couponCode' => $couponCode,
        ]);
    }
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:50',
            'address' => 'required|string|max:1000',
            'payment_method' => 'required|in:cod,vnpay,casso',
        ]);

        $user = auth()->user();
        $cart = Cart::with('items')->where('user_id', $user->id)->firstOrFail();

        if ($cart->items->isEmpty()) {
            return redirect()->back()->with('error', 'Giỏ hàng trống.');
        }

        $subtotal = $cart->items->sum(fn($it) => $it->price * $it->quantity);
        $discount = session('discount_amount', 0);
        $finalTotal = max($subtotal - $discount, 0);

        DB::beginTransaction();
        try {
            // Tạo mã đơn hàng duy nhất
            do {
                $orderCode = 'ORD-' . strtoupper(Str::random(8));
            } while (Order::where('order_code', $orderCode)->exists());

            $order = Order::create([
                'user_id' => $user->id,
                'order_code' => $orderCode,
                'status' => 'pending',
                'total_price' => $finalTotal,
                'shipping_address' => $request->address,
                'receiver_name' => $request->name,
                'phone' => $request->phone,
                'payment_method' => $request->payment_method,
                'payment_status' => 'unpaid',
            ]);

            // Lưu order items (đơn giản theo schema hiện có)
            foreach ($cart->items as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'product_variant_id' => $item->product_variant_id,
                    'quantity' => $item->quantity,
                    'price' => $item->price,
                ]);

                // Giảm tồn kho nếu bạn quản lý stock trên ProductVariant
                if ($item->product_variant_id) {
                    $variant = ProductVariant::find($item->product_variant_id);
                    if ($variant && isset($variant->stock)) {
                        // tránh số âm
                        $variant->stock = max(0, $variant->stock - $item->quantity);
                        $variant->save();
                    }
                }
            }

            // Nếu bạn muốn clear cart ngay khi tạo order (thường làm) — xóa tất cả item
            $cart->items()->delete();

            DB::commit();
            session()->forget(['applied_coupon', 'discount_amount', 'total_after_discount']);
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('Checkout store error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Tạo đơn hàng thất bại. Vui lòng thử lại.');
        }

        // Xử lý theo phương thức thanh toán
        if ($order->payment_method === 'cod') {
            // COD: order đã tạo thành công, trả về trang thành công
            return redirect()->route('checkout.success', $order->id)
                ->with('success', 'Đặt hàng thành công. Vui lòng chuẩn bị thanh toán khi nhận hàng.');
        }

        if ($order->payment_method === 'vnpay') {
            return $this->redirectToVNPay($order);
        }

        // casso
        if ($order->payment_method === 'casso') {
            // Sinh payment_code để khách ghi nội dung chuyển khoản / đối soát
            $paymentCode = 'PAY' . strtoupper(Str::random(6)) . '-' . $order->id;
            $order->payment_code = $paymentCode;
            $order->save();

            // hiển thị QR / info cho khách
            return $this->showCassoQR($order);
        }

        // fallback
        return redirect()->route('checkout.index')->with('error', 'Phương thức thanh toán không hợp lệ.');
    }

    /** ----------------------------
     * VNPay helpers
     * ---------------------------- */
    private function redirectToVNPay(Order $order)
    {
        // --- 1️⃣ Cấu hình cơ bản ---
        $vnp_Url = "https://sandbox.vnpayment.vn/paymentv2/vpcpay.html";
        $vnp_Returnurl = route('vnpay.return'); // ✅ URL return đúng domain thật
        $vnp_TmnCode = env('VNP_TMN_CODE', 'HSCLHHWX');
        $vnp_HashSecret = env('VNP_HASH_SECRET', '0NJMWF5136N13WH87X9943MO0MYTOKZD');

        // --- 2️⃣ Dữ liệu đơn hàng ---
        $vnp_TxnRef = $order->order_code; // mã giao dịch (nên là duy nhất)
        $vnp_OrderInfo = "Thanh toán đơn hàng " . $order->order_code;
        $vnp_OrderType = "billpayment";
        $vnp_Amount = (int)($order->total_price * 100);
        $vnp_Locale = "vn";
        $vnp_BankCode = "NCB"; // hoặc để trống nếu muốn chọn sau
        $vnp_IpAddr = request()->ip();

        // --- 3️⃣ Dữ liệu gửi đi ---
        $inputData = [
            "vnp_Version" => "2.1.0",
            "vnp_TmnCode" => $vnp_TmnCode,
            "vnp_Amount" => $vnp_Amount,
            "vnp_Command" => "pay",
            "vnp_CreateDate" => now()->format('YmdHis'),
            "vnp_CurrCode" => "VND",
            "vnp_IpAddr" => $vnp_IpAddr,
            "vnp_Locale" => $vnp_Locale,
            "vnp_OrderInfo" => $vnp_OrderInfo,
            "vnp_OrderType" => $vnp_OrderType,
            "vnp_ReturnUrl" => $vnp_Returnurl,
            "vnp_TxnRef" => $vnp_TxnRef,
        ];

        if (!empty($vnp_BankCode)) {
            $inputData['vnp_BankCode'] = $vnp_BankCode;
        }

        // --- 4️⃣ Sắp xếp key theo A-Z ---
        ksort($inputData);

        // --- 5️⃣ Build hashData & query chính xác như bản bạn chạy được ---
        $hashdata = "";
        $query = "";
        $i = 0;
        foreach ($inputData as $key => $value) {
            if ($i == 1) {
                $hashdata .= '&' . urlencode($key) . "=" . urlencode($value);
            } else {
                $hashdata .= urlencode($key) . "=" . urlencode($value);
                $i = 1;
            }
            $query .= urlencode($key) . "=" . urlencode($value) . '&';
        }

        // --- 6️⃣ Tạo secure hash & URL ---
        $vnp_SecureHash = hash_hmac('sha512', $hashdata, $vnp_HashSecret);
        $vnp_Url .= "?" . $query . "vnp_SecureHash=" . $vnp_SecureHash;

        // --- 7️⃣ Debug log để kiểm tra nếu lỗi ---
        Log::info('VNPay URL:', [$vnp_Url]);
        Log::info('Hash Data:', [$hashdata]);
        Log::info('Hash:', [$vnp_SecureHash]);

        // --- 8️⃣ Redirect sang VNPay ---
        return redirect($vnp_Url);
    }



    // User được redirect về đây (sau khi thanh toán xong trên VNPAY)
    public function vnpayReturn(Request $request)
    {
        $vnp_ResponseCode = $request->get('vnp_ResponseCode');
        $vnp_TxnRef = $request->get('vnp_TxnRef'); // order_code
        $vnp_TransactionNo = $request->get('vnp_TransactionNo');

        $order = Order::where('order_code', $vnp_TxnRef)->first();
        if (!$order) {
            return redirect()->route('checkout.index')->with('error', 'Đơn hàng không tồn tại.');
        }

        // Check response code 00 = success (VNPay)
        if ($vnp_ResponseCode === "00") {
            $order->update([
                'payment_status' => 'paid',
                'transaction_code' => $vnp_TransactionNo,
                'paid_at' => Carbon::now(),
                'status' => 'processing',
            ]);
            return redirect()->route('checkout.success', $order->id)->with('success', 'Thanh toán VNPay thành công.');
        }

        return redirect()->route('checkout.index')->with('error', 'Thanh toán VNPay thất bại hoặc bị hủy.');
    }

    // (Optional) VNPay IPN (server-server) — xử lý tương tự vnpayReturn, phải verify secure hash từ VNPay
    public function vnpayIpn(Request $request)
    {
        // TODO: implement IPN verification per VNPay docs (validate secure hash, response code,...)
        // update order accordingly and return JSON 200
        return response('OK', 200);
    }

    /** ----------------------------
     * Casso (VietQR) helpers
     * ---------------------------- */
    private function showCassoQR(Order $order)
    {
        $returnUrl = route('checkout.success', $order->id);

        // Thông tin ngân hàng (bạn đổi theo tài khoản shop)
        $bankAccount = env('CASSO_BANK_ACCOUNT', '0865312858');
        $bankName = env('CASSO_BANK_NAME', 'MB Bank');
        $accountName = env('CASSO_ACCOUNT_NAME', 'Công ty ABC');

        // Ví dụ tạo link ảnh QR nhanh (vietqr.io)
        // Lưu ý: Bạn có thể tích hợp tạo VietQR chuẩn nếu cần.
        $amount = $order->total_price;
        $description = $order->payment_code ?? $order->order_code;
        // NOTE: dịch vụ vietqr.io cho phép tạo ảnh tĩnh theo kiểu: https://img.vietqr.io/image/{bankCode}-{accountNumber}-compact2.jpg?amount=...
        // Tuy nhiên tuỳ ngân hàng, bạn có thể dùng API Casso để tạo QR chính xác. Dưới đây là ví dụ nhanh:
        $vietQrImg = "https://img.vietqr.io/image/MB-{$bankAccount}-compact2.jpg?amount={$amount}&addInfo=" . urlencode($description);

        // View hiển thị QR (bạn tạo view client.checkout.qr)
        return view('client.checkout.qr', compact('order', 'bankName', 'accountName', 'bankAccount', 'vietQrImg', 'returnUrl'));
    }
    public function cassoWebhook(Request $request)
    {
        $secret = "pbeMNVZaVVErjQAYZJCSqUHNJVDEsfKaqJatMhgiPjIG7wm1NZXvdmeoKQaqSt6B";
        $headerSignature = $request->header('x-casso-signature');
        $bodyArray = json_decode(file_get_contents('php://input'), true); // payload dạng array
        Log::info('📩 Raw body array:', $bodyArray);

        if (!$headerSignature) {
            return response()->json(['message' => 'Missing signature'], 400);
        }

        // Lấy timestamp và signature từ header
        if (!preg_match('/t=(\d+),v1=([a-f0-9]+)/', $headerSignature, $matches)) {
            return response()->json(['message' => 'Invalid signature format'], 400);
        }

        $timestamp = $matches[1];
        $signatureFromHeader = $matches[2];

        // ✅ Sắp xếp key theo alphabet
        $sortedData = $this->sortObjDataByKey($bodyArray);

        // ✅ Encode JSON giống Casso (không escape dấu /)
        $messageToSign = $timestamp . '.' . json_encode($sortedData, JSON_UNESCAPED_SLASHES);

        // ✅ Tạo chữ ký chuẩn
        $calculatedSignature = hash_hmac('sha512', $messageToSign, $secret);

        Log::info('🔹 Timestamp: ' . $timestamp);
        Log::info('🔹 Message to sign: ' . $messageToSign);
        Log::info('🔹 Calculated Signature: ' . $calculatedSignature);
        Log::info('🔹 Signature from header: ' . $signatureFromHeader);

        // ✅ So sánh chữ ký
        if (!hash_equals($calculatedSignature, $signatureFromHeader)) {
            Log::warning('❌ Signature mismatch.');
            return response()->json(['status' => 'invalid signature'], 200); // trả 200 để Casso không retry
        }

        Log::info('✅ Webhook verified successfully.');

        // ===============================
        // 🔹 BẮT ĐẦU XỬ LÝ ĐƠN HÀNG
        // ===============================
        try {
            $transaction = $bodyArray['data'] ?? null;

            if (!$transaction) {
                Log::warning('⚠️ Không có dữ liệu transaction.');
                return response()->json(['message' => 'No transaction data'], 400);
            }

            $amount = $transaction['amount'] ?? 0;
            $reference = $transaction['reference'] ?? null;
            $description = $transaction['description'] ?? null;

            Log::info("💵 Nhận giao dịch: {$reference} | Số tiền: {$amount}");

            // 🔍 Tìm đơn hàng đang chờ thanh toán
            $order = Order::where('status', 'pending')
                ->where('total_price', $amount)
                ->latest()
                ->first();

            if (!$order) {
                Log::warning("⚠️ Không tìm thấy đơn hàng khớp với số tiền: {$amount}");
                return response()->json(['message' => 'Order not found'], 404);
            }

            // ✅ Cập nhật trạng thái đơn hàng
            $order->update([
                'payment_status' => 'paid',
                'transaction_id' => $reference,
                'paid_at' => now(),
            ]);
            session(['success_url' => route('checkout.success', $order->id)]);


            Log::info("✅ Đơn hàng #{$order->id} đã được thanh toán thành công.");

            return response()->json(['message' => 'Order updated successfully'], 200);
        } catch (\Throwable $e) {
            Log::error('🚨 Lỗi xử lý webhook: ' . $e->getMessage());
            return response()->json(['message' => 'Internal server error'], 500);
        }
    }



    /**
     * Sắp xếp object theo key (đệ quy)
     */
    private function sortObjDataByKey($data)
    {
        if (!is_array($data)) return $data;

        $sorted = [];
        $keys = array_keys($data);
        sort($keys);
        foreach ($keys as $key) {
            $sorted[$key] = $this->sortObjDataByKey($data[$key]);
        }
        return $sorted;
    }






    // Trang success (hiển thị thông tin order sau khi đặt)
    public function success(Order $order)
    {

        return view('client.checkout.success', compact('order'));
    }
    public function listOrder()
    {
        $orders = Order::where('user_id', Auth::id())
            ->withCount('items')
            ->latest()
            ->paginate(12);

        return view('client.checkout.index', compact('orders'));
    }
    public function show(Order $order)
    {
        $this->authorize('view', $order);

        $order->load('items.product');

        return view('client.checkout.show', compact('order'));
    }
}
