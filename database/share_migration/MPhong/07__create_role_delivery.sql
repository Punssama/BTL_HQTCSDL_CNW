USE [ecomm_mini];
GO

IF DATABASE_PRINCIPAL_ID(N'role_admin') IS NULL CREATE ROLE role_admin;
IF DATABASE_PRINCIPAL_ID(N'role_sales') IS NULL CREATE ROLE role_sales;
IF DATABASE_PRINCIPAL_ID(N'role_warehouse') IS NULL CREATE ROLE role_warehouse;
IF DATABASE_PRINCIPAL_ID(N'role_hr') IS NULL CREATE ROLE role_hr;
IF DATABASE_PRINCIPAL_ID(N'role_delivery') IS NULL CREATE ROLE role_delivery;
IF DATABASE_PRINCIPAL_ID(N'role_auditor') IS NULL CREATE ROLE role_auditor;
GO

-- role_admin: Toàn quyền trên 2 bảng của Minh Phong
GRANT SELECT, INSERT, UPDATE, DELETE ON dbo.payments TO role_admin;
GRANT SELECT, INSERT, UPDATE, DELETE ON dbo.shipments TO role_admin;
GRANT SELECT ON dbo.vw_payment_shipment_summary TO role_admin;
GRANT SELECT ON dbo.vw_delivery_queue TO role_admin;
GRANT EXECUTE ON dbo.sp_record_payment TO role_admin;
GRANT EXECUTE ON dbo.sp_assign_shipment TO role_admin;
GRANT EXECUTE ON dbo.sp_complete_cod_delivery TO role_admin;
GRANT EXECUTE ON dbo.fn_total_paid_by_order TO role_admin;
GRANT SELECT ON dbo.fn_get_shipments_by_staff TO role_admin;
GO

-- role_sales: Xem tổng hợp, tạo thanh toán & kiểm tra tiền đã thu
GRANT SELECT ON dbo.vw_payment_shipment_summary TO role_sales;
GRANT EXECUTE ON dbo.sp_record_payment TO role_sales;
GRANT EXECUTE ON dbo.fn_total_paid_by_order TO role_sales;
DENY DELETE ON dbo.payments TO role_sales;
DENY UPDATE, DELETE ON dbo.shipments TO role_sales;
GO

-- role_warehouse: Không phụ trách thanh toán & vận chuyển
DENY SELECT, INSERT, UPDATE, DELETE ON dbo.payments TO role_warehouse;
DENY SELECT, INSERT, UPDATE, DELETE ON dbo.shipments TO role_warehouse;
GO

-- role_hr: Không phụ trách thanh toán & vận chuyển
DENY SELECT, INSERT, UPDATE, DELETE ON dbo.payments TO role_hr;
DENY SELECT, INSERT, UPDATE, DELETE ON dbo.shipments TO role_hr;
GO

-- role_delivery: Quản lý vận đơn & chốt thanh toán COD, cấm xóa
GRANT SELECT, INSERT, UPDATE ON dbo.shipments TO role_delivery;
GRANT SELECT, UPDATE ON dbo.payments TO role_delivery;
GRANT SELECT ON dbo.vw_delivery_queue TO role_delivery;
GRANT EXECUTE ON dbo.sp_assign_shipment TO role_delivery;
GRANT EXECUTE ON dbo.sp_complete_cod_delivery TO role_delivery;
GRANT SELECT ON dbo.fn_get_shipments_by_staff TO role_delivery;
DENY DELETE ON dbo.payments TO role_delivery;
DENY DELETE ON dbo.shipments TO role_delivery;
GO

-- role_auditor: Chỉ đọc View & Function báo cáo
GRANT SELECT ON dbo.vw_payment_shipment_summary TO role_auditor;
GRANT SELECT ON dbo.vw_delivery_queue TO role_auditor;
GRANT EXECUTE ON dbo.fn_total_paid_by_order TO role_auditor;
GRANT SELECT ON dbo.fn_get_shipments_by_staff TO role_auditor;
DENY INSERT, UPDATE, DELETE ON dbo.payments TO role_auditor;
DENY INSERT, UPDATE, DELETE ON dbo.shipments TO role_auditor;
GO

IF NOT EXISTS (SELECT 1 FROM dbo.schema_migrations WHERE version = 'mphong_007')
    INSERT INTO dbo.schema_migrations (version, description)
    VALUES ('mphong_007', N'Grant and deny role permissions on payments and shipments');
GO
