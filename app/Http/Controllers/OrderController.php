<?php

namespace App\Http\Controllers;

use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    public function pos()
    {
        $customers = DB::table('customers')->where('is_active', 1)->orderBy('customer_name')->get();
        $staffs = DB::table('staffs')->where('is_active', 1)->orderBy('staff_name')->get();
        $productTypes = DB::table('product_types')->orderBy('product_type')->get();
        $products = DB::table('products as p')
            ->join('product_types as pt', 'p.product_type_id', '=', 'pt.product_type_id')
            ->where('p.is_active', 1)
            ->select('p.product_id', 'p.product_name', 'p.price', 'p.stock', 'p.product_type_id', 'pt.product_type')
            ->orderByDesc('p.stock')
            ->orderBy('p.product_name')
            ->get();

        $recentOrders = DB::table('vw_order_summary')
            ->orderByDesc('order_id')
            ->limit(5)
            ->get();

        return view('orders.pos', compact('customers', 'staffs', 'productTypes', 'products', 'recentOrders'));
    }

    public function posStore(Request $request)
    {
        $data = $request->validate([
            'customer_mode' => 'required|in:existing,walkin',
            'customer_id' => 'required_if:customer_mode,existing|nullable|integer',
            'walkin_name' => 'required_if:customer_mode,walkin|nullable|string|max:150',
            'walkin_phone' => 'nullable|string|max:20',
            'staff_id' => 'required|integer',
            'order_address' => 'required|string|max:255',
            'payment_method' => 'required|in:COD,credit_card,online_banking',
            'payment_status' => 'required|in:pending,paid',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|integer',
            'items.*.quantity' => 'required|integer|min:1',
        ], [
            'items.required' => 'Vui lòng chọn ít nhất 1 sản phẩm vào phiếu bán hàng.',
            'items.min' => 'Vui lòng chọn ít nhất 1 sản phẩm vào phiếu bán hàng.',
        ]);

        try {
            $orderId = DB::transaction(function () use ($data) {
                if ($data['customer_mode'] === 'walkin') {
                    $customerId = DB::table('customers')->insertGetId([
                        'customer_name' => trim((string) $data['walkin_name']),
                        'customer_address' => trim($data['order_address']),
                        'is_active' => 1,
                    ], 'customer_id');

                    $phone = trim((string) ($data['walkin_phone'] ?? ''));
                    if ($phone !== '') {
                        DB::table('phone_numbers')->insert([
                            'phone' => $phone,
                            'customer_id' => $customerId,
                        ]);
                    }
                } else {
                    $customerId = (int) $data['customer_id'];
                }

                $newOrderId = DB::table('orders')->insertGetId([
                    'customer_id' => $customerId,
                    'staff_id' => (int) $data['staff_id'],
                    'order_address' => trim($data['order_address']),
                ], 'order_id');

                // Gộp các dòng trùng product_id nếu có
                $merged = [];
                foreach ($data['items'] as $item) {
                    $pid = (int) $item['product_id'];
                    $merged[$pid] = ($merged[$pid] ?? 0) + (int) $item['quantity'];
                }

                foreach ($merged as $pid => $qty) {
                    DB::statement('EXEC dbo.sp_order_add_detail ?, ?, ?', [
                        $newOrderId,
                        $pid,
                        $qty,
                    ]);
                }

                $totalRow = DB::selectOne('SELECT dbo.fn_order_total_amount(?) AS total', [$newOrderId]);
                $totalAmount = (float) ($totalRow->total ?? 0);

                if ($totalAmount > 0) {
                    $isPaid = $data['payment_status'] === 'paid';
                    DB::table('payments')->insert([
                        'order_id' => $newOrderId,
                        'method' => $data['payment_method'],
                        'status' => $data['payment_status'],
                        'amount' => $totalAmount,
                        'paid_at' => $isPaid ? DB::raw('SYSDATETIME()') : null,
                        'txn_ref' => $isPaid ? 'POS-' . strtoupper(Str::random(8)) : null,
                    ]);
                }

                return $newOrderId;
            });

            return redirect()
                ->route('orders.index')
                ->with('success', "Nhân viên đã lập đơn hàng #{$orderId} tại quầy POS kèm thanh toán & trừ tồn kho thành công!");
        } catch (QueryException $e) {
            return back()->withInput()->with('error', $this->sqlErrorMessage($e));
        }
    }

    public function index()
    {
        $orders = DB::table('vw_order_summary')
            ->orderByRaw('CASE WHEN staff_id IS NULL THEN 0 ELSE 1 END')
            ->orderByDesc('order_id')
            ->get();

        $unassignedCount = $orders->whereNull('staff_id')->count();

        $details = DB::table('order_details as od')
            ->join('products as p', 'od.product_id', '=', 'p.product_id')
            ->select(
                'od.order_id',
                'od.product_id',
                'p.product_name',
                'od.quantity',
                'od.price',
                DB::raw('CAST(od.quantity AS DECIMAL(18,2)) * od.price AS line_total')
            )
            ->orderBy('od.order_id')
            ->get()
            ->groupBy('order_id');

        $customers = DB::table('customers')->where('is_active', 1)->orderBy('customer_name')->get();
        $staffs = DB::table('staffs')->where('is_active', 1)->orderBy('staff_name')->get();
        $products = DB::table('products')->where('is_active', 1)->orderBy('product_name')->get();

        return view('orders.index', compact('orders', 'unassignedCount', 'details', 'customers', 'staffs', 'products'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'customer_id' => 'required|integer',
            'staff_id' => 'required|integer',
            'order_address' => 'required|string|max:255',
            'product_id' => 'required|integer',
            'quantity' => 'required|integer|min:1',
        ]);

        try {
            DB::statement('EXEC dbo.sp_order_create_with_detail ?, ?, ?, ?, ?', [
                (int) $data['customer_id'],
                (int) $data['staff_id'],
                $data['order_address'],
                (int) $data['product_id'],
                (int) $data['quantity'],
            ]);

            return back()->with('success', 'Đã tạo đơn hàng & trừ tồn kho tự động qua sp_order_create_with_detail.');
        } catch (QueryException $e) {
            return back()->withInput()->with('error', $this->sqlErrorMessage($e));
        }
    }

    public function addDetail(Request $request, int $orderId)
    {
        $data = $request->validate([
            'product_id' => 'required|integer',
            'quantity' => 'required|integer|min:1',
        ]);

        try {
            DB::statement('EXEC dbo.sp_order_add_detail ?, ?, ?', [
                $orderId,
                (int) $data['product_id'],
                (int) $data['quantity'],
            ]);

            return back()->with('success', "Đã thêm sản phẩm vào đơn #{$orderId} (trigger tự trừ tồn kho).");
        } catch (QueryException $e) {
            return back()->with('error', $this->sqlErrorMessage($e));
        }
    }

    public function update(Request $request, int $orderId)
    {
        $data = $request->validate([
            'order_address' => 'required|string|max:255',
        ]);

        try {
            DB::table('orders')->where('order_id', $orderId)->update([
                'order_address' => trim($data['order_address']),
            ]);

            return back()->with('success', "Đã cập nhật địa chỉ đơn hàng #{$orderId}.");
        } catch (QueryException $e) {
            return back()->with('error', $this->sqlErrorMessage($e));
        }
    }

    public function assignStaff(Request $request, int $orderId)
    {
        $data = $request->validate([
            'staff_id' => 'required|integer',
        ], [
            'staff_id.required' => 'Vui lòng chọn nhân viên trực ca phụ trách đơn hàng.',
        ]);

        $staff = DB::table('staffs')
            ->where('staff_id', (int) $data['staff_id'])
            ->where('is_active', 1)
            ->first();

        if (! $staff) {
            return back()->with('error', 'Nhân viên được chọn không tồn tại hoặc đã ngừng hoạt động.');
        }

        try {
            DB::table('orders')->where('order_id', $orderId)->update([
                'staff_id' => (int) $staff->staff_id,
            ]);

            return back()->with('success', "Đã điền mã nhân viên #{$staff->staff_id} ({$staff->staff_name}) tiếp nhận đơn hàng #{$orderId}.");
        } catch (QueryException $e) {
            return back()->with('error', $this->sqlErrorMessage($e));
        }
    }

    public function destroyDetail(int $orderId, int $productId)
    {
        try {
            DB::transaction(function () use ($orderId, $productId) {
                $detail = DB::table('order_details')
                    ->where('order_id', $orderId)
                    ->where('product_id', $productId)
                    ->first();

                if ($detail) {
                    DB::table('order_details')
                        ->where('order_id', $orderId)
                        ->where('product_id', $productId)
                        ->delete();

                    DB::table('products')
                        ->where('product_id', $productId)
                        ->increment('stock', (int) $detail->quantity);
                }
            });

            return back()->with('success', "Đã xóa sản phẩm khỏi đơn #{$orderId} và hoàn lại tồn kho.");
        } catch (QueryException $e) {
            return back()->with('error', $this->sqlErrorMessage($e));
        }
    }

    public function destroy(int $orderId)
    {
        try {
            DB::table('orders')->where('order_id', $orderId)->delete();

            return back()->with('success', "Đã xóa đơn hàng #{$orderId}.");
        } catch (QueryException $e) {
            return back()->with('error', $this->sqlErrorMessage($e));
        }
    }
}
