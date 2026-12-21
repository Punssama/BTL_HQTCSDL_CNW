USE [ecomm_mini];
GO

-- =============================================
-- 1. Tạo bảng dbo.customers (Khách hàng)
-- =============================================
IF OBJECT_ID(N'dbo.customers', N'U') IS NULL
BEGIN
    CREATE TABLE dbo.customers (
        customer_id      BIGINT IDENTITY(1,1) NOT NULL,
        customer_code    VARCHAR(50)          NOT NULL,
        customer_name    NVARCHAR(150)        NOT NULL,
        customer_address NVARCHAR(255)        NOT NULL,
        is_active        BIT                  NOT NULL
            CONSTRAINT DF_customers_is_active DEFAULT (1),

        CONSTRAINT PK_customers PRIMARY KEY CLUSTERED (customer_id),
        CONSTRAINT UQ_customers_code UNIQUE (customer_code),
        CONSTRAINT CK_customers_code_not_empty
            CHECK (LEN(LTRIM(RTRIM(customer_code))) > 0),
        CONSTRAINT CK_customers_name_not_empty
            CHECK (LEN(LTRIM(RTRIM(customer_name))) > 0),
        CONSTRAINT CK_customers_address_not_empty
            CHECK (LEN(LTRIM(RTRIM(customer_address))) > 0)
    );
END
GO

-- Index hỗ trợ lọc khách hàng đang hoạt động và tìm theo tên
IF NOT EXISTS (
    SELECT 1 FROM sys.indexes
    WHERE name = N'IX_customers_active_name'
      AND object_id = OBJECT_ID(N'dbo.customers')
)
BEGIN
    CREATE NONCLUSTERED INDEX IX_customers_active_name
        ON dbo.customers (is_active, customer_name)
        INCLUDE (customer_code, customer_address);
END
GO

-- =============================================
-- 2. Tạo bảng dbo.suppliers (Nhà cung cấp)
-- =============================================
IF OBJECT_ID(N'dbo.suppliers', N'U') IS NULL
BEGIN
    CREATE TABLE dbo.suppliers (
        supplier_id   BIGINT IDENTITY(1,1) NOT NULL,
        supplier_code VARCHAR(50)          NOT NULL,
        supplier_name NVARCHAR(150)        NOT NULL,
        is_active     BIT                  NOT NULL
            CONSTRAINT DF_suppliers_is_active DEFAULT (1),

        CONSTRAINT PK_suppliers PRIMARY KEY CLUSTERED (supplier_id),
        CONSTRAINT UQ_suppliers_code UNIQUE (supplier_code),
        CONSTRAINT CK_suppliers_code_not_empty
            CHECK (LEN(LTRIM(RTRIM(supplier_code))) > 0),
        CONSTRAINT CK_suppliers_name_not_empty
            CHECK (LEN(LTRIM(RTRIM(supplier_name))) > 0)
    );
END
GO

-- Index hỗ trợ lọc nhà cung cấp đang hoạt động và tìm theo tên
IF NOT EXISTS (
    SELECT 1 FROM sys.indexes
    WHERE name = N'IX_suppliers_active_name'
      AND object_id = OBJECT_ID(N'dbo.suppliers')
)
BEGIN
    CREATE NONCLUSTERED INDEX IX_suppliers_active_name
        ON dbo.suppliers (is_active, supplier_name)
        INCLUDE (supplier_code);
END
GO

-- =============================================
-- 3. Ghi nhận lịch sử migration (prefix 'nam_' để không trùng với nhóm)
-- =============================================
IF NOT EXISTS (SELECT 1 FROM dbo.schema_migrations WHERE version = 'nam_001')
BEGIN
    INSERT INTO dbo.schema_migrations (version, description)
    VALUES ('nam_001', N'Create tables customers, suppliers and indexes');
END
GO