USE [ecomm_mini];
GO

-- ==========================================================
-- SEED DỮ LIỆU MẪU ĐẦY ĐỦ CHO TOÀN HỆ THỐNG (13 BẢNG)
-- Chạy an toàn nhiều lần (chỉ chèn khi bảng đang trống)
-- ==========================================================

-- 1. Phòng ban (Quang)
IF NOT EXISTS (SELECT 1 FROM dbo.departments)
INSERT INTO dbo.departments (department_name)
VALUES
    (N'Phòng Quản Trị'),
    (N'Phòng Kinh Doanh'),
    (N'Phòng Kho Vận'),
    (N'Phòng Giao Hàng');
GO

-- 2. Nhân viên (Quang)
IF NOT EXISTS (SELECT 1 FROM dbo.staffs)
BEGIN
    INSERT INTO dbo.staffs (staff_name, department_id, manager_id) VALUES (N'Đặng Huy Phong', 1, NULL);
    INSERT INTO dbo.staffs (staff_name, department_id, manager_id) VALUES (N'Nguyễn Việt Quang', 2, 1);
    INSERT INTO dbo.staffs (staff_name, department_id, manager_id) VALUES (N'Hoàng Bảo Nam', 2, 2);
    INSERT INTO dbo.staffs (staff_name, department_id, manager_id) VALUES (N'Trần Đức Phú', 3, 1);
    INSERT INTO dbo.staffs (staff_name, department_id, manager_id) VALUES (N'Đinh Tiến Giao', 3, 4);
    INSERT INTO dbo.staffs (staff_name, department_id, manager_id) VALUES (N'Nguyễn Minh Phong', 4, 1);
    INSERT INTO dbo.staffs (staff_name, department_id, manager_id) VALUES (N'Lê Văn Hùng', 4, 6);
END;
GO

-- 3. Khách hàng (Nam)
IF (SELECT COUNT(*) FROM dbo.customers) < 6
BEGIN
    IF NOT EXISTS (SELECT 1 FROM dbo.customers WHERE customer_name = N'Nguyễn Minh Anh')
        INSERT INTO dbo.customers (customer_name, customer_address) VALUES (N'Nguyễn Minh Anh', N'175 Tây Sơn, Đống Đa, Hà Nội');
    IF NOT EXISTS (SELECT 1 FROM dbo.customers WHERE customer_name = N'Trần Quốc Bảo')
        INSERT INTO dbo.customers (customer_name, customer_address) VALUES (N'Trần Quốc Bảo', N'28 Nguyễn Trãi, Thanh Xuân, Hà Nội');
    IF NOT EXISTS (SELECT 1 FROM dbo.customers WHERE customer_name = N'Lê Thu Hà')
        INSERT INTO dbo.customers (customer_name, customer_address) VALUES (N'Lê Thu Hà', N'120 Cầu Giấy, Cầu Giấy, Hà Nội');
    IF NOT EXISTS (SELECT 1 FROM dbo.customers WHERE customer_name = N'Phạm Đức Mạnh')
        INSERT INTO dbo.customers (customer_name, customer_address) VALUES (N'Phạm Đức Mạnh', N'45 Lý Thường Kiệt, Hoàn Kiếm, Hà Nội');
    IF NOT EXISTS (SELECT 1 FROM dbo.customers WHERE customer_name = N'Vũ Ngọc Linh')
        INSERT INTO dbo.customers (customer_name, customer_address) VALUES (N'Vũ Ngọc Linh', N'88 Trần Duy Hưng, Cầu Giấy, Hà Nội');
    IF NOT EXISTS (SELECT 1 FROM dbo.customers WHERE customer_name = N'Đỗ Hoàng Sơn')
        INSERT INTO dbo.customers (customer_name, customer_address) VALUES (N'Đỗ Hoàng Sơn', N'210 Kim Mã, Ba Đình, Hà Nội');
END;
GO

