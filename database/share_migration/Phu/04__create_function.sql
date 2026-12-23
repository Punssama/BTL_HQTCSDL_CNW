USE [ecomm_mini];
GO

-- Function: Tính tổng tiền của một phiếu nhập hàng
CREATE OR ALTER FUNCTION dbo.fn_GetPurchaseTotal (@purchase_receipt_id BIGINT)
RETURNS DECIMAL(18,2)
AS
BEGIN
    DECLARE @total DECIMAL(18,2);
    SELECT @total = SUM(CAST(quantity AS DECIMAL(18,2)) * price)
    FROM dbo.purchase_details
    WHERE purchase_receipt_id = @purchase_receipt_id;
    RETURN ISNULL(@total, 0);
END;
GO

IF NOT EXISTS (SELECT 1 FROM dbo.schema_migrations WHERE version = 'phu_004')
    INSERT INTO dbo.schema_migrations (version, description)
    VALUES ('phu_004', N'Create function fn_GetPurchaseTotal');
GO
