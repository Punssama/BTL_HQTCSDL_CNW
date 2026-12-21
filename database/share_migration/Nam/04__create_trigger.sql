USE [ecomm_mini];
GO

-- =============================================
-- 1. Trigger chuẩn hóa dữ liệu bảng dbo.customers
-- =============================================
CREATE OR ALTER TRIGGER dbo.trg_customers_normalize
ON dbo.customers
AFTER INSERT, UPDATE
AS
BEGIN
    SET NOCOUNT ON;

    -- Tránh trigger tự kích hoạt lại chính nó
    IF TRIGGER_NESTLEVEL() > 1 RETURN;

    UPDATE c
    SET c.customer_code    = UPPER(LTRIM(RTRIM(c.customer_code))),
        c.customer_name    = LTRIM(RTRIM(c.customer_name)),
        c.customer_address = LTRIM(RTRIM(c.customer_address))
    FROM dbo.customers c
    INNER JOIN inserted i ON i.customer_id = c.customer_id;
END
GO

-- =============================================
-- 2. Trigger chặn xóa cứng trên dbo.customers (chuyển sang xóa mềm)
-- =============================================
CREATE OR ALTER TRIGGER dbo.trg_customers_prevent_hard_delete
ON dbo.customers
INSTEAD OF DELETE
AS
BEGIN
    SET NOCOUNT ON;

    UPDATE c
    SET c.is_active = 0
    FROM dbo.customers c
    INNER JOIN deleted d ON d.customer_id = c.customer_id;
END
GO

-- =============================================
-- 3. Trigger chuẩn hóa dữ liệu bảng dbo.suppliers
-- =============================================
CREATE OR ALTER TRIGGER dbo.trg_suppliers_normalize
ON dbo.suppliers
AFTER INSERT, UPDATE
AS
BEGIN
    SET NOCOUNT ON;

    IF TRIGGER_NESTLEVEL() > 1 RETURN;

    UPDATE s
    SET s.supplier_code = UPPER(LTRIM(RTRIM(s.supplier_code))),
        s.supplier_name = LTRIM(RTRIM(s.supplier_name))
    FROM dbo.suppliers s
    INNER JOIN inserted i ON i.supplier_id = s.supplier_id;
END
GO

-- =============================================
-- 4. Trigger chặn xóa cứng trên dbo.suppliers (chuyển sang xóa mềm)
-- =============================================
CREATE OR ALTER TRIGGER dbo.trg_suppliers_prevent_hard_delete
ON dbo.suppliers
INSTEAD OF DELETE
AS
BEGIN
    SET NOCOUNT ON;

    UPDATE s
    SET s.is_active = 0
    FROM dbo.suppliers s
    INNER JOIN deleted d ON d.supplier_id = s.supplier_id;
END
GO

-- =============================================
-- 5. Trigger kiểm tra đối tượng sở hữu SĐT phải đang hoạt động (is_active = 1)
-- =============================================
CREATE OR ALTER TRIGGER dbo.trg_phone_numbers_validate_active_owner
ON dbo.phone_numbers
AFTER INSERT, UPDATE
AS
BEGIN
    SET NOCOUNT ON;

    IF EXISTS (
        SELECT 1
        FROM inserted i
        INNER JOIN dbo.customers c ON c.customer_id = i.customer_id
        WHERE c.is_active = 0
    )
    BEGIN
        ROLLBACK TRANSACTION;
        THROW 51001, N'Không thể gắn số điện thoại cho khách hàng đang bị khóa (is_active = 0).', 1;
    END

    IF EXISTS (
        SELECT 1
        FROM inserted i
        INNER JOIN dbo.suppliers s ON s.supplier_id = i.supplier_id
        WHERE s.is_active = 0
    )
    BEGIN
        ROLLBACK TRANSACTION;
        THROW 51002, N'Không thể gắn số điện thoại cho nhà cung cấp đang bị khóa (is_active = 0).', 1;
    END
END
GO

-- =============================================
-- 6. Ghi nhận lịch sử migration
-- =============================================
IF NOT EXISTS (SELECT 1 FROM dbo.schema_migrations WHERE version = 'nam_004')
BEGIN
    INSERT INTO dbo.schema_migrations (version, description)
    VALUES ('nam_004', N'Create triggers for normalization, soft-delete protection, and active owner validation');
END
GO