USE [ecomm_mini];
GO

-- Tự động cộng số lượng tồn kho khi thêm chi tiết phiếu nhập hàng
CREATE OR ALTER TRIGGER trg_IncreaseStockOnPurchase
ON purchase_details
AFTER INSERT
AS
BEGIN
    SET NOCOUNT ON;

    UPDATE p
    SET p.stock = p.stock + i.quantity
    FROM products p
    JOIN inserted i ON p.product_id = i.product_id;
END;
GO
