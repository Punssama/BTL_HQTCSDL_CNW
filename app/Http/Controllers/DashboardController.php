<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $inventoryValue = (float) (DB::selectOne('SELECT dbo.fn_total_inventory_value() AS val')->val ?? 0);
        $totalRevenue = (float) DB::table('payments')->where('status', 'paid')->sum('amount');
        $pendingRevenue = (float) DB::table('payments')->where('status', 'pending')->sum('amount');

        $stats = [
            'inventory_value' => $inventoryValue,
            'paid_revenue' => $totalRevenue,
            'pending_revenue' => $pendingRevenue,
            'orders_count' => DB::table('orders')->count(),
            'customers_active' => DB::table('customers')->where('is_active', 1)->count(),
            'suppliers_active' => DB::table('suppliers')->where('is_active', 1)->count(),
            'staffs_active' => DB::table('staffs')->where('is_active', 1)->count(),
            'products_count' => DB::table('products')->count(),
            'purchases_count' => DB::table('purchase_receipts')->count(),
            'shipping_count' => DB::table('shipments')->where('status', 'shipping')->count(),
            'migrations_count' => DB::table('schema_migrations')->count(),
        ];

        $recentOrders = DB::table('vw_order_summary')
            ->orderByDesc('order_date')
            ->limit(6)
            ->get();

        $activeShipments = DB::table('vw_shipment_details')
            ->where('status', 'shipping')
            ->orderByDesc('shipped_at')
            ->limit(5)
            ->get();

        $lowStockProducts = DB::table('vw_product_details')
            ->orderBy('stock')
            ->limit(6)
            ->get();

        $categoryBreakdown = DB::select('
            SELECT pt.product_type_id, pt.product_type,
                   dbo.fn_count_products_by_type(pt.product_type_id) AS product_count,
                   ISNULL(SUM(p.stock), 0) AS total_stock,
                   ISNULL(SUM(CAST(p.stock AS DECIMAL(18,2)) * p.price), 0) AS total_value
            FROM dbo.product_types pt
            LEFT JOIN dbo.products p ON p.product_type_id = pt.product_type_id
            GROUP BY pt.product_type_id, pt.product_type
            ORDER BY total_value DESC
        ');

        return view('dashboard', compact(
            'stats',
            'recentOrders',
            'activeShipments',
            'lowStockProducts',
            'categoryBreakdown'
        ));
    }
}
