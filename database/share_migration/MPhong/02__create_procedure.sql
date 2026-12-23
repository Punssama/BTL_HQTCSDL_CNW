USE [ecomm_mini];
GO

-- 1. Tạo giao dịch thanh toán mới
CREATE OR ALTER PROCEDURE dbo.sp_payment_create
    @order_id          BIGINT,
    @method            VARCHAR(30) = 'COD',
    @status            VARCHAR(30) = 'pending',
    @amount            DECIMAL(18,2),
    @txn_ref           VARCHAR(100) = NULL,
    @credit_card_last4 CHAR(4) = NULL
AS
BEGIN
    SET NOCOUNT ON;

    INSERT INTO dbo.payments (order_id, method, status, amount, paid_at, txn_ref, credit_card_last4)
    VALUES (
        @order_id, @method, @status, @amount,
        CASE WHEN @status = 'paid' THEN SYSDATETIME() ELSE NULL END,
        @txn_ref, @credit_card_last4
    );
END;
GO

-- 2. Tạo vận đơn cho nhân viên giao hàng
CREATE OR ALTER PROCEDURE dbo.sp_shipment_create
    @order_id    BIGINT,
    @staff_id    BIGINT = NULL,
    @description NVARCHAR(255) = NULL
AS
BEGIN
    SET NOCOUNT ON;

    INSERT INTO dbo.shipments (order_id, staff_id, status, shipped_at, description)
    VALUES (@order_id, @staff_id, 'shipping', SYSDATETIME(), @description);
END;
GO

IF NOT EXISTS (SELECT 1 FROM dbo.schema_migrations WHERE version = 'mphong_002')
    INSERT INTO dbo.schema_migrations (version, description)
    VALUES ('mphong_002', N'Create stored procedures for payments and shipments');
GO
