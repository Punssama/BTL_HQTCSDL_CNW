<?php

namespace App\Http\Controllers;

use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentShipmentController extends Controller
{
    public function index()
    {
        $payments = DB::table('vw_payment_details')
            ->orderByDesc('payment_id')
            ->get();

        $shipments = DB::table('vw_shipment_details')
            ->orderByDesc('shipment_id')
            ->get();

        $orders = DB::table('vw_order_summary')
            ->orderByDesc('order_id')
            ->get();

        $staffs = DB::select('
            SELECT s.staff_id, s.staff_name,
                   dbo.fn_count_shipments_by_staff(s.staff_id) AS shipment_count
            FROM dbo.staffs s
            WHERE s.is_active = 1
            ORDER BY s.staff_name
        ');

        return view('payments_shipments.index', compact('payments', 'shipments', 'orders', 'staffs'));
    }

    public function storePayment(Request $request)
    {
        $data = $request->validate([
            'order_id' => 'required|integer',
            'method' => 'required|in:COD,credit_card,online_banking',
            'status' => 'required|in:pending,paid,failed,refunded',
            'amount' => 'required|numeric|gt:0',
            'txn_ref' => 'nullable|string|max:100',
            'credit_card_last4' => 'nullable|string|size:4',
        ]);

        try {
            DB::statement('EXEC dbo.sp_payment_create ?, ?, ?, ?, ?, ?', [
                (int) $data['order_id'],
                $data['method'],
                $data['status'],
                (float) $data['amount'],
                $data['txn_ref'] ?: null,
                $data['credit_card_last4'] ?: null,
            ]);

            return back()->with('success', 'Đã tạo giao dịch thanh toán mới qua sp_payment_create.');
        } catch (QueryException $e) {
            return back()->withInput()->with('error', $this->sqlErrorMessage($e));
        }
    }

    public function updatePaymentStatus(Request $request, int $id)
    {
        $data = $request->validate([
            'status' => 'required|in:pending,paid,failed,refunded',
        ]);

        try {
            // Trigger trg_payments_check_status tự điền paid_at & chặn đổi ngược paid -> pending/failed
            DB::table('payments')->where('payment_id', $id)->update([
                'status' => $data['status'],
            ]);

            return back()->with('success', "Đã cập nhật trạng thái thanh toán #{$id}.");
        } catch (QueryException $e) {
            return back()->with('error', $this->sqlErrorMessage($e));
        }
    }

    public function destroyPayment(int $id)
    {
        try {
            DB::table('payments')->where('payment_id', $id)->delete();

            return back()->with('success', "Đã xóa thanh toán #{$id}.");
        } catch (QueryException $e) {
            return back()->with('error', $this->sqlErrorMessage($e));
        }
    }

    public function storeShipment(Request $request)
    {
        $data = $request->validate([
            'order_id' => 'required|integer',
            'staff_id' => 'nullable|integer',
            'description' => 'nullable|string|max:255',
        ]);

        try {
            DB::statement('EXEC dbo.sp_shipment_create ?, ?, ?', [
                (int) $data['order_id'],
                $data['staff_id'] ? (int) $data['staff_id'] : null,
                $data['description'] ?: null,
            ]);

            return back()->with('success', 'Đã tạo vận đơn mới qua sp_shipment_create.');
        } catch (QueryException $e) {
            return back()->withInput()->with('error', $this->sqlErrorMessage($e));
        }
    }

    public function updateShipmentStatus(Request $request, int $id)
    {
        $data = $request->validate([
            'status' => 'required|in:shipping,delivered,returned,cancelled',
            'description' => 'nullable|string|max:255',
        ]);

        try {
            // Trigger trg_shipments_check_status chặn vận đơn đã kết thúc quay lại shipping
            DB::table('shipments')->where('shipment_id', $id)->update([
                'status' => $data['status'],
                'description' => $data['description'] ?? DB::raw('description'),
            ]);

            return back()->with('success', "Đã cập nhật vận đơn #{$id}.");
        } catch (QueryException $e) {
            return back()->with('error', $this->sqlErrorMessage($e));
        }
    }

    public function completeCod(int $id)
    {
        try {
            DB::statement('EXEC dbo.sp_complete_cod_delivery ?', [$id]);

            return back()->with('success', "Đã hoàn tất giao hàng COD cho vận đơn #{$id} và tự động chốt thanh toán paid!");
        } catch (QueryException $e) {
            return back()->with('error', $this->sqlErrorMessage($e));
        }
    }

    public function destroyShipment(int $id)
    {
        try {
            DB::table('shipments')->where('shipment_id', $id)->delete();

            return back()->with('success', "Đã xóa vận đơn #{$id}.");
        } catch (QueryException $e) {
            return back()->with('error', $this->sqlErrorMessage($e));
        }
    }
}
