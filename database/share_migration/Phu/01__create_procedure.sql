USE [ecomm_mini];
GO

-- 1. Thêm một phiếu nhập hàng mới
CREATE OR ALTER PROCEDURE dbo.sp_AddPurchaseReceipt
    @supplier_id   BIGINT,
    @staff_id      BIGINT,
    @purchase_date DATE
AS
BEGIN
    SET NOCOUNT ON;

    INSERT INTO dbo.purchase_receipts (supplier_id, staff_id, purchase_date)
    VALUES (@supplier_id, @staff_id, @purchase_date);
END;
GO

-- 2. Xem chi tiết một phiếu nhập hàng theo ID
CREATE OR ALTER PROCEDURE dbo.sp_GetPurchaseReceipt
    @purchase_receipt_id BIGINT
AS
BEGIN
    SET NOCOUNT ON;

    SELECT
        pr.purchase_receipt_id,
        pr.purchase_date,
        pd.product_id,
        p.product_name,
        pd.quantity,
        pd.price,
        CAST(pd.quantity AS DECIMAL(18,2)) * pd.price AS total_price
    FROM dbo.purchase_receipts pr
    INNER JOIN dbo.purchase_details pd ON pr.purchase_receipt_id = pd.purchase_receipt_id
    INNER JOIN dbo.products p ON pd.product_id = p.product_id
    WHERE pr.purchase_receipt_id = @purchase_receipt_id;
END;
GO

IF NOT EXISTS (SELECT 1 FROM dbo.schema_migrations WHERE version = 'phu_001')
    INSERT INTO dbo.schema_migrations (version, description)
    VALUES ('phu_001', N'Create basic stored procedures for purchase_receipts');
GO
