USE [ecomm_mini];
GO

-- 1. Tổng tiền đã thanh toán (paid) của một đơn hàng
CREATE OR ALTER FUNCTION dbo.fn_total_paid_by_order (@order_id BIGINT)
RETURNS DECIMAL(18,2)
AS
BEGIN
    DECLARE @total DECIMAL(18,2);
    SELECT @total = SUM(amount) FROM dbo.payments WHERE order_id = @order_id AND status = 'paid';
    RETURN ISNULL(@total, 0);
END;
GO

-- 2. Đếm số vận đơn của một nhân viên giao hàng
CREATE OR ALTER FUNCTION dbo.fn_count_shipments_by_staff (@staff_id BIGINT)
RETURNS INT
AS
BEGIN
    DECLARE @total INT;
    SELECT @total = COUNT(*) FROM dbo.shipments WHERE staff_id = @staff_id;
    RETURN ISNULL(@total, 0);
END;
GO

IF NOT EXISTS (SELECT 1 FROM dbo.schema_migrations WHERE version = 'mphong_003')
    INSERT INTO dbo.schema_migrations (version, description)
    VALUES ('mphong_003', N'Create functions for payments and shipments');
GO