-- 4. Nhà cung cấp (Nam)
IF (SELECT COUNT(*) FROM dbo.suppliers) < 4
BEGIN
    IF NOT EXISTS (SELECT 1 FROM dbo.suppliers WHERE supplier_name = N'Công ty Công nghệ Việt Phát')
        INSERT INTO dbo.suppliers (supplier_name) VALUES (N'Công ty Công nghệ Việt Phát');
    IF NOT EXISTS (SELECT 1 FROM dbo.suppliers WHERE supplier_name = N'Tổng kho Phụ kiện Miền Bắc')
        INSERT INTO dbo.suppliers (supplier_name) VALUES (N'Tổng kho Phụ kiện Miền Bắc');
    IF NOT EXISTS (SELECT 1 FROM dbo.suppliers WHERE supplier_name = N'Nhà phân phối Điện tử Toàn Cầu')
        INSERT INTO dbo.suppliers (supplier_name) VALUES (N'Nhà phân phối Điện tử Toàn Cầu');
    IF NOT EXISTS (SELECT 1 FROM dbo.suppliers WHERE supplier_name = N'Công ty Thiết bị Văn phòng Á Đông')
        INSERT INTO dbo.suppliers (supplier_name) VALUES (N'Công ty Thiết bị Văn phòng Á Đông');
END;
GO

-- 5. Số điện thoại (Nam - gắn với khách hàng, NCC và nhân viên)
IF (SELECT COUNT(*) FROM dbo.phone_numbers) < 10
BEGIN
    IF NOT EXISTS (SELECT 1 FROM dbo.phone_numbers WHERE phone = '0912345678')
        INSERT INTO dbo.phone_numbers (phone, customer_id) VALUES ('0912345678', 1);
    IF NOT EXISTS (SELECT 1 FROM dbo.phone_numbers WHERE phone = '0912000999')
        INSERT INTO dbo.phone_numbers (phone, customer_id) VALUES ('0912000999', 1);
    IF NOT EXISTS (SELECT 1 FROM dbo.phone_numbers WHERE phone = '0987654321')
        INSERT INTO dbo.phone_numbers (phone, customer_id) VALUES ('0987654321', 2);
    IF NOT EXISTS (SELECT 1 FROM dbo.phone_numbers WHERE phone = '0934567890')
        INSERT INTO dbo.phone_numbers (phone, customer_id) VALUES ('0934567890', 3);
    IF NOT EXISTS (SELECT 1 FROM dbo.phone_numbers WHERE phone = '0966112233')
        INSERT INTO dbo.phone_numbers (phone, customer_id) VALUES ('0966112233', 4);
    IF NOT EXISTS (SELECT 1 FROM dbo.phone_numbers WHERE phone = '0977445566')
        INSERT INTO dbo.phone_numbers (phone, customer_id) VALUES ('0977445566', 5);
    IF NOT EXISTS (SELECT 1 FROM dbo.phone_numbers WHERE phone = '02438556677')
        INSERT INTO dbo.phone_numbers (phone, supplier_id) VALUES ('02438556677', 1);
    IF NOT EXISTS (SELECT 1 FROM dbo.phone_numbers WHERE phone = '02439112233')
        INSERT INTO dbo.phone_numbers (phone, supplier_id) VALUES ('02439112233', 2);
    IF NOT EXISTS (SELECT 1 FROM dbo.phone_numbers WHERE phone = '0901112223')
        INSERT INTO dbo.phone_numbers (phone, staff_id) VALUES ('0901112223', 1);
    IF NOT EXISTS (SELECT 1 FROM dbo.phone_numbers WHERE phone = '0904445556')
        INSERT INTO dbo.phone_numbers (phone, staff_id) VALUES ('0904445556', 6);
END;
GO

-- 6. Danh mục sản phẩm (Giao)
IF NOT EXISTS (SELECT 1 FROM dbo.product_types)
INSERT INTO dbo.product_types (product_type)
VALUES
    (N'Điện thoại'),
    (N'Laptop & Máy tính'),
    (N'Phụ kiện công nghệ'),
    (N'Thiết bị âm thanh');
GO

-- 7. Sản phẩm (Giao)
IF NOT EXISTS (SELECT 1 FROM dbo.products)
INSERT INTO dbo.products (product_type_id, product_name, stock, price)
VALUES
    (1, N'iPhone 16 Pro 256GB',               15, 28990000),
    (1, N'Samsung Galaxy S25 Ultra',          12, 31490000),
    (2, N'MacBook Air M3 13 inch',            10, 26990000),
    (2, N'ASUS Zenbook 14 OLED',               8, 23490000),
    (3, N'Sạc nhanh GaN 65W',                 40,   590000),
    (3, N'Cáp USB-C 100W 2m',                 60,   250000),
    (3, N'Chuột không dây MX Master 3S',      20,  2390000),
    (3, N'Bàn phím cơ Keychron K2',           18,  1990000),
    (4, N'Tai nghe AirPods Pro 2',            25,  5690000),
    (4, N'Loa Bluetooth Marshall Emberton II', 14, 3890000);
GO

