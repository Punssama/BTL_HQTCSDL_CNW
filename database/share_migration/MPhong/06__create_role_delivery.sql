USE [ecomm_mini];
GO

IF DATABASE_PRINCIPAL_ID(N'role_admin')     IS NULL CREATE ROLE role_admin;
IF DATABASE_PRINCIPAL_ID(N'role_sales')     IS NULL CREATE ROLE role_sales;
IF DATABASE_PRINCIPAL_ID(N'role_warehouse') IS NULL CREATE ROLE role_warehouse;
IF DATABASE_PRINCIPAL_ID(N'role_hr')        IS NULL CREATE ROLE role_hr;
IF DATABASE_PRINCIPAL_ID(N'role_delivery')  IS NULL CREATE ROLE role_delivery;
IF DATABASE_PRINCIPAL_ID(N'role_auditor')   IS NULL CREATE ROLE role_auditor;
GO

-- role_admin
GRANT SELECT, INSERT, UPDATE, DELETE ON dbo.payments  TO role_admin;
GRANT SELECT, INSERT, UPDATE, DELETE ON dbo.shipments TO role_admin;
GRANT SELECT  ON dbo.vw_payment_details       TO role_admin;
GRANT SELECT  ON dbo.vw_shipment_details      TO role_admin;
GRANT EXECUTE ON dbo.sp_payment_create        TO role_admin;
GRANT EXECUTE ON dbo.sp_shipment_create       TO role_admin;
GRANT EXECUTE ON dbo.sp_complete_cod_delivery TO role_admin;
GRANT EXECUTE ON dbo.fn_total_paid_by_order   TO role_admin;
GRANT EXECUTE ON dbo.fn_count_shipments_by_staff TO role_admin;

-- role_sales
GRANT SELECT  ON dbo.vw_payment_details     TO role_sales;
GRANT SELECT  ON dbo.vw_shipment_details    TO role_sales;
GRANT EXECUTE ON dbo.sp_payment_create      TO role_sales;
GRANT EXECUTE ON dbo.fn_total_paid_by_order TO role_sales;

-- role_delivery
GRANT SELECT, INSERT, UPDATE ON dbo.shipments TO role_delivery;
GRANT SELECT, UPDATE         ON dbo.payments  TO role_delivery;
GRANT SELECT  ON dbo.vw_shipment_details      TO role_delivery;
GRANT EXECUTE ON dbo.sp_shipment_create       TO role_delivery;
GRANT EXECUTE ON dbo.sp_complete_cod_delivery TO role_delivery;
GRANT EXECUTE ON dbo.fn_count_shipments_by_staff TO role_delivery;
DENY DELETE ON dbo.payments  TO role_delivery;
DENY DELETE ON dbo.shipments TO role_delivery;

-- role_auditor
GRANT SELECT  ON dbo.vw_payment_details          TO role_auditor;
GRANT SELECT  ON dbo.vw_shipment_details         TO role_auditor;
GRANT EXECUTE ON dbo.fn_total_paid_by_order      TO role_auditor;
GRANT EXECUTE ON dbo.fn_count_shipments_by_staff TO role_auditor;
GO

IF NOT EXISTS (SELECT 1 FROM dbo.schema_migrations WHERE version = 'mphong_006')
    INSERT INTO dbo.schema_migrations (version, description)
    VALUES ('mphong_006', N'Create roles and permissions on payments and shipments');
GO
