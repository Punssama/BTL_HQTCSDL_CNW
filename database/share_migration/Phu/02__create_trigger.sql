USE [ecomm_mini];
GO

-- Trigger: Tự động cộng tồn kho khi thêm chi tiết phiếu nhập hàng
CREATE OR ALTER TRIGGER dbo.trg_IncreaseStockOnPurchase
ON dbo.purchase_details
AFTER INSERT
AS
BEGIN
    SET NOCOUNT ON;

    UPDATE p
    SET p.stock = p.stock + q.total_qty
    FROM dbo.products p
    INNER JOIN (SELECT product_id, SUM(quantity) AS total_qty FROM inserted GROUP BY product_id) q
        ON p.product_id = q.product_id;
END;
GO

IF NOT EXISTS (SELECT 1 FROM dbo.schema_migrations WHERE version = 'phu_002')
    INSERT INTO dbo.schema_migrations (version, description)
    VALUES ('phu_002', N'Create trigger trg_IncreaseStockOnPurchase');
GO
