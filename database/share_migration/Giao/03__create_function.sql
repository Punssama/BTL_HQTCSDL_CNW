USE [ecomm_mini];
GO

-- 1. Tính tổng giá trị hàng tồn kho
CREATE OR ALTER FUNCTION dbo.fn_total_inventory_value ()
RETURNS DECIMAL(18,2)
AS
BEGIN
    DECLARE @total DECIMAL(18,2);
    SELECT @total = SUM(CAST(stock AS DECIMAL(18,2)) * price) FROM dbo.products;
    RETURN ISNULL(@total, 0);
END;
GO

-- 2. Đếm số sản phẩm theo danh mục
CREATE OR ALTER FUNCTION dbo.fn_count_products_by_type (@product_type_id BIGINT)
RETURNS INT
AS
BEGIN
    DECLARE @total INT;
    SELECT @total = COUNT(*) FROM dbo.products WHERE product_type_id = @product_type_id;
    RETURN ISNULL(@total, 0);
END;
GO

IF NOT EXISTS (SELECT 1 FROM dbo.schema_migrations WHERE version = 'giao_003')
    INSERT INTO dbo.schema_migrations (version, description)
    VALUES ('giao_003', N'Create functions for products');
GO
