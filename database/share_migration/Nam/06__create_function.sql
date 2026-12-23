USE [ecomm_mini];
GO

-- Function: Đếm tổng số lượng số điện thoại của một khách hàng
CREATE OR ALTER FUNCTION dbo.fn_count_customer_phones (@customer_id BIGINT)
RETURNS INT
AS
BEGIN
    DECLARE @total INT;
    SELECT @total = COUNT(*)
    FROM dbo.phone_numbers
    WHERE customer_id = @customer_id;
    RETURN ISNULL(@total, 0);
END
GO

IF NOT EXISTS (SELECT 1 FROM dbo.schema_migrations WHERE version = 'nam_006')
    INSERT INTO dbo.schema_migrations (version, description)
    VALUES ('nam_006', N'Create function fn_count_customer_phones');
GO
