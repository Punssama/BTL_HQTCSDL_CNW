USE [ecomm_mini];
GO

-- View tổng hợp thông tin phiếu nhập hàng và chi tiết sản phẩm nhập
CREATE OR ALTER VIEW vw_PurchaseReceiptSummary
AS
SELECT
    pr.purchase_receipt_id,
    pr.purchase_date,
    s.supplier_name,
    st.staff_name,
    p.product_name,
    pd.quantity,
    pd.price,
    (pd.quantity * pd.price) AS line_total
FROM purchase_receipts pr
JOIN suppliers s ON pr.supplier_id = s.supplier_id
JOIN staffs st ON pr.staff_id = st.staff_id
JOIN purchase_details pd ON pr.purchase_receipt_id = pd.purchase_receipt_id
JOIN products p ON pd.product_id = p.product_id;
GO
