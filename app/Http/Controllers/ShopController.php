<?php

namespace App\Http\Controllers;

use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ShopController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));
        $typeId = $request->query('type_id');

        $productTypes = DB::table('product_types')->orderBy('product_type')->get();

        $query = DB::table('products as p')
            ->join('product_types as pt', 'p.product_type_id', '=', 'pt.product_type_id')
            ->where('p.is_active', 1)
            ->select(
                'p.product_id',
                'p.product_name',
                'p.price',
                'p.stock',
                'p.product_type_id',
                'pt.product_type'
            );

        if ($search !== '') {
            $query->where('p.product_name', 'like', "%{$search}%");
        }
        if ($typeId !== null && $typeId !== '') {
            $query->where('p.product_type_id', (int) $typeId);
        }

        $products = $query->orderByDesc('p.stock')->orderBy('p.product_name')->get();

        [$cartItems, $cartTotal, $cartCount] = $this->buildCartViewData($request);

        $customerProfile = null;
        if ($request->session()->has('auth_user_id')) {
            $customerProfile = DB::table('customers')
                ->where('user_id', (int) $request->session()->get('auth_user_id'))
                ->first();
        }

        return view('shop.index', compact(
            'products',
            'productTypes',
            'search',
            'typeId',
            'cartItems',
            'cartTotal',
            'cartCount',
            'customerProfile'
        ));
    }

    public function addToCart(Request $request)
    {
        $data = $request->validate([
            'product_id' => 'required|integer',
            'quantity' => 'required|integer|min:1',
        ]);

        $product = DB::table('products')
            ->where('product_id', (int) $data['product_id'])
            ->where('is_active', 1)
            ->first();

        if (! $product) {
            return back()->with('error', 'Sản phẩm không tồn tại hoặc đã ngừng kinh doanh.');
        }

        $cart = $request->session()->get('shop_cart', []);
        $pid = (int) $product->product_id;
        $newQty = (int) ($cart[$pid] ?? 0) + (int) $data['quantity'];

        if ($newQty > (int) $product->stock) {
            return back()->with('error', "Sản phẩm \"{$product->product_name}\" chỉ còn {$product->stock} trong kho.");
        }

        $cart[$pid] = $newQty;
        $request->session()->put('shop_cart', $cart);

        return back()->with('success', "Đã thêm \"{$product->product_name}\" (SL: {$data['quantity']}) vào giỏ hàng.");
    }

    public function updateCart(Request $request)
    {
        $data = $request->validate([
            'product_id' => 'required|integer',
            'quantity' => 'required|integer|min:0',
        ]);

        $pid = (int) $data['product_id'];
        $qty = (int) $data['quantity'];
        $cart = $request->session()->get('shop_cart', []);

        if ($qty <= 0) {
            unset($cart[$pid]);
            $request->session()->put('shop_cart', $cart);

            return back()->with('success', 'Đã xóa sản phẩm khỏi giỏ hàng.');
        }

        $product = DB::table('products')->where('product_id', $pid)->where('is_active', 1)->first();
        if (! $product) {
            unset($cart[$pid]);
            $request->session()->put('shop_cart', $cart);

            return back()->with('error', 'Sản phẩm không còn khả dụng.');
        }

        if ($qty > (int) $product->stock) {
            return back()->with('error', "Số lượng yêu cầu vượt quá tồn kho hiện tại ({$product->stock}).");
        }

        $cart[$pid] = $qty;
        $request->session()->put('shop_cart', $cart);

        return back()->with('success', 'Đã cập nhật số lượng giỏ hàng.');
    }

    public function removeFromCart(Request $request, int $productId)
    {
        $cart = $request->session()->get('shop_cart', []);
        unset($cart[$productId]);
        $request->session()->put('shop_cart', $cart);

        return back()->with('success', 'Đã xóa sản phẩm khỏi giỏ hàng.');
    }

    public function checkout(Request $request)
    {
        $data = $request->validate([
            'order_address' => 'required|string|max:255',
            'method' => 'required|in:COD,credit_card,online_banking',
            'credit_card_last4' => 'nullable|digits:4',
        ], [
            'order_address.required' => 'Vui lòng nhập địa chỉ giao hàng.',
            'credit_card_last4.digits' => '4 số cuối thẻ phải gồm đúng 4 chữ số.',
        ]);

        [$cartItems, $cartTotal] = $this->buildCartViewData($request);
        if (empty($cartItems)) {
            return back()->with('error', 'Giỏ hàng đang trống. Vui lòng chọn sản phẩm trước khi đặt hàng.');
        }

        $userId = (int) $request->session()->get('auth_user_id');
        $fullName = (string) $request->session()->get('full_name', $request->session()->get('username'));

        try {
            $orderId = DB::transaction(function () use ($data, $cartItems, $cartTotal, $userId, $fullName) {
                $customer = DB::table('customers')->where('user_id', $userId)->first();
                if (! $customer) {
                    $customerId = DB::table('customers')->insertGetId([
                        'user_id' => $userId,
                        'customer_name' => $fullName,
                        'customer_address' => trim($data['order_address']),
                        'is_active' => 1,
                    ], 'customer_id');
                } else {
                    $customerId = (int) $customer->customer_id;
                    if (trim((string) $customer->customer_address) === '' || $customer->customer_address === 'Chưa cập nhật địa chỉ') {
                        DB::table('customers')
                            ->where('customer_id', $customerId)
                            ->update(['customer_address' => trim($data['order_address'])]);
                    }
                }

                // Tự động gán nhân viên kinh doanh đang hoạt động phụ trách đơn online
                $staff = DB::table('staffs')
                    ->where('is_active', 1)
                    ->orderByRaw('CASE WHEN department_id = 2 THEN 0 ELSE 1 END')
                    ->orderBy('staff_id')
                    ->first();

                if (! $staff) {
                    throw new \RuntimeException('Hệ thống chưa có nhân viên phụ trách đơn hàng.');
                }

                $newOrderId = DB::table('orders')->insertGetId([
                    'customer_id' => $customerId,
                    'staff_id' => (int) $staff->staff_id,
                    'order_address' => trim($data['order_address']),
                ], 'order_id');

                foreach ($cartItems as $item) {
                    DB::statement('EXEC dbo.sp_order_add_detail ?, ?, ?', [
                        $newOrderId,
                        (int) $item['product_id'],
                        (int) $item['quantity'],
                    ]);
                }

                $isOnlinePaid = in_array($data['method'], ['credit_card', 'online_banking'], true);
                DB::table('payments')->insert([
                    'order_id' => $newOrderId,
                    'method' => $data['method'],
                    'status' => $isOnlinePaid ? 'paid' : 'pending',
                    'amount' => $cartTotal,
                    'paid_at' => $isOnlinePaid ? DB::raw('SYSDATETIME()') : null,
                    'txn_ref' => $isOnlinePaid ? 'WEB-' . strtoupper(Str::random(8)) : null,
                    'credit_card_last4' => $data['method'] === 'credit_card' ? ($data['credit_card_last4'] ?: '4242') : null,
                ]);

                return $newOrderId;
            });

            $request->session()->forget('shop_cart');

            return redirect()
                ->route('shop.orders')
                ->with('success', "Đặt hàng thành công! Mã đơn hàng #{$orderId} đã được ghi nhận và trừ tồn kho.");
        } catch (QueryException $e) {
            return back()->withInput()->with('error', $this->sqlErrorMessage($e));
        } catch (\Throwable $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function myOrders(Request $request)
    {
        $userId = (int) $request->session()->get('auth_user_id');
        $customer = DB::table('customers')->where('user_id', $userId)->first();

        $orders = collect();
        $details = collect();
        $payments = collect();
        $shipments = collect();

        if ($customer) {
            $orders = DB::table('vw_order_summary as v')
                ->join('orders as o', 'v.order_id', '=', 'o.order_id')
                ->where('o.customer_id', $customer->customer_id)
                ->select('v.*')
                ->orderByDesc('v.order_id')
                ->get();

            $orderIds = $orders->pluck('order_id')->all();

            if (! empty($orderIds)) {
                $details = DB::table('order_details as od')
                    ->join('products as p', 'od.product_id', '=', 'p.product_id')
                    ->whereIn('od.order_id', $orderIds)
                    ->select(
                        'od.order_id',
                        'od.product_id',
                        'p.product_name',
                        'od.quantity',
                        'od.price',
                        DB::raw('CAST(od.quantity AS DECIMAL(18,2)) * od.price AS line_total')
                    )
                    ->get()
                    ->groupBy('order_id');

                $payments = DB::table('payments')
                    ->whereIn('order_id', $orderIds)
                    ->orderByDesc('payment_id')
                    ->get()
                    ->groupBy('order_id');

                $shipments = DB::table('shipments')
                    ->whereIn('order_id', $orderIds)
                    ->orderByDesc('shipment_id')
                    ->get()
                    ->groupBy('order_id');
            }
        }

        [, , $cartCount] = $this->buildCartViewData($request);

        return view('shop.orders', compact('orders', 'details', 'payments', 'shipments', 'cartCount'));
    }

    private function buildCartViewData(Request $request): array
    {
        $cart = $request->session()->get('shop_cart', []);
        if (empty($cart)) {
            return [[], 0.0, 0];
        }

        $products = DB::table('products')
            ->whereIn('product_id', array_keys($cart))
            ->where('is_active', 1)
            ->get()
            ->keyBy('product_id');

        $items = [];
        $total = 0.0;
        $count = 0;

        foreach ($cart as $pid => $qty) {
            $p = $products->get($pid);
            if (! $p) {
                continue;
            }
            $qty = min((int) $qty, max(1, (int) $p->stock));
            $lineTotal = (float) $p->price * $qty;
            $items[] = [
                'product_id' => (int) $p->product_id,
                'product_name' => $p->product_name,
                'price' => (float) $p->price,
                'stock' => (int) $p->stock,
                'quantity' => $qty,
                'line_total' => $lineTotal,
            ];
            $total += $lineTotal;
            $count += $qty;
        }

        return [$items, $total, $count];
    }
}
