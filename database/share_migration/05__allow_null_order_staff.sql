USE [ecomm_mini];
GO

-- Cho phép cột staff_id trong bảng dbo.orders nhận giá trị NULL
-- (Đơn hàng do khách đặt trên web sẽ để trống staff_id để nhân viên trực ca tiếp nhận & điền sau)
ALTER TABLE dbo.orders ALTER COLUMN staff_id BIGINT NULL;
GO

-- Cập nhật View vw_order_summary dùng LEFT JOIN dbo.staffs để vẫn hiển thị đơn chưa có nhân viên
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

IF NOT EXISTS (SELECT 1 FROM dbo.schema_migrations WHERE version = '005_order_nullable_staff')
    INSERT INTO dbo.schema_migrations (version, description)
    VALUES ('005_order_nullable_staff', N'Allow NULL orders.staff_id for online customer orders pending staff assignment');
GO
