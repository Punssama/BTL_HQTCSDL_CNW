USE [ecomm_mini];
GO

-- Transaction: Tạo đơn hàng mới kèm chi tiết sản phẩm đầu tiên trong cùng 1 giao tác
CREATE OR ALTER PROCEDURE dbo.sp_order_create_with_detail
    @customer_id   BIGINT,
    @staff_id      BIGINT,
    @order_address NVARCHAR(255),
    @product_id    BIGINT,
    @quantity      INT
AS
BEGIN
    SET NOCOUNT ON;
    SET XACT_ABORT ON;

    BEGIN TRY
        BEGIN TRANSACTION;

        DECLARE @price DECIMAL(18,2) = (SELECT price FROM dbo.products WHERE product_id = @product_id);

        IF @price IS NULL
            THROW 50202, N'Sản phẩm không tồn tại.', 1;

        INSERT INTO dbo.orders (customer_id, staff_id, order_address)
        VALUES (@customer_id, @staff_id, LTRIM(RTRIM(@order_address)));

        DECLARE @new_order_id BIGINT = SCOPE_IDENTITY();

        -- Trigger sẽ kiểm tra và trừ tồn kho; nếu thiếu hàng sẽ rollback cả đơn hàng
        INSERT INTO dbo.order_details (order_id, product_id, quantity, price)
        VALUES (@new_order_id, @product_id, @quantity, @price);

        COMMIT TRANSACTION;
    END TRY
    BEGIN CATCH
        IF @@TRANCOUNT > 0 ROLLBACK TRANSACTION;
        THROW;
    END CATCH;
END;
GO

IF NOT EXISTS (SELECT 1 FROM dbo.schema_migrations WHERE version = 'phong_005')
    INSERT INTO dbo.schema_migrations (version, description)
    VALUES ('phong_005', N'Create transaction procedure sp_order_create_with_detail');
GO
