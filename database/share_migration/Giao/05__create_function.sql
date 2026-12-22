
-- 1. Tính tổng giá trị hàng tồn kho

CREATE OR ALTER FUNCTION dbo.fn_total_inventory_value()
RETURNS DECIMAL(18,2)
AS
BEGIN
    DECLARE @total DECIMAL(18,2);

    SELECT @total = SUM(stock * price)
    FROM products;

    RETURN ISNULL(@total, 0);
END;
GO


-- 2. Đếm số sản phẩm theo danh mục

CREATE OR ALTER FUNCTION dbo.fn_count_products_by_type
(
    @product_type_id BIGINT
)
RETURNS INT
AS
BEGIN
    DECLARE @total INT;

    SELECT @total = COUNT(*)
    FROM products
    WHERE product_type_id = @product_type_id;

    RETURN @total;
END;
GO
