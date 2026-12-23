-- 1. Tìm kiếm sản phẩm theo tên
CREATE OR ALTER PROCEDURE dbo.sp_search_product
    @product_name NVARCHAR(200)
AS
BEGIN
    SET NOCOUNT ON;

    IF LTRIM(RTRIM(ISNULL(@product_name, N''))) = ''
    BEGIN
        THROW 50001, N'Tên sản phẩm tìm kiếm không được để trống!', 1;
    END;

    SELECT
        product_id,
        product_type_id,
        product_name,
        stock,
        price,
        is_active
    FROM products
    WHERE product_name LIKE N'%' + @product_name + '%';
END;
GO


-- 2. Thêm sản phẩm mới
CREATE OR ALTER PROCEDURE dbo.sp_add_product
    @product_type_id BIGINT,
    @product_name NVARCHAR(200),
    @stock INT,
    @price DECIMAL(18,2)
AS
BEGIN
    SET NOCOUNT ON;

    -- Kiểm tra tên sản phẩm
    IF LTRIM(RTRIM(ISNULL(@product_name, N''))) = ''
    BEGIN
        THROW 50002, N'Tên sản phẩm không được để trống!', 1;
    END;

    -- Kiểm tra số lượng và giá
    IF @stock < 0 OR @price < 0
    BEGIN
        THROW 50003, N'Số lượng và giá sản phẩm không được âm!', 1;
    END;

    -- Kiểm tra danh mục sản phẩm
    IF NOT EXISTS (
        SELECT 1
        FROM product_types
        WHERE product_type_id = @product_type_id
    )
    BEGIN
        THROW 50004, N'Danh mục sản phẩm không tồn tại!', 1;
    END;

    -- Thêm sản phẩm
    INSERT INTO products (
        product_type_id,
        product_name,
        stock,
        price
    )
    VALUES (
        @product_type_id,
        @product_name,
        @stock,
        @price
    );
END;
GO


-- 3. Cập nhật giá sản phẩm
CREATE OR ALTER PROCEDURE dbo.sp_update_product_price
    @product_id BIGINT,
    @price DECIMAL(18,2)
AS
BEGIN
    SET NOCOUNT ON;

    -- Kiểm tra giá sản phẩm
    IF @price < 0
    BEGIN
        THROW 50005, N'Giá sản phẩm không được âm!', 1;
    END;

    -- Kiểm tra sản phẩm tồn tại
    IF NOT EXISTS (
        SELECT 1
        FROM products
        WHERE product_id = @product_id
    )
    BEGIN
        THROW 50006, N'Sản phẩm không tồn tại!', 1;
    END;

    -- Cập nhật giá
    UPDATE products
    SET price = @price
    WHERE product_id = @product_id;
END;
GO