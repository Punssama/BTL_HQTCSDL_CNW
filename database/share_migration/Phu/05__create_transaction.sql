USE [ecomm_mini];
GO

-- Transaction: Tạo phiếu nhập hàng kèm chi tiết sản phẩm trong cùng 1 giao tác
CREATE OR ALTER PROCEDURE dbo.sp_CreatePurchaseWithDetail
    @supplier_id   BIGINT,
    @staff_id      BIGINT,
    @purchase_date DATE,
    @product_id    BIGINT,
    @quantity      INT,
    @price         DECIMAL(18,2)
AS
BEGIN
    SET NOCOUNT ON;
    SET XACT_ABORT ON;

    BEGIN TRY
        BEGIN TRANSACTION;

        INSERT INTO dbo.purchase_receipts (supplier_id, staff_id, purchase_date)
        VALUES (@supplier_id, @staff_id, @purchase_date);

        DECLARE @new_receipt_id BIGINT = SCOPE_IDENTITY();

        -- Trigger sẽ tự cộng tồn kho cho sản phẩm
        INSERT INTO dbo.purchase_details (purchase_receipt_id, product_id, quantity, price)
        VALUES (@new_receipt_id, @product_id, @quantity, @price);

        COMMIT TRANSACTION;
    END TRY
    BEGIN CATCH
        IF @@TRANCOUNT > 0 ROLLBACK TRANSACTION;
        THROW;
    END CATCH;
END;
GO

IF NOT EXISTS (SELECT 1 FROM dbo.schema_migrations WHERE version = 'phu_005')
    INSERT INTO dbo.schema_migrations (version, description)
    VALUES ('phu_005', N'Create transaction procedure sp_CreatePurchaseWithDetail');
GO
