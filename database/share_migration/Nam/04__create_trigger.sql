USE [ecomm_mini];
GO

-- 1. Tự động cắt khoảng trắng thừa ở tên và địa chỉ khách hàng khi thêm hoặc sửa
DROP TRIGGER IF EXISTS dbo.trg_customers_upper_code;
GO

CREATE OR ALTER TRIGGER dbo.trg_customers_trim_data
ON dbo.customers
AFTER INSERT, UPDATE
AS
BEGIN
    SET NOCOUNT ON;
    IF TRIGGER_NESTLEVEL() > 1 RETURN; -- Tránh trigger tự gọi lại chính nó

    UPDATE c
    SET c.customer_name    = LTRIM(RTRIM(c.customer_name)),
        c.customer_address = LTRIM(RTRIM(c.customer_address))
    FROM dbo.customers c
    INNER JOIN inserted i ON c.customer_id = i.customer_id;
END
GO

-- 2. Chặn xóa cứng khách hàng -> tự động đổi sang xóa mềm (is_active = 0)
CREATE OR ALTER TRIGGER dbo.trg_customers_soft_delete
ON dbo.customers
INSTEAD OF DELETE
AS
BEGIN
    SET NOCOUNT ON;

    UPDATE c
    SET c.is_active = 0
    FROM dbo.customers c
    INNER JOIN deleted d ON c.customer_id = d.customer_id;
END
GO

IF NOT EXISTS (SELECT 1 FROM dbo.schema_migrations WHERE version = 'nam_004')
    INSERT INTO dbo.schema_migrations (version, description)
    VALUES ('nam_004', N'Create basic triggers for customers');
GO