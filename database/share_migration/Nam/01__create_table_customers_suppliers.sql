USE [ecomm_mini];
GO

-- 1. Bảng Khách hàng
IF OBJECT_ID(N'dbo.customers', N'U') IS NULL
CREATE TABLE dbo.customers (
    customer_id      BIGINT IDENTITY(1,1) PRIMARY KEY,
    customer_code    VARCHAR(50)   NOT NULL UNIQUE,
    customer_name    NVARCHAR(150) NOT NULL,
    customer_address NVARCHAR(255) NOT NULL,
    is_active        BIT           NOT NULL DEFAULT 1
);
GO

-- 2. Bảng Nhà cung cấp
IF OBJECT_ID(N'dbo.suppliers', N'U') IS NULL
CREATE TABLE dbo.suppliers (
    supplier_id   BIGINT IDENTITY(1,1) PRIMARY KEY,
    supplier_code VARCHAR(50)   NOT NULL UNIQUE,
    supplier_name NVARCHAR(150) NOT NULL,
    is_active     BIT           NOT NULL DEFAULT 1
);
GO

-- Ghi lịch sử migration
IF NOT EXISTS (SELECT 1 FROM dbo.schema_migrations WHERE version = 'nam_001')
    INSERT INTO dbo.schema_migrations (version, description)
    VALUES ('nam_001', N'Create customers and suppliers tables');
GO

