USE [ecomm_mini];
GO

-- 1. Tự điền paid_at & chặn đổi ngược từ paid về pending/failed
CREATE OR ALTER TRIGGER dbo.trg_payments_check_status
ON dbo.payments
AFTER INSERT, UPDATE
AS
BEGIN
    SET NOCOUNT ON;
    IF TRIGGER_NESTLEVEL() > 1 RETURN;

    IF EXISTS (
        SELECT 1 FROM deleted d
        INNER JOIN inserted i ON i.payment_id = d.payment_id
        WHERE d.status = 'paid' AND i.status IN ('pending', 'failed')
    )
        THROW 50021, N'Không thể chuyển thanh toán đã paid về pending hoặc failed.', 1;

    UPDATE p SET paid_at = SYSDATETIME()
    FROM dbo.payments p
    INNER JOIN inserted i ON i.payment_id = p.payment_id
    WHERE i.status = 'paid' AND p.paid_at IS NULL;
END;
GO

-- 2. Tự điền shipped_at & chặn vận đơn đã kết thúc quay lại shipping
CREATE OR ALTER TRIGGER dbo.trg_shipments_check_status
ON dbo.shipments
AFTER INSERT, UPDATE
AS
BEGIN
    SET NOCOUNT ON;
    IF TRIGGER_NESTLEVEL() > 1 RETURN;

    IF EXISTS (
        SELECT 1 FROM deleted d
        INNER JOIN inserted i ON i.shipment_id = d.shipment_id
        WHERE d.status IN ('delivered', 'returned', 'cancelled') AND i.status = 'shipping'
    )
        THROW 50022, N'Không thể chuyển vận đơn đã kết thúc quay lại shipping.', 1;

    UPDATE s SET shipped_at = SYSDATETIME()
    FROM dbo.shipments s
    INNER JOIN inserted i ON i.shipment_id = s.shipment_id
    WHERE i.status IN ('shipping', 'delivered') AND s.shipped_at IS NULL;
END;
GO

IF NOT EXISTS (SELECT 1 FROM dbo.schema_migrations WHERE version = 'mphong_004')
    INSERT INTO dbo.schema_migrations (version, description)
    VALUES ('mphong_004', N'Create triggers for payments and shipments');
GO
