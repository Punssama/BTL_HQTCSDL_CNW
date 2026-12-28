<?php

namespace App\Http\Controllers;

use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CustomerSupplierController extends Controller
{
    public function index(Request $request)
    {
        $keyword = trim((string) $request->query('q', ''));

        $customers = DB::select("
            SELECT c.customer_id, c.customer_name, c.customer_address, c.is_active,
                   dbo.fn_count_customer_phones(c.customer_id) AS phone_count
            FROM dbo.customers c
            WHERE (? = '' OR c.customer_name LIKE N'%' + ? + N'%' OR c.customer_address LIKE N'%' + ? + N'%')
            ORDER BY c.customer_id DESC
        ", [$keyword, $keyword, $keyword]);

        $suppliers = DB::table('suppliers')->orderByDesc('supplier_id')->get();

        $phones = DB::select('
            SELECT p.phone_number_id, p.phone, p.customer_id, p.supplier_id, p.staff_id,
                   c.customer_name, sup.supplier_name, st.staff_name
            FROM dbo.phone_numbers p
            LEFT JOIN dbo.customers c ON p.customer_id = c.customer_id
            LEFT JOIN dbo.suppliers sup ON p.supplier_id = sup.supplier_id
            LEFT JOIN dbo.staffs st ON p.staff_id = st.staff_id
            ORDER BY p.phone_number_id DESC
        ');

        $staffs = DB::table('staffs')->orderBy('staff_name')->get();

        return view('customers_suppliers.index', compact('customers', 'suppliers', 'phones', 'staffs', 'keyword'));
    }

    public function storeCustomer(Request $request)
    {
        $data = $request->validate([
            'customer_name' => 'required|string|max:150',
            'customer_address' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
        ]);

        try {
            if (! empty(trim((string) ($data['phone'] ?? '')))) {
                DB::statement('EXEC dbo.sp_customer_create_with_phone ?, ?, ?', [
                    $data['customer_name'],
                    $data['customer_address'],
                    trim((string) $data['phone']),
                ]);
            } else {
                DB::statement('EXEC dbo.sp_customer_create ?, ?', [
                    $data['customer_name'],
                    $data['customer_address'],
                ]);
            }

            return back()->with('success', 'Đã thêm khách hàng mới (trigger tự chuẩn hóa khoảng trắng).');
        } catch (QueryException $e) {
            return back()->withInput()->with('error', $this->sqlErrorMessage($e));
        }
    }

    public function updateCustomer(Request $request, int $id)
    {
        $data = $request->validate([
            'customer_name' => 'required|string|max:150',
            'customer_address' => 'required|string|max:255',
            'is_active' => 'required|boolean',
        ]);

        try {
            DB::table('customers')->where('customer_id', $id)->update([
                'customer_name' => $data['customer_name'],
                'customer_address' => $data['customer_address'],
                'is_active' => (int) $data['is_active'],
            ]);

            return back()->with('success', "Đã cập nhật khách hàng #{$id}.");
        } catch (QueryException $e) {
            return back()->with('error', $this->sqlErrorMessage($e));
        }
    }

    public function destroyCustomer(int $id)
    {
        try {
            // Trigger dbo.trg_customers_soft_delete tự chuyển thành xóa mềm (is_active = 0)
            DB::table('customers')->where('customer_id', $id)->delete();

            return back()->with('success', "Đã xóa mềm khách hàng #{$id} (is_active = 0 qua trigger).");
        } catch (QueryException $e) {
            return back()->with('error', $this->sqlErrorMessage($e));
        }
    }

    public function storeSupplier(Request $request)
    {
        $data = $request->validate([
            'supplier_name' => 'required|string|max:150',
        ]);

        try {
            DB::statement('EXEC dbo.sp_supplier_create ?', [$data['supplier_name']]);

            return back()->with('success', 'Đã thêm nhà cung cấp mới.');
        } catch (QueryException $e) {
            return back()->withInput()->with('error', $this->sqlErrorMessage($e));
        }
    }

    public function updateSupplier(Request $request, int $id)
    {
        $data = $request->validate([
            'supplier_name' => 'required|string|max:150',
            'is_active' => 'required|boolean',
        ]);

        try {
            DB::table('suppliers')->where('supplier_id', $id)->update([
                'supplier_name' => trim($data['supplier_name']),
                'is_active' => (int) $data['is_active'],
            ]);

            return back()->with('success', "Đã cập nhật nhà cung cấp #{$id}.");
        } catch (QueryException $e) {
            return back()->with('error', $this->sqlErrorMessage($e));
        }
    }

    public function destroySupplier(int $id)
    {
        try {
            DB::table('suppliers')->where('supplier_id', $id)->delete();

            return back()->with('success', "Đã xóa nhà cung cấp #{$id}.");
        } catch (QueryException $e) {
            return back()->with('error', $this->sqlErrorMessage($e));
        }
    }

    public function storePhone(Request $request)
    {
        $data = $request->validate([
            'phone' => 'required|string|max:20',
            'owner_type' => 'required|in:customer,supplier,staff',
            'owner_id' => 'required|integer|min:1',
        ]);

        try {
            DB::table('phone_numbers')->insert([
                'phone' => trim($data['phone']),
                'customer_id' => $data['owner_type'] === 'customer' ? (int) $data['owner_id'] : null,
                'supplier_id' => $data['owner_type'] === 'supplier' ? (int) $data['owner_id'] : null,
                'staff_id' => $data['owner_type'] === 'staff' ? (int) $data['owner_id'] : null,
            ]);

            return back()->with('success', 'Đã thêm số điện thoại liên hệ.');
        } catch (QueryException $e) {
            return back()->withInput()->with('error', $this->sqlErrorMessage($e));
        }
    }

    public function destroyPhone(int $id)
    {
        try {
            DB::table('phone_numbers')->where('phone_number_id', $id)->delete();

            return back()->with('success', "Đã xóa số điện thoại #{$id}.");
        } catch (QueryException $e) {
            return back()->with('error', $this->sqlErrorMessage($e));
        }
    }
}
