USE [ecomm_mini];
GO

-- =============================================
-- 1. Scalar Function: Định dạng SĐT hiển thị (VD: 0901234567 -> 0901 234 567)
-- =============================================
CREATE OR ALTER FUNCTION dbo.fn_format_phone_vn (@phone VARCHAR(20))
RETURNS VARCHAR(25)
AS
BEGIN
    DECLARE @p VARCHAR(20) = LTRIM(RTRIM(@phone));

    IF LEN(@p) = 10 AND LEFT(@p, 1) = '0'
        RETURN SUBSTRING(@p, 1, 4) + ' ' + SUBSTRING(@p, 5, 3) + ' ' + SUBSTRING(@p, 8, 3);

    IF LEN(@p) = 11 AND LEFT(@p, 1) = '0'
        RETURN SUBSTRING(@p, 1, 4) + ' ' + SUBSTRING(@p, 5, 3) + ' ' + SUBSTRING(@p, 8, 4);

    RETURN @p;
END
GO

-- =============================================
-- 2. Table-Valued Function: Lấy danh sách SĐT của 1 đối tượng
-- =============================================
CREATE OR ALTER FUNCTION dbo.fn_get_owner_phones (
    @owner_type VARCHAR(20),
    @owner_id   BIGINT
)
RETURNS TABLE
AS
RETURN (
    SELECT
        phone_number_id,
        phone,
        dbo.fn_format_phone_vn(phone) AS formatted_phone
    FROM dbo.phone_numbers
    WHERE (@owner_type = 'customer' AND customer_id = @owner_id)
       OR (@owner_type = 'supplier' AND supplier_id = @owner_id)
       OR (@owner_type = 'staff'    AND staff_id    = @owner_id)
);
GO

-- =============================================
-- 3. Views tổng hợp khách hàng & nhà cung cấp kèm danh sách SĐT
-- =============================================
CREATE OR ALTER VIEW dbo.vw_customers_with_phones
AS
SELECT
    c.customer_id,
    c.customer_code,
    c.customer_name,
    c.customer_address,
    c.is_active,
    COUNT(p.phone_number_id)                        AS phone_count,
    STRING_AGG(dbo.fn_format_phone_vn(p.phone), ', ') AS phones
FROM dbo.customers c
LEFT JOIN dbo.phone_numbers p ON p.customer_id = c.customer_id
GROUP BY
    c.customer_id,
    c.customer_code,
    c.customer_name,
    c.customer_address,
    c.is_active;
GO

CREATE OR ALTER VIEW dbo.vw_suppliers_with_phones
AS
SELECT
    s.supplier_id,
    s.supplier_code,
    s.supplier_name,
    s.is_active,
    COUNT(p.phone_number_id)                        AS phone_count,
    STRING_AGG(dbo.fn_format_phone_vn(p.phone), ', ') AS phones
FROM dbo.suppliers s
LEFT JOIN dbo.phone_numbers p ON p.supplier_id = s.supplier_id
GROUP BY
    s.supplier_id,
    s.supplier_code,
    s.supplier_name,
    s.is_active;
GO

-- =============================================
-- 4. Dữ liệu mẫu (Seed Data - chạy lại không bị trùng)
-- =============================================
IF NOT EXISTS (SELECT 1 FROM dbo.customers WHERE customer_code = 'KH00001')
    EXEC dbo.sp_customer_create 'KH00001', N'Nguyễn Minh Anh', N'175 Tây Sơn, Đống Đa, Hà Nội', '0912345678';

IF NOT EXISTS (SELECT 1 FROM dbo.customers WHERE customer_code = 'KH00002')
    EXEC dbo.sp_customer_create 'KH00002', N'Trần Quốc Bảo', N'28 Nguyễn Trãi, Thanh Xuân, Hà Nội', '0987654321';

IF NOT EXISTS (SELECT 1 FROM dbo.customers WHERE customer_code = 'KH00003')
    EXEC dbo.sp_customer_create 'KH00003', N'Lê Thu Hà', N'120 Cầu Giấy, Cầu Giấy, Hà Nội', '0904556677';

IF NOT EXISTS (SELECT 1 FROM dbo.customers WHERE customer_code = 'KH00004')
    EXEC dbo.sp_customer_create 'KH00004', N'Phạm Đức Mạnh', N'45 Lê Lợi, Hải Châu, Đà Nẵng', '0933112233';

IF NOT EXISTS (SELECT 1 FROM dbo.customers WHERE customer_code = 'KH00005')
    EXEC dbo.sp_customer_create 'KH00005', N'Hoàng Lan Phương', N'88 Nguyễn Huệ, Quận 1, TP.HCM', '0977889900';
GO

-- Thêm SĐT thứ 2 cho khách hàng KH00001 (minh họa quan hệ 1-N)
DECLARE @kh1_id BIGINT = (SELECT customer_id FROM dbo.customers WHERE customer_code = 'KH00001');
IF @kh1_id IS NOT NULL
   AND NOT EXISTS (SELECT 1 FROM dbo.phone_numbers WHERE customer_id = @kh1_id AND phone = '0912000999')
BEGIN
    EXEC dbo.sp_phone_add 'customer', @kh1_id, '0912000999';
END
GO

IF NOT EXISTS (SELECT 1 FROM dbo.suppliers WHERE supplier_code = 'NCC00001')
    EXEC dbo.sp_supplier_create 'NCC00001', N'Công ty TNHH Công nghệ Việt Phát', '02438556677';

IF NOT EXISTS (SELECT 1 FROM dbo.suppliers WHERE supplier_code = 'NCC00002')
    EXEC dbo.sp_supplier_create 'NCC00002', N'Công ty CP Phân phối Điện tử Hoàng Hà', '02839112233';

IF NOT EXISTS (SELECT 1 FROM dbo.suppliers WHERE supplier_code = 'NCC00003')
    EXEC dbo.sp_supplier_create 'NCC00003', N'Tổng kho Phụ kiện Miền Bắc', '0966123456';
GO

-- =============================================
-- 5. Ghi nhận lịch sử migration
-- =============================================
IF NOT EXISTS (SELECT 1 FROM dbo.schema_migrations WHERE version = 'nam_005')
BEGIN
    INSERT INTO dbo.schema_migrations (version, description)
    VALUES ('nam_005', N'Create functions, views, and seed sample data for customers and suppliers');
END
GO