-- 8. Phiếu nhập hàng & Chi tiết nhập (Phú - trigger tự động cộng tồn kho)
IF NOT EXISTS (SELECT 1 FROM dbo.purchase_receipts)
BEGIN
    INSERT INTO dbo.purchase_receipts (supplier_id, staff_id, purchase_date)
    VALUES
        (1, 4, '2026-12-10'),
        (3, 4, '2026-12-14'),
        (2, 5, '2026-12-18'),
        (4, 5, '2026-12-20');

    INSERT INTO dbo.purchase_details (purchase_receipt_id, product_id, quantity, price)
    VALUES
        (1, 1, 10, 24500000),
        (1, 2,  8, 26800000),
        (2, 3,  6, 22500000),
        (2, 4,  5, 19800000),
        (3, 5, 20,   380000),
        (3, 9, 10,  4500000),
        (4, 7, 10,  1850000);
END;
GO

-- 9. Đơn hàng & Chi tiết đơn hàng (Phong - trigger tự động trừ tồn kho)
IF NOT EXISTS (SELECT 1 FROM dbo.orders)
BEGIN
    INSERT INTO dbo.orders (customer_id, staff_id, order_address, order_date)
    VALUES
        (1, 3, N'175 Tây Sơn, Đống Đa, Hà Nội',       '2026-12-16 09:30:00'),
        (2, 3, N'28 Nguyễn Trãi, Thanh Xuân, Hà Nội', '2026-12-18 14:15:00'),
        (3, 2, N'120 Cầu Giấy, Cầu Giấy, Hà Nội',     '2026-12-19 10:45:00'),
        (4, 3, N'45 Lý Thường Kiệt, Hoàn Kiếm, HN',   '2026-12-21 16:20:00'),
        (5, 2, N'88 Trần Duy Hưng, Cầu Giấy, Hà Nội', '2026-12-22 11:00:00'),
        (6, 3, N'210 Kim Mã, Ba Đình, Hà Nội',        '2026-12-23 08:50:00');

    INSERT INTO dbo.order_details (order_id, product_id, quantity, price)
    VALUES
        (1, 1, 1, 28990000),
        (1, 9, 1,  5690000),
        (2, 3, 1, 26990000),
        (2, 7, 1,  2390000),
        (3, 5, 3,   590000),
        (3, 6, 4,   250000),
        (4, 2, 1, 31490000),
        (5, 8, 2,  1990000),
        (5, 10, 1, 3890000),
        (6, 4, 1, 23490000);
END;
GO

-- 10. Thanh toán (MPhong)
IF NOT EXISTS (SELECT 1 FROM dbo.payments)
INSERT INTO dbo.payments (order_id, method, status, amount, paid_at, txn_ref, credit_card_last4)
VALUES
    (1, 'online_banking', 'paid',    34680000, '2026-12-16 09:35:00', 'VCB20261216001',  NULL),
    (2, 'credit_card',    'paid',    29380000, '2026-12-18 14:20:00', 'VISA20261218002', '4242'),
    (3, 'COD',            'paid',     2770000, '2026-12-20 15:10:00', NULL,              NULL),
    (4, 'COD',            'pending', 31490000, NULL,                  NULL,              NULL),
    (5, 'COD',            'pending',  7870000, NULL,                  NULL,              NULL),
    (6, 'online_banking', 'pending', 23490000, NULL,                  'MB20261223006',   NULL);
GO

-- 11. Vận chuyển (MPhong)
IF NOT EXISTS (SELECT 1 FROM dbo.shipments)
INSERT INTO dbo.shipments (order_id, staff_id, status, shipped_at, description)
VALUES
    (1, 6, 'delivered', '2026-12-17 11:00:00', N'Đã giao thành công cho khách hàng'),
    (2, 7, 'delivered', '2026-12-19 16:30:00', N'Khách đã nhận hàng và kiểm tra'),
    (3, 7, 'delivered', '2026-12-20 15:10:00', N'Giao COD thành công, đã thu tiền'),
    (4, 6, 'shipping',  '2026-12-22 08:30:00', N'Đang trên đường giao khu vực Hoàn Kiếm'),
    (5, 7, 'shipping',  '2026-12-23 09:00:00', N'Đang giao khu vực Cầu Giấy');
GO

IF NOT EXISTS (SELECT 1 FROM dbo.schema_migrations WHERE version = '002_seed_all')
    INSERT INTO dbo.schema_migrations (version, description)
    VALUES ('002_seed_all', N'Seed sample data for all 13 tables');
GO
