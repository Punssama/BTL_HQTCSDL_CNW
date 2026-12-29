<?php

namespace App\Http\Controllers;

use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PurchaseController extends Controller
{
    public function index()
    {
        $receipts = DB::select('
            SELECT pr.purchase_receipt_id, pr.purchase_date,
                   pr.supplier_id, s.supplier_name,
                   pr.staff_id, st.staff_name,
                   dbo.fn_GetPurchaseTotal(pr.purchase_receipt_id) AS total_amount
            FROM dbo.purchase_receipts pr
            INNER JOIN dbo.suppliers s ON pr.supplier_id = s.supplier_id
            INNER JOIN dbo.staffs st ON pr.staff_id = st.staff_id
            ORDER BY pr.purchase_receipt_id DESC
        ');

        $details = DB::table('purchase_details as pd')
            ->join('products as p', 'pd.product_id', '=', 'p.product_id')
            ->select(
                'pd.purchase_receipt_id',
                'pd.product_id',
                'p.product_name',
                'pd.quantity',
                'pd.price',
                DB::raw('CAST(pd.quantity AS DECIMAL(18,2)) * pd.price AS line_total')
            )
            ->orderBy('pd.purchase_receipt_id')
            ->get()
            ->groupBy('purchase_receipt_id');

        $suppliers = DB::table('suppliers')->where('is_active', 1)->orderBy('supplier_name')->get();
        $staffs = DB::table('staffs')->where('is_active', 1)->orderBy('staff_name')->get();
        $products = DB::table('products')->orderBy('product_name')->get();

        return view('purchases.index', compact('receipts', 'details', 'suppliers', 'staffs', 'products'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'supplier_id' => 'required|integer',
            'staff_id' => 'required|integer',
            'purchase_date' => 'required|date',
            'product_id' => 'required|integer',
            'quantity' => 'required|integer|min:1',
            'price' => 'required|numeric|min:0',
        ]);

        try {
            DB::statement('EXEC dbo.sp_CreatePurchaseWithDetail ?, ?, ?, ?, ?, ?', [
                (int) $data['supplier_id'],
                (int) $data['staff_id'],
                $data['purchase_date'],
                (int) $data['product_id'],
                (int) $data['quantity'],
                (float) $data['price'],
            ]);

            return back()->with('success', 'Đã tạo phiếu nhập & tự động cộng tồn kho qua sp_CreatePurchaseWithDetail.');
        } catch (QueryException $e) {
            return back()->withInput()->with('error', $this->sqlErrorMessage($e));
        }
    }

    public function addDetail(Request $request, int $receiptId)
    {
        $data = $request->validate([
            'product_id' => 'required|integer',
            'quantity' => 'required|integer|min:1',
            'price' => 'required|numeric|min:0',
        ]);

        try {
            DB::table('purchase_details')->insert([
                'purchase_receipt_id' => $receiptId,
                'product_id' => (int) $data['product_id'],
                'quantity' => (int) $data['quantity'],
                'price' => (float) $data['price'],
            ]);

            return back()->with('success', "Đã thêm sản phẩm vào phiếu nhập #{$receiptId} (trigger tự cộng kho).");
        } catch (QueryException $e) {
            return back()->with('error', $this->sqlErrorMessage($e));
        }
    }

    public function destroy(int $receiptId)
    {
        try {
            DB::table('purchase_receipts')->where('purchase_receipt_id', $receiptId)->delete();

            return back()->with('success', "Đã xóa phiếu nhập #{$receiptId}.");
        } catch (QueryException $e) {
            return back()->with('error', $this->sqlErrorMessage($e));
        }
    }
}
