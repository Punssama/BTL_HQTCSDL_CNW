USE [ecomm_mini];
GO

-- View: Tổng hợp phiếu nhập hàng và chi tiết sản phẩm nhập
CREATE OR ALTER VIEW dbo.vw_PurchaseReceiptSummary
AS
SELECT
    pr.purchase_receipt_id,
    pr.purchase_date,
    s.supplier_name,
    st.staff_name,
    p.product_name,
    pd.quantity,
    pd.price,
    CAST(pd.quantity AS DECIMAL(18,2)) * pd.price AS line_total
FROM dbo.purchase_receipts pr
INNER JOIN dbo.suppliers s ON pr.supplier_id = s.supplier_id
INNER JOIN dbo.staffs st ON pr.staff_id = st.staff_id
INNER JOIN dbo.purchase_details pd ON pr.purchase_receipt_id = pd.purchase_receipt_id
INNER JOIN dbo.products p ON pd.product_id = p.product_id;
GO

IF NOT EXISTS (SELECT 1 FROM dbo.schema_migrations WHERE version = 'phu_003')
    INSERT INTO dbo.schema_migrations (version, description)
    VALUES ('phu_003', N'Create view vw_PurchaseReceiptSummary');
GO
