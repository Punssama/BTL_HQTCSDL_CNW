USE [ecomm_mini];
GO

-- View: Tổng hợp đơn hàng kèm khách hàng, nhân viên và tổng tiền
CREATE OR ALTER VIEW dbo.vw_order_summary
AS
SELECT
    o.order_id,
    o.order_date,
    o.order_address,
    o.staff_id,
    c.customer_name,
    s.staff_name,
    ISNULL(SUM(CAST(od.quantity AS DECIMAL(18,2)) * od.price), 0) AS total_amount
FROM dbo.orders o
INNER JOIN dbo.customers c ON o.customer_id = c.customer_id
LEFT JOIN dbo.staffs s ON o.staff_id = s.staff_id
LEFT JOIN dbo.order_details od ON o.order_id = od.order_id
GROUP BY o.order_id, o.order_date, o.order_address, o.staff_id, c.customer_name, s.staff_name;
GO

IF NOT EXISTS (SELECT 1 FROM dbo.schema_migrations WHERE version = 'phong_003')
    INSERT INTO dbo.schema_migrations (version, description)
    VALUES ('phong_003', N'Create view vw_order_summary');
GO
