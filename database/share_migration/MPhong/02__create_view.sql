USE [ecomm_mini];
GO

-- Tổng hợp thanh toán và vận chuyển theo đơn hàng
CREATE OR ALTER VIEW dbo.vw_payment_shipment_summary
AS
SELECT
    COALESCE(p.order_id, s.order_id) AS order_id,
    o.order_date,
    o.order_address,
    p.payment_id,
    p.method AS payment_method,
    p.status AS payment_status,
    p.amount AS payment_amount,
    p.paid_at,
    s.shipment_id,
    s.staff_id,
    st.staff_name,
    s.status AS shipment_status,
    s.shipped_at
FROM dbo.payments p
FULL OUTER JOIN dbo.shipments s ON p.order_id = s.order_id
LEFT JOIN dbo.orders o ON o.order_id = COALESCE(p.order_id, s.order_id)
LEFT JOIN dbo.staffs st ON st.staff_id = s.staff_id;
GO

-- Danh sách đơn đang giao
CREATE OR ALTER VIEW dbo.vw_delivery_queue
AS
SELECT
    s.shipment_id,
    s.order_id,
    o.order_address,
    s.staff_id,
    st.staff_name,
    s.status AS shipment_status,
    p.method AS payment_method,
    p.status AS payment_status,
    CASE WHEN p.method = 'COD' AND p.status = 'pending' THEN p.amount ELSE 0 END AS amount_to_collect
FROM dbo.shipments s
INNER JOIN dbo.orders o ON o.order_id = s.order_id
LEFT JOIN dbo.staffs st ON st.staff_id = s.staff_id
LEFT JOIN dbo.payments p ON p.order_id = s.order_id
WHERE s.status = 'shipping';
GO

IF NOT EXISTS (SELECT 1 FROM dbo.schema_migrations WHERE version = 'mphong_002')
    INSERT INTO dbo.schema_migrations (version, description)
    VALUES ('mphong_002', N'Create views for payments and shipments');
GO
