USE [ecomm_mini];
GO

-- 1. Tổng tiền đã thanh toán của một đơn hàng
CREATE OR ALTER FUNCTION dbo.fn_total_paid_by_order (@order_id BIGINT)
RETURNS DECIMAL(18,2)
AS
BEGIN
    DECLARE @total DECIMAL(18,2);

    SELECT @total = COALESCE(SUM(amount), 0)
    FROM dbo.payments
    WHERE order_id = @order_id AND status = 'paid';

    RETURN @total;
END;
GO

-- 2. Danh sách vận đơn theo nhân viên giao hàng
CREATE OR ALTER FUNCTION dbo.fn_get_shipments_by_staff (@staff_id BIGINT)
RETURNS TABLE
AS
RETURN (
    SELECT shipment_id, order_id, status, shipped_at, description
    FROM dbo.shipments
    WHERE staff_id = @staff_id
);
GO

IF NOT EXISTS (SELECT 1 FROM dbo.schema_migrations WHERE version = 'mphong_004')
    INSERT INTO dbo.schema_migrations (version, description)
    VALUES ('mphong_004', N'Create functions for payments and shipments');
GO
