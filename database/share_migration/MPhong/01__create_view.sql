USE [ecomm_mini];
GO

-- 1. Xem thông tin thanh toán kèm đơn hàng
CREATE OR ALTER VIEW dbo.vw_payment_details
AS
SELECT
    p.payment_id, p.order_id, o.order_date, o.order_address,
    p.method, p.status, p.amount, p.paid_at, p.txn_ref, p.created_at
FROM dbo.payments p
INNER JOIN dbo.orders o ON p.order_id = o.order_id;
GO

-- 2. Xem thông tin vận đơn kèm đơn hàng và nhân viên giao hàng
CREATE OR ALTER VIEW dbo.vw_shipment_details
AS
SELECT
    s.shipment_id, s.order_id, o.order_date, o.order_address,
    s.staff_id, st.staff_name, s.status, s.shipped_at, s.description
FROM dbo.shipments s
INNER JOIN dbo.orders o ON s.order_id = o.order_id
LEFT JOIN dbo.staffs st ON s.staff_id = st.staff_id;
GO

IF NOT EXISTS (SELECT 1 FROM dbo.schema_migrations WHERE version = 'mphong_001')
    INSERT INTO dbo.schema_migrations (version, description)
    VALUES ('mphong_001', N'Create views for payments and shipments');
GO
