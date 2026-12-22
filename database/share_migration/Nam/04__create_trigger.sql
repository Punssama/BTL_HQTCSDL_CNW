USE [ecomm_mini];
GO

-- 1. Tự động viết hoa mã khách hàng khi thêm hoặc sửa
CREATE OR ALTER TRIGGER dbo.trg_customers_upper_code
ON dbo.customers
AFTER INSERT, UPDATE
AS
BEGIN
    SET NOCOUNT ON;
    IF TRIGGER_NESTLEVEL() > 1 RETURN; -- Tránh trigger tự gọi lại chính nó

    UPDATE c
    SET c.customer_code = UPPER(LTRIM(RTRIM(c.customer_code)))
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