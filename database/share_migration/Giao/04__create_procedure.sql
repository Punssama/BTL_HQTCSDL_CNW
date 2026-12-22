-- 1. Tìm kiếm sản phẩm theo tên
CREATE OR ALTER PROCEDURE dbo.sp_search_product
    @product_name NVARCHAR(200)
AS
BEGIN
    SELECT *
    FROM products
    WHERE product_name LIKE N'%' + @product_name + '%';
END;
GO

-- 2. Thêm sản phẩm mới
CREATE OR ALTER PROCEDURE dbo.sp_add_product
    @product_code VARCHAR(50),
    @product_type_id BIGINT,
    @product_name NVARCHAR(200),
    @stock INT,
    @price DECIMAL(18,2)
AS
BEGIN
    IF @stock < 0 OR @price < 0
    BEGIN
        THROW 50001, N'Số lượng và giá sản phẩm không được âm!', 1;
    END;

    INSERT INTO products
        (product_code, product_type_id, product_name, stock, price)
    VALUES
        (@product_code, @product_type_id, @product_name, @stock, @price);
END;
GO

-- 3. Cập nhật giá sản phẩm
CREATE OR ALTER PROCEDURE dbo.sp_update_product_price
    @product_id BIGINT,
    @price DECIMAL(18,2)
AS
BEGIN
    IF @price < 0
    BEGIN
        THROW 50002, N'Giá sản phẩm không được âm!', 1;
    END;

    UPDATE products
    SET price = @price
    WHERE product_id = @product_id;
END;
GO