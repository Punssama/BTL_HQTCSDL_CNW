USE [ecomm_mini];
GO

-- Hàm tính tổng tiền của một phiếu nhập hàng theo ID
CREATE OR ALTER FUNCTION fn_GetPurchaseTotal
(
    @purchase_receipt_id BIGINT
)
RETURNS DECIMAL(18,2)
AS
BEGIN
    DECLARE @total DECIMAL(18,2);

    SELECT @total = ISNULL(SUM(quantity * price), 0)
    FROM purchase_details
    WHERE purchase_receipt_id = @purchase_receipt_id;

    RETURN @total;
END;
GO
