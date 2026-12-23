USE [ecomm_mini];
GO

-- Tạo phiếu nhập hàng kèm chi tiết sản phẩm trong 1 Transaction
CREATE OR ALTER PROCEDURE sp_CreatePurchaseWithDetail
    @supplier_id BIGINT,
    @staff_id BIGINT,
    @purchase_date DATE,
    @product_id BIGINT,
    @quantity INT,
    @price DECIMAL(18,2)
AS
BEGIN
    BEGIN TRY
        BEGIN TRANSACTION;

        -- 1. Thêm phiếu nhập hàng mới
        INSERT INTO purchase_receipts (supplier_id, staff_id, purchase_date)
        VALUES (@supplier_id, @staff_id, @purchase_date);

        -- 2. Lấy ID phiếu nhập vừa tạo
        DECLARE @new_receipt_id BIGINT = SCOPE_IDENTITY();

        -- 3. Thêm chi tiết sản phẩm (Trigger sẽ tự cộng tồn kho ở bảng products)
        INSERT INTO purchase_details (purchase_receipt_id, product_id, quantity, price)
        VALUES (@new_receipt_id, @product_id, @quantity, @price);

        COMMIT TRANSACTION;
    END TRY
    BEGIN CATCH
        IF @@TRANCOUNT > 0
            ROLLBACK TRANSACTION;

        THROW;
    END CATCH
END;
GO
