USE [ecomm_mini];
GO

-- Trigger: Kiểm tra tồn kho và tự động trừ kho khi thêm chi tiết đơn hàng
CREATE OR ALTER TRIGGER dbo.trg_order_details_decrease_stock
ON dbo.order_details
AFTER INSERT
AS
BEGIN
    SET NOCOUNT ON;

    IF EXISTS (
        SELECT 1
        FROM (SELECT product_id, SUM(quantity) AS total_qty FROM inserted GROUP BY product_id) q
        INNER JOIN dbo.products p ON p.product_id = q.product_id
        WHERE p.stock < q.total_qty
    )
        THROW 50201, N'Số lượng tồn kho không đủ để đặt hàng.', 1;

    UPDATE p
    SET p.stock = p.stock - q.total_qty
    FROM dbo.products p
    INNER JOIN (SELECT product_id, SUM(quantity) AS total_qty FROM inserted GROUP BY product_id) q
        ON p.product_id = q.product_id;
END;
GO

IF NOT EXISTS (SELECT 1 FROM dbo.schema_migrations WHERE version = 'phong_002')
    INSERT INTO dbo.schema_migrations (version, description)
    VALUES ('phong_002', N'Create trigger trg_order_details_decrease_stock');
GO
