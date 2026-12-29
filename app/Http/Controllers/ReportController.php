<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    /**
     * Trang Báo cáo tổng hợp — dành cho Quản trị hệ thống (Admin).
     * Toàn bộ số liệu đọc qua các Views & Functions của SQL Server.
     */
    public function index()
    {
        $inventoryValue = (float) (DB::selectOne('SELECT dbo.fn_total_inventory_value() AS val')->val ?? 0);
        $paidRevenue = (float) DB::table('vw_payment_details')->where('status', 'paid')->sum('amount');
        $pendingRevenue = (float) DB::table('vw_payment_details')->where('status', 'pending')->sum('amount');
        $totalOrdersValue = (float) DB::table('vw_order_summary')->sum('total_amount');
        $totalPurchaseCost = (float) DB::table('vw_PurchaseReceiptSummary')->sum('line_total');

        $kpis = [
            'orders_value' => $totalOrdersValue,
            'paid_revenue' => $paidRevenue,
            'pending_revenue' => $pendingRevenue,
            'purchase_cost' => $totalPurchaseCost,
            'inventory_value' => $inventoryValue,
            'orders_count' => DB::table('vw_order_summary')->count(),
            'delivered_count' => DB::table('vw_shipment_details')->where('status', 'delivered')->count(),
            'shipping_count' => DB::table('vw_shipment_details')->where('status', 'shipping')->count(),
        ];

        // 1. Doanh thu theo phương thức thanh toán
        $paymentByMethod = DB::select("
            SELECT method,
                   COUNT(*) AS txn_count,
                   SUM(CASE WHEN status = 'paid' THEN amount ELSE 0 END) AS paid_amount,
                   SUM(CASE WHEN status = 'pending' THEN amount ELSE 0 END) AS pending_amount
            FROM dbo.vw_payment_details
            GROUP BY method
            ORDER BY paid_amount DESC
        ");

        // 2. Giá trị tồn kho theo danh mục
        $inventoryByCategory = DB::select('
            SELECT product_type,
                   COUNT(*) AS product_count,
                   SUM(stock) AS total_stock,
                   SUM(CAST(stock AS DECIMAL(18,2)) * price) AS total_value
            FROM dbo.vw_product_details
            GROUP BY product_type
            ORDER BY total_value DESC
        ');

        // 3. Doanh số theo nhân viên bán hàng
        $salesByStaff = DB::select('
            SELECT staff_name,
                   COUNT(*) AS order_count,
                   SUM(total_amount) AS total_sales
            FROM dbo.vw_order_summary
            GROUP BY staff_name
            ORDER BY total_sales DESC
        ');

        // 4. Hiệu suất giao hàng theo Shipper
        $deliveryByStaff = DB::select("
            SELECT ISNULL(staff_name, N'Chưa phân công') AS staff_name,
                   COUNT(*) AS total_shipments,
                   SUM(CASE WHEN status = 'delivered' THEN 1 ELSE 0 END) AS delivered_count,
                   SUM(CASE WHEN status = 'shipping' THEN 1 ELSE 0 END) AS shipping_count
            FROM dbo.vw_shipment_details
            GROUP BY ISNULL(staff_name, N'Chưa phân công')
            ORDER BY total_shipments DESC
        ");

        // 5. Tổng hợp chi phí nhập hàng theo nhà cung cấp
        $purchasesBySupplier = DB::select('
            SELECT supplier_name,
                   COUNT(DISTINCT purchase_receipt_id) AS receipt_count,
                   SUM(quantity) AS total_qty,
                   SUM(line_total) AS total_cost
            FROM dbo.vw_PurchaseReceiptSummary
            GROUP BY supplier_name
            ORDER BY total_cost DESC
        ');

        // 6. Cơ cấu nhân sự theo phòng ban
        $hrByDepartment = DB::select("
            SELECT department_name,
                   COUNT(*) AS total_staff,
                   SUM(CASE WHEN status_text = N'Đang làm việc' THEN 1 ELSE 0 END) AS active_staff
            FROM dbo.vw_StaffDepartmentInfo
            GROUP BY department_name
            ORDER BY active_staff DESC
        ");

        return view('reports.index', compact(
            'kpis',
            'paymentByMethod',
            'inventoryByCategory',
            'salesByStaff',
            'deliveryByStaff',
            'purchasesBySupplier',
            'hrByDepartment'
        ));
    }
}
