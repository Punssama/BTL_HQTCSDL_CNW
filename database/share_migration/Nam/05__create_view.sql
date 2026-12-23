USE [ecomm_mini];
GO

-- View: Xem danh sách khách hàng kèm số điện thoại liên hệ
CREATE OR ALTER VIEW dbo.vw_customers_with_phones
AS
SELECT
    c.customer_id,
    c.customer_name,
    c.customer_address,
    c.is_active,
    p.phone
FROM dbo.customers c
LEFT JOIN dbo.phone_numbers p ON c.customer_id = p.customer_id;
GO

IF NOT EXISTS (SELECT 1 FROM dbo.schema_migrations WHERE version = 'nam_005')
    INSERT INTO dbo.schema_migrations (version, description)
    VALUES ('nam_005', N'Create view vw_customers_with_phones');
GO
