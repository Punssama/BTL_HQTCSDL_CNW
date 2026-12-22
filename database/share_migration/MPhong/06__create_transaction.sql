USE [ecomm_mini];
GO

-- Giao tác xác nhận giao COD thành công và chốt thanh toán
CREATE OR ALTER PROCEDURE dbo.sp_complete_cod_delivery
    @shipment_id BIGINT,
    @note        NVARCHAR(255) = N'Giao hàng COD thành công'
AS
BEGIN
    SET NOCOUNT ON;
    SET XACT_ABORT ON;

    BEGIN TRY
        BEGIN TRANSACTION;

        DECLARE @order_id BIGINT, @ship_status VARCHAR(30);

        SELECT @order_id = order_id, @ship_status = status
        FROM dbo.shipments WITH (UPDLOCK, ROWLOCK)
        WHERE shipment_id = @shipment_id;

        IF @order_id IS NULL OR @ship_status <> 'shipping'
            THROW 50030, N'Vận đơn không tồn tại hoặc không ở trạng thái shipping.', 1;

        UPDATE dbo.shipments
        SET status = 'delivered', shipped_at = COALESCE(shipped_at, SYSDATETIME()), description = @note
        WHERE shipment_id = @shipment_id;

        UPDATE dbo.payments
        SET status = 'paid', paid_at = SYSDATETIME()
        WHERE order_id = @order_id AND method = 'COD' AND status = 'pending';

        IF @@ROWCOUNT = 0
            THROW 50031, N'Không tìm thấy thanh toán COD pending cho đơn hàng.', 1;

        COMMIT TRANSACTION;
    END TRY
    BEGIN CATCH
        IF @@TRANCOUNT > 0 ROLLBACK TRANSACTION;
        THROW;
    END CATCH;
END;
GO

IF NOT EXISTS (SELECT 1 FROM dbo.schema_migrations WHERE version = 'mphong_006')
    INSERT INTO dbo.schema_migrations (version, description)
    VALUES ('mphong_006', N'Create transaction procedure for COD delivery');
GO
