<?php

namespace App\Http\Controllers;

use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $keyword = trim((string) $request->query('q', ''));
        $typeId = $request->query('type');

        $productTypes = DB::select('
            SELECT pt.product_type_id, pt.product_type,
                   dbo.fn_count_products_by_type(pt.product_type_id) AS product_count
            FROM dbo.product_types pt
            ORDER BY pt.product_type_id
        ');

        $query = DB::table('products as p')
            ->join('product_types as pt', 'p.product_type_id', '=', 'pt.product_type_id')
            ->select('p.product_id', 'p.product_type_id', 'p.product_name', 'pt.product_type', 'p.stock', 'p.price', 'p.is_active');

        if ($keyword !== '') {
            $query->where('p.product_name', 'like', "%{$keyword}%");
        }
        if ($typeId !== null && $typeId !== '') {
            $query->where('p.product_type_id', (int) $typeId);
        }

        $products = $query->orderByDesc('p.product_id')->get();
        $inventoryValue = (float) (DB::selectOne('SELECT dbo.fn_total_inventory_value() AS val')->val ?? 0);

        return view('products.index', compact('productTypes', 'products', 'inventoryValue', 'keyword', 'typeId'));
    }

    public function storeType(Request $request)
    {
        $data = $request->validate([
            'product_type' => 'required|string|max:150',
        ]);

        try {
            DB::table('product_types')->insert([
                'product_type' => trim($data['product_type']),
            ]);

            return back()->with('success', 'Đã thêm danh mục sản phẩm mới.');
        } catch (QueryException $e) {
            return back()->withInput()->with('error', $this->sqlErrorMessage($e));
        }
    }

    public function updateType(Request $request, int $id)
    {
        $data = $request->validate([
            'product_type' => 'required|string|max:150',
        ]);

        try {
            DB::table('product_types')->where('product_type_id', $id)->update([
                'product_type' => trim($data['product_type']),
            ]);

            return back()->with('success', "Đã cập nhật danh mục #{$id}.");
        } catch (QueryException $e) {
            return back()->with('error', $this->sqlErrorMessage($e));
        }
    }

    public function destroyType(int $id)
    {
        try {
            // Trigger dbo.trg_prevent_delete_product_type sẽ chặn nếu danh mục còn sản phẩm
            DB::table('product_types')->where('product_type_id', $id)->delete();

            return back()->with('success', "Đã xóa danh mục #{$id}.");
        } catch (QueryException $e) {
            return back()->with('error', $this->sqlErrorMessage($e));
        }
    }

    public function storeProduct(Request $request)
    {
        $data = $request->validate([
            'product_type_id' => 'required|integer',
            'product_name' => 'required|string|max:200',
            'stock' => 'required|integer|min:0',
            'price' => 'required|numeric|min:0',
        ]);

        try {
            DB::statement('EXEC dbo.sp_product_create_transaction ?, ?, ?, ?', [
                (int) $data['product_type_id'],
                $data['product_name'],
                (int) $data['stock'],
                (float) $data['price'],
            ]);

            return back()->with('success', 'Đã thêm sản phẩm mới qua sp_product_create_transaction.');
        } catch (QueryException $e) {
            return back()->withInput()->with('error', $this->sqlErrorMessage($e));
        }
    }

    public function updateProduct(Request $request, int $id)
    {
        $data = $request->validate([
            'product_type_id' => 'required|integer',
            'product_name' => 'required|string|max:200',
            'stock' => 'required|integer|min:0',
            'price' => 'required|numeric|min:0',
            'is_active' => 'required|boolean',
        ]);

        try {
            DB::table('products')->where('product_id', $id)->update([
                'product_type_id' => (int) $data['product_type_id'],
                'product_name' => trim($data['product_name']),
                'stock' => (int) $data['stock'],
                'price' => (float) $data['price'],
                'is_active' => (int) $data['is_active'],
            ]);

            return back()->with('success', "Đã cập nhật sản phẩm #{$id}.");
        } catch (QueryException $e) {
            return back()->with('error', $this->sqlErrorMessage($e));
        }
    }

    public function destroyProduct(int $id)
    {
        try {
            DB::table('products')->where('product_id', $id)->delete();

            return back()->with('success', "Đã xóa sản phẩm #{$id}.");
        } catch (QueryException $e) {
            return back()->with('error', $this->sqlErrorMessage($e));
        }
    }
}
