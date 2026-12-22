USE [ecomm_mini];
GO

-- 1. View: Xem danh sách khách hàng kèm số điện thoại
CREATE OR ALTER VIEW dbo.vw_customers_with_phones
AS
SELECT
    c.customer_id,
    c.customer_code,
    c.customer_name,
    c.customer_address,
    c.is_active,
    p.phone
FROM dbo.customers c
LEFT JOIN dbo.phone_numbers p ON c.customer_id = p.customer_id;
GO

-- 2. Function: Đếm số lượng SĐT của 1 khách hàng
CREATE OR ALTER FUNCTION dbo.fn_count_customer_phones (@customer_id BIGINT)
RETURNS INT
AS
BEGIN
    DECLARE @total INT;
    SELECT @total = COUNT(*) FROM dbo.phone_numbers WHERE customer_id = @customer_id;
    RETURN ISNULL(@total, 0);
END
GO

-- 3. Dữ liệu mẫu (chỉ chèn nếu chưa có)
IF NOT EXISTS (SELECT 1 FROM dbo.customers WHERE customer_code = 'KH001')
    INSERT INTO dbo.customers (customer_code, customer_name, customer_address)
    VALUES
        ('KH001', N'Nguyễn Minh Anh', N'175 Tây Sơn, Hà Nội'),
        ('KH002', N'Trần Quốc Bảo',   N'28 Nguyễn Trãi, Hà Nội'),
        ('KH003', N'Lê Thu Hà',       N'120 Cầu Giấy, Hà Nội');

IF NOT EXISTS (SELECT 1 FROM dbo.suppliers WHERE supplier_code = 'NCC001')
    INSERT INTO dbo.suppliers (supplier_code, supplier_name)
    VALUES
        ('NCC001', N'Công ty Công nghệ Việt Phát'),
        ('NCC002', N'Tổng kho Phụ kiện Miền Bắc');

IF NOT EXISTS (SELECT 1 FROM dbo.phone_numbers)
    INSERT INTO dbo.phone_numbers (phone, customer_id, supplier_id)
    VALUES
        ('0912345678', 1, NULL),
        ('0912000999', 1, NULL),
        ('0987654321', 2, NULL),
        ('02438556677', NULL, 1);
GO

IF NOT EXISTS (SELECT 1 FROM dbo.schema_migrations WHERE version = 'nam_005')
    INSERT INTO dbo.schema_migrations (version, description)
    VALUES ('nam_005', N'Create basic view, function and seed data');
GO