USE [ecomm_mini];
GO

-- Transaction: Thêm sản phẩm mới (kiểm tra danh mục và rollback nếu lỗi)
CREATE OR ALTER PROCEDURE dbo.sp_product_create_transaction
    @product_type_id BIGINT,
    @product_name    NVARCHAR(200),
    @stock           INT,
    @price           DECIMAL(18,2)
AS
BEGIN
    SET NOCOUNT ON;
    SET XACT_ABORT ON;

    BEGIN TRY
        BEGIN TRANSACTION;

        IF LTRIM(RTRIM(ISNULL(@product_name, N''))) = N''
            THROW 50001, N'Tên sản phẩm không được để trống.', 1;

        IF NOT EXISTS (SELECT 1 FROM dbo.product_types WHERE product_type_id = @product_type_id)
            THROW 50002, N'Danh mục sản phẩm không tồn tại.', 1;

        INSERT INTO dbo.products (product_type_id, product_name, stock, price)
        VALUES (@product_type_id, LTRIM(RTRIM(@product_name)), @stock, @price);

        COMMIT TRANSACTION;
    END TRY
    BEGIN CATCH
        IF @@TRANCOUNT > 0 ROLLBACK TRANSACTION;
        THROW;
    END CATCH;
END;
GO

IF NOT EXISTS (SELECT 1 FROM dbo.schema_migrations WHERE version = 'giao_005')
    INSERT INTO dbo.schema_migrations (version, description)
    VALUES ('giao_005', N'Create transaction procedure sp_product_create_transaction');
GO
