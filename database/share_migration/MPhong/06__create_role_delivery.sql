USE [ecomm_mini];
GO

IF DATABASE_PRINCIPAL_ID(N'role_admin')     IS NULL CREATE ROLE role_admin;
IF DATABASE_PRINCIPAL_ID(N'role_director')  IS NULL CREATE ROLE role_director;
IF DATABASE_PRINCIPAL_ID(N'role_sales')     IS NULL CREATE ROLE role_sales;
IF DATABASE_PRINCIPAL_ID(N'role_warehouse') IS NULL CREATE ROLE role_warehouse;
IF DATABASE_PRINCIPAL_ID(N'role_delivery')  IS NULL CREATE ROLE role_delivery;
GO

-- role_admin
GRANT SELECT, INSERT, UPDATE, DELETE ON dbo.payments  TO role_admin;
GRANT SELECT, INSERT, UPDATE, DELETE ON dbo.shipments TO role_admin;
GRANT SELECT  ON dbo.vw_payment_details          TO role_admin;
GRANT SELECT  ON dbo.vw_shipment_details         TO role_admin;
GRANT EXECUTE ON dbo.sp_payment_create           TO role_admin;
GRANT EXECUTE ON dbo.sp_shipment_create          TO role_admin;
GRANT EXECUTE ON dbo.sp_complete_cod_delivery    TO role_admin;
GRANT EXECUTE ON dbo.fn_total_paid_by_order      TO role_admin;
GRANT EXECUTE ON dbo.fn_count_shipments_by_staff TO role_admin;

-- role_director (chỉ xem báo cáo)
GRANT SELECT  ON dbo.vw_payment_details          TO role_director;
GRANT SELECT  ON dbo.vw_shipment_details         TO role_director;
GRANT EXECUTE ON dbo.fn_total_paid_by_order      TO role_director;
GRANT EXECUTE ON dbo.fn_count_shipments_by_staff TO role_director;

-- role_sales
GRANT SELECT  ON dbo.vw_payment_details     TO role_sales;
GRANT SELECT  ON dbo.vw_shipment_details    TO role_sales;
GRANT EXECUTE ON dbo.sp_payment_create      TO role_sales;
GRANT EXECUTE ON dbo.fn_total_paid_by_order TO role_sales;

-- role_delivery
GRANT SELECT, INSERT, UPDATE ON dbo.shipments TO role_delivery;
GRANT SELECT, UPDATE         ON dbo.payments  TO role_delivery;
GRANT SELECT  ON dbo.vw_shipment_details         TO role_delivery;
GRANT EXECUTE ON dbo.sp_shipment_create          TO role_delivery;
GRANT EXECUTE ON dbo.sp_complete_cod_delivery    TO role_delivery;
GRANT EXECUTE ON dbo.fn_count_shipments_by_staff TO role_delivery;
DENY DELETE ON dbo.payments  TO role_delivery;
DENY DELETE ON dbo.shipments TO role_delivery;
GO

IF NOT EXISTS (SELECT 1 FROM dbo.schema_migrations WHERE version = 'mphong_006')
    INSERT INTO dbo.schema_migrations (version, description)
    VALUES ('mphong_006', N'Create 5 roles and permissions on payments and shipments');
GO
