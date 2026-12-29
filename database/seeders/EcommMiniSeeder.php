<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EcommMiniSeeder extends Seeder
{
    /**
     * Seed dữ liệu mẫu đầy đủ cho toàn bộ 13 bảng trong SQL Server (ecomm_mini).
     * Idempotent: an toàn khi chạy lại nhiều lần.
     */
    public function run(): void
    {
        // 1. Phòng ban (Quang)
        if (DB::table('departments')->count() === 0) {
            DB::table('departments')->insert([
                ['department_name' => 'Phòng Quản Trị'],
                ['department_name' => 'Phòng Kinh Doanh'],
                ['department_name' => 'Phòng Kho Vận'],
                ['department_name' => 'Phòng Giao Hàng'],
            ]);
        }

        // 2. Nhân viên (Quang)
        if (DB::table('staffs')->count() === 0) {
            $deptIds = DB::table('departments')->orderBy('department_id')->pluck('department_id')->values();
            $s1 = DB::table('staffs')->insertGetId(['staff_name' => 'Đặng Huy Phong', 'department_id' => $deptIds[0], 'manager_id' => null]);
            $s2 = DB::table('staffs')->insertGetId(['staff_name' => 'Nguyễn Việt Quang', 'department_id' => $deptIds[1], 'manager_id' => $s1]);
            DB::table('staffs')->insertGetId(['staff_name' => 'Hoàng Bảo Nam', 'department_id' => $deptIds[1], 'manager_id' => $s2]);
            $s4 = DB::table('staffs')->insertGetId(['staff_name' => 'Trần Đức Phú', 'department_id' => $deptIds[2], 'manager_id' => $s1]);
            DB::table('staffs')->insertGetId(['staff_name' => 'Đinh Tiến Giao', 'department_id' => $deptIds[2], 'manager_id' => $s4]);
            $s6 = DB::table('staffs')->insertGetId(['staff_name' => 'Nguyễn Minh Phong', 'department_id' => $deptIds[3], 'manager_id' => $s1]);
            DB::table('staffs')->insertGetId(['staff_name' => 'Lê Văn Hùng', 'department_id' => $deptIds[3], 'manager_id' => $s6]);
        }

        // 3. Khách hàng (Nam)
        $customers = [
            ['customer_name' => 'Nguyễn Minh Anh', 'customer_address' => '175 Tây Sơn, Đống Đa, Hà Nội'],
            ['customer_name' => 'Trần Quốc Bảo', 'customer_address' => '28 Nguyễn Trãi, Thanh Xuân, Hà Nội'],
            ['customer_name' => 'Lê Thu Hà', 'customer_address' => '120 Cầu Giấy, Cầu Giấy, Hà Nội'],
            ['customer_name' => 'Phạm Đức Mạnh', 'customer_address' => '45 Lý Thường Kiệt, Hoàn Kiếm, Hà Nội'],
            ['customer_name' => 'Vũ Ngọc Linh', 'customer_address' => '88 Trần Duy Hưng, Cầu Giấy, Hà Nội'],
            ['customer_name' => 'Đỗ Hoàng Sơn', 'customer_address' => '210 Kim Mã, Ba Đình, Hà Nội'],
        ];
        foreach ($customers as $c) {
            if (! DB::table('customers')->where('customer_name', $c['customer_name'])->exists()) {
                DB::table('customers')->insert($c);
            }
        }

        // 4. Nhà cung cấp (Nam)
        $suppliers = [
            'Công ty Công nghệ Việt Phát',
            'Tổng kho Phụ kiện Miền Bắc',
            'Nhà phân phối Điện tử Toàn Cầu',
            'Công ty Thiết bị Văn phòng Á Đông',
        ];
        foreach ($suppliers as $name) {
            if (! DB::table('suppliers')->where('supplier_name', $name)->exists()) {
                DB::table('suppliers')->insert(['supplier_name' => $name]);
            }
        }

        $custIds = DB::table('customers')->orderBy('customer_id')->pluck('customer_id')->values();
        $supIds = DB::table('suppliers')->orderBy('supplier_id')->pluck('supplier_id')->values();
        $staffIds = DB::table('staffs')->orderBy('staff_id')->pluck('staff_id')->values();

        // 5. Số điện thoại (Nam)
        $phones = [
            ['phone' => '0912345678', 'customer_id' => $custIds[0], 'supplier_id' => null, 'staff_id' => null],
            ['phone' => '0912000999', 'customer_id' => $custIds[0], 'supplier_id' => null, 'staff_id' => null],
            ['phone' => '0987654321', 'customer_id' => $custIds[1], 'supplier_id' => null, 'staff_id' => null],
            ['phone' => '0934567890', 'customer_id' => $custIds[2], 'supplier_id' => null, 'staff_id' => null],
            ['phone' => '0966112233', 'customer_id' => $custIds[3], 'supplier_id' => null, 'staff_id' => null],
            ['phone' => '0977445566', 'customer_id' => $custIds[4], 'supplier_id' => null, 'staff_id' => null],
            ['phone' => '02438556677', 'customer_id' => null, 'supplier_id' => $supIds[0], 'staff_id' => null],
            ['phone' => '02439112233', 'customer_id' => null, 'supplier_id' => $supIds[1], 'staff_id' => null],
            ['phone' => '0901112223', 'customer_id' => null, 'supplier_id' => null, 'staff_id' => $staffIds[0]],
            ['phone' => '0904445556', 'customer_id' => null, 'supplier_id' => null, 'staff_id' => $staffIds[5]],
        ];
        foreach ($phones as $p) {
            if (! DB::table('phone_numbers')->where('phone', $p['phone'])->exists()) {
                DB::table('phone_numbers')->insert($p);
            }
        }

        // 6. Danh mục sản phẩm (Giao)
        if (DB::table('product_types')->count() === 0) {
            DB::table('product_types')->insert([
                ['product_type' => 'Điện thoại'],
                ['product_type' => 'Laptop & Máy tính'],
                ['product_type' => 'Phụ kiện công nghệ'],
                ['product_type' => 'Thiết bị âm thanh'],
            ]);
        }

        $typeIds = DB::table('product_types')->orderBy('product_type_id')->pluck('product_type_id')->values();

        // 7. Sản phẩm (Giao)
        if (DB::table('products')->count() === 0) {
            DB::table('products')->insert([
                ['product_type_id' => $typeIds[0], 'product_name' => 'iPhone 16 Pro 256GB', 'stock' => 15, 'price' => 28990000],
                ['product_type_id' => $typeIds[0], 'product_name' => 'Samsung Galaxy S25 Ultra', 'stock' => 12, 'price' => 31490000],
                ['product_type_id' => $typeIds[1], 'product_name' => 'MacBook Air M3 13 inch', 'stock' => 10, 'price' => 26990000],
                ['product_type_id' => $typeIds[1], 'product_name' => 'ASUS Zenbook 14 OLED', 'stock' => 8, 'price' => 23490000],
                ['product_type_id' => $typeIds[2], 'product_name' => 'Sạc nhanh GaN 65W', 'stock' => 40, 'price' => 590000],
                ['product_type_id' => $typeIds[2], 'product_name' => 'Cáp USB-C 100W 2m', 'stock' => 60, 'price' => 250000],
                ['product_type_id' => $typeIds[2], 'product_name' => 'Chuột không dây MX Master 3S', 'stock' => 20, 'price' => 2390000],
                ['product_type_id' => $typeIds[2], 'product_name' => 'Bàn phím cơ Keychron K2', 'stock' => 18, 'price' => 1990000],
                ['product_type_id' => $typeIds[3], 'product_name' => 'Tai nghe AirPods Pro 2', 'stock' => 25, 'price' => 5690000],
                ['product_type_id' => $typeIds[3], 'product_name' => 'Loa Bluetooth Marshall Emberton II', 'stock' => 14, 'price' => 3890000],
            ]);
        }

        $prodIds = DB::table('products')->orderBy('product_id')->pluck('product_id')->values();

        // 8. Phiếu nhập hàng & Chi tiết nhập (Phú - trigger tự động cộng tồn kho)
        if (DB::table('purchase_receipts')->count() === 0) {
            $r1 = DB::table('purchase_receipts')->insertGetId(['supplier_id' => $supIds[0], 'staff_id' => $staffIds[3], 'purchase_date' => '2026-12-10']);
            $r2 = DB::table('purchase_receipts')->insertGetId(['supplier_id' => $supIds[2], 'staff_id' => $staffIds[3], 'purchase_date' => '2026-12-14']);
            $r3 = DB::table('purchase_receipts')->insertGetId(['supplier_id' => $supIds[1], 'staff_id' => $staffIds[4], 'purchase_date' => '2026-12-18']);
            $r4 = DB::table('purchase_receipts')->insertGetId(['supplier_id' => $supIds[3], 'staff_id' => $staffIds[4], 'purchase_date' => '2026-12-20']);

            DB::table('purchase_details')->insert([
                ['purchase_receipt_id' => $r1, 'product_id' => $prodIds[0], 'quantity' => 10, 'price' => 24500000],
                ['purchase_receipt_id' => $r1, 'product_id' => $prodIds[1], 'quantity' => 8, 'price' => 26800000],
                ['purchase_receipt_id' => $r2, 'product_id' => $prodIds[2], 'quantity' => 6, 'price' => 22500000],
                ['purchase_receipt_id' => $r2, 'product_id' => $prodIds[3], 'quantity' => 5, 'price' => 19800000],
                ['purchase_receipt_id' => $r3, 'product_id' => $prodIds[4], 'quantity' => 20, 'price' => 380000],
                ['purchase_receipt_id' => $r3, 'product_id' => $prodIds[8], 'quantity' => 10, 'price' => 4500000],
                ['purchase_receipt_id' => $r4, 'product_id' => $prodIds[6], 'quantity' => 10, 'price' => 1850000],
            ]);
        }

        // 9. Đơn hàng & Chi tiết đơn (Phong - trigger tự động trừ tồn kho)
        if (DB::table('orders')->count() === 0) {
            $o1 = DB::table('orders')->insertGetId(['customer_id' => $custIds[0], 'staff_id' => $staffIds[2], 'order_address' => '175 Tây Sơn, Đống Đa, Hà Nội', 'order_date' => '2026-12-16 09:30:00']);
            $o2 = DB::table('orders')->insertGetId(['customer_id' => $custIds[1], 'staff_id' => $staffIds[2], 'order_address' => '28 Nguyễn Trãi, Thanh Xuân, Hà Nội', 'order_date' => '2026-12-18 14:15:00']);
            $o3 = DB::table('orders')->insertGetId(['customer_id' => $custIds[2], 'staff_id' => $staffIds[1], 'order_address' => '120 Cầu Giấy, Cầu Giấy, Hà Nội', 'order_date' => '2026-12-19 10:45:00']);
            $o4 = DB::table('orders')->insertGetId(['customer_id' => $custIds[3], 'staff_id' => $staffIds[2], 'order_address' => '45 Lý Thường Kiệt, Hoàn Kiếm, Hà Nội', 'order_date' => '2026-12-21 16:20:00']);
            $o5 = DB::table('orders')->insertGetId(['customer_id' => $custIds[4], 'staff_id' => $staffIds[1], 'order_address' => '88 Trần Duy Hưng, Cầu Giấy, Hà Nội', 'order_date' => '2026-12-22 11:00:00']);
            $o6 = DB::table('orders')->insertGetId(['customer_id' => $custIds[5], 'staff_id' => $staffIds[2], 'order_address' => '210 Kim Mã, Ba Đình, Hà Nội', 'order_date' => '2026-12-23 08:50:00']);

            DB::table('order_details')->insert([
                ['order_id' => $o1, 'product_id' => $prodIds[0], 'quantity' => 1, 'price' => 28990000],
                ['order_id' => $o1, 'product_id' => $prodIds[8], 'quantity' => 1, 'price' => 5690000],
                ['order_id' => $o2, 'product_id' => $prodIds[2], 'quantity' => 1, 'price' => 26990000],
                ['order_id' => $o2, 'product_id' => $prodIds[6], 'quantity' => 1, 'price' => 2390000],
                ['order_id' => $o3, 'product_id' => $prodIds[4], 'quantity' => 3, 'price' => 590000],
                ['order_id' => $o3, 'product_id' => $prodIds[5], 'quantity' => 4, 'price' => 250000],
                ['order_id' => $o4, 'product_id' => $prodIds[1], 'quantity' => 1, 'price' => 31490000],
                ['order_id' => $o5, 'product_id' => $prodIds[7], 'quantity' => 2, 'price' => 1990000],
                ['order_id' => $o5, 'product_id' => $prodIds[9], 'quantity' => 1, 'price' => 3890000],
                ['order_id' => $o6, 'product_id' => $prodIds[3], 'quantity' => 1, 'price' => 23490000],
            ]);
        }

        $orderIds = DB::table('orders')->orderBy('order_id')->pluck('order_id')->values();

        // 10. Thanh toán (MPhong)
        if (DB::table('payments')->count() === 0) {
            DB::table('payments')->insert([
                ['order_id' => $orderIds[0], 'method' => 'online_banking', 'status' => 'paid', 'amount' => 34680000, 'paid_at' => '2026-12-16 09:35:00', 'txn_ref' => 'VCB20261216001', 'credit_card_last4' => null],
                ['order_id' => $orderIds[1], 'method' => 'credit_card', 'status' => 'paid', 'amount' => 29380000, 'paid_at' => '2026-12-18 14:20:00', 'txn_ref' => 'VISA20261218002', 'credit_card_last4' => '4242'],
                ['order_id' => $orderIds[2], 'method' => 'COD', 'status' => 'paid', 'amount' => 2770000, 'paid_at' => '2026-12-20 15:10:00', 'txn_ref' => null, 'credit_card_last4' => null],
                ['order_id' => $orderIds[3], 'method' => 'COD', 'status' => 'pending', 'amount' => 31490000, 'paid_at' => null, 'txn_ref' => null, 'credit_card_last4' => null],
                ['order_id' => $orderIds[4], 'method' => 'COD', 'status' => 'pending', 'amount' => 7870000, 'paid_at' => null, 'txn_ref' => null, 'credit_card_last4' => null],
                ['order_id' => $orderIds[5], 'method' => 'online_banking', 'status' => 'pending', 'amount' => 23490000, 'paid_at' => null, 'txn_ref' => 'MB20261223006', 'credit_card_last4' => null],
            ]);
        }

        // 11. Vận chuyển (MPhong)
        if (DB::table('shipments')->count() === 0) {
            DB::table('shipments')->insert([
                ['order_id' => $orderIds[0], 'staff_id' => $staffIds[5], 'status' => 'delivered', 'shipped_at' => '2026-12-17 11:00:00', 'description' => 'Đã giao thành công cho khách hàng'],
                ['order_id' => $orderIds[1], 'staff_id' => $staffIds[6], 'status' => 'delivered', 'shipped_at' => '2026-12-19 16:30:00', 'description' => 'Khách đã nhận hàng và kiểm tra'],
                ['order_id' => $orderIds[2], 'staff_id' => $staffIds[6], 'status' => 'delivered', 'shipped_at' => '2026-12-20 15:10:00', 'description' => 'Giao COD thành công, đã thu tiền'],
                ['order_id' => $orderIds[3], 'staff_id' => $staffIds[5], 'status' => 'shipping', 'shipped_at' => '2026-12-22 08:30:00', 'description' => 'Đang trên đường giao khu vực Hoàn Kiếm'],
                ['order_id' => $orderIds[4], 'staff_id' => $staffIds[6], 'status' => 'shipping', 'shipped_at' => '2026-12-23 09:00:00', 'description' => 'Đang giao khu vực Cầu Giấy'],
            ]);
        }

        if (! DB::table('schema_migrations')->where('version', '002_seed_all')->exists()) {
            DB::table('schema_migrations')->insert([
                'version' => '002_seed_all',
                'description' => 'Seed sample data for all 13 tables',
            ]);
        }
    }
}
