USE [ecomm_mini];
GO

-- 1. Tạo đơn hàng mới
CREATE OR ALTER PROCEDURE dbo.sp_order_create
    @customer_id   BIGINT,
    @staff_id      BIGINT,
    @order_address NVARCHAR(255)
AS
BEGIN
    SET NOCOUNT ON;

    INSERT INTO dbo.orders (customer_id, staff_id, order_address)
    VALUES (@customer_id, @staff_id, LTRIM(RTRIM(@order_address)));
END;
GO

-- 2. Thêm sản phẩm vào chi tiết đơn hàng
CREATE OR ALTER PROCEDURE dbo.sp_order_add_detail
    @order_id   BIGINT,
    @product_id BIGINT,
    @quantity   INT
AS
BEGIN
    SET NOCOUNT ON;

    DECLARE @price DECIMAL(18,2) = (SELECT price FROM dbo.products WHERE product_id = @product_id);

    INSERT INTO dbo.order_details (order_id, product_id, quantity, price)
    VALUES (@order_id, @product_id, @quantity, @price);
END;
GO

IF NOT EXISTS (SELECT 1 FROM dbo.schema_migrations WHERE version = 'phong_001')
    INSERT INTO dbo.schema_migrations (version, description)
    VALUES ('phong_001', N'Create basic stored procedures for orders');
GO
