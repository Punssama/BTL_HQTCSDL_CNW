USE [ecomm_mini];
GO

-- Function: Tính tổng tiền của một đơn hàng
CREATE OR ALTER FUNCTION dbo.fn_order_total_amount (@order_id BIGINT)
RETURNS DECIMAL(18,2)
AS
BEGIN
    DECLARE @total DECIMAL(18,2);
    SELECT @total = SUM(CAST(quantity AS DECIMAL(18,2)) * price)
    FROM dbo.order_details
    WHERE order_id = @order_id;
    RETURN ISNULL(@total, 0);
END;
GO

IF NOT EXISTS (SELECT 1 FROM dbo.schema_migrations WHERE version = 'phong_004')
    INSERT INTO dbo.schema_migrations (version, description)
    VALUES ('phong_004', N'Create function fn_order_total_amount');
GO
