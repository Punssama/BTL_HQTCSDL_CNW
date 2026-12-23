USE [ecomm_mini];
GO

-- 1. Thêm một phiếu nhập hàng mới
CREATE OR ALTER PROCEDURE sp_AddPurchaseReceipt
    @supplier_id BIGINT,
    @staff_id BIGINT,
    @purchase_date DATE
AS
BEGIN
    INSERT INTO purchase_receipts (supplier_id, staff_id, purchase_date)
    VALUES (@supplier_id, @staff_id, @purchase_date);
END;
GO

-- 2. Xem chi tiết một phiếu nhập hàng theo ID
CREATE OR ALTER PROCEDURE sp_GetPurchaseReceipt
    @purchase_receipt_id BIGINT
AS
BEGIN
    SELECT
        pr.purchase_receipt_id,
        pr.purchase_date,
        pd.product_id,
        pd.quantity,
        pd.price,
        (pd.quantity * pd.price) AS total_price
    FROM purchase_receipts pr
    JOIN purchase_details pd ON pr.purchase_receipt_id = pd.purchase_receipt_id
    WHERE pr.purchase_receipt_id = @purchase_receipt_id;
END;
GO

git commit -m "feat(db): add 02__create_procedure"
git push origin phu/purchase-receipts
