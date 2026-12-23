CREATE OR ALTER PROCEDURE dbo.sp_product_create_transaction
    @product_code    VARCHAR(50),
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

        -- Bước 1: Kiểm tra dữ liệu đầu vào
        IF LTRIM(RTRIM(ISNULL(@product_code, ''))) = ''
            THROW 50001, N'Mã sản phẩm không được để trống.', 1;

        IF LTRIM(RTRIM(ISNULL(@product_name, N''))) = ''
            THROW 50002, N'Tên sản phẩm không được để trống.', 1;

        IF @stock < 0 OR @price < 0
            THROW 50003, N'Số lượng và giá sản phẩm không được âm.', 1;

        -- Bước 2: Kiểm tra danh mục sản phẩm
        IF NOT EXISTS (
            SELECT 1
            FROM dbo.product_types
            WHERE product_type_id = @product_type_id
        )
            THROW 50004, N'Danh mục sản phẩm không tồn tại.', 1;

        -- Bước 3: Kiểm tra mã sản phẩm
        IF EXISTS (
            SELECT 1
            FROM dbo.products
            WHERE product_code = @product_code
        )
            THROW 50005, N'Mã sản phẩm đã tồn tại.', 1;

        -- Bước 4: Thêm sản phẩm mới
        INSERT INTO dbo.products (
            product_code,
            product_type_id,
            product_name,
            stock,
            price
        )
        VALUES (
            @product_code,
            @product_type_id,
            @product_name,
            @stock,
            @price
        );

        COMMIT TRANSACTION;

        PRINT N'Thêm sản phẩm thành công!';
    END TRY
    BEGIN CATCH
        IF @@TRANCOUNT > 0
            ROLLBACK TRANSACTION;

        THROW;
    END CATCH
END;
GO

-- Lệnh kiểm tra giao tác thành công
EXEC dbo.sp_product_create_transaction
    @product_code = 'SP100',
    @product_type_id = 1,
    @product_name = N'Sữa rửa mặt',
    @stock = 100,
    @price = 150000;
GO