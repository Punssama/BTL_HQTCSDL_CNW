USE [ecomm_mini];
GO

-- 1. Tìm kiếm sản phẩm theo tên
CREATE OR ALTER PROCEDURE dbo.sp_search_product
    @product_name NVARCHAR(200) = N''
AS
BEGIN
    SET NOCOUNT ON;

    SELECT product_id, product_type_id, product_name, stock, price, is_active
    FROM dbo.products
    WHERE product_name LIKE N'%' + @product_name + N'%'
    ORDER BY product_id DESC;
END;
GO

-- 2. Thêm sản phẩm mới
CREATE OR ALTER PROCEDURE dbo.sp_add_product
    @product_type_id BIGINT,
    @product_name    NVARCHAR(200),
    @stock           INT = 0,
    @price           DECIMAL(18,2)
AS
BEGIN
    SET NOCOUNT ON;

    INSERT INTO dbo.products (product_type_id, product_name, stock, price)
    VALUES (@product_type_id, LTRIM(RTRIM(@product_name)), @stock, @price);
END;
GO

-- 3. Cập nhật giá sản phẩm
CREATE OR ALTER PROCEDURE dbo.sp_update_product_price
    @product_id BIGINT,
    @price      DECIMAL(18,2)
AS
BEGIN
    SET NOCOUNT ON;

    UPDATE dbo.products
    SET price = @price
    WHERE product_id = @product_id;
END;
GO

IF NOT EXISTS (SELECT 1 FROM dbo.schema_migrations WHERE version = 'giao_002')
    INSERT INTO dbo.schema_migrations (version, description)
    VALUES ('giao_002', N'Create stored procedures for products');
GO
