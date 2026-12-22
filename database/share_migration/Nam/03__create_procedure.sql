USE [ecomm_mini];
GO

-- 1. Thêm khách hàng mới
CREATE OR ALTER PROCEDURE dbo.sp_customer_create
    @customer_name    NVARCHAR(150),
    @customer_address NVARCHAR(255)
AS
BEGIN
    SET NOCOUNT ON;

    INSERT INTO dbo.customers (customer_name, customer_address)
    VALUES (@customer_name, @customer_address);
END
GO

-- 2. Tìm kiếm khách hàng theo tên hoặc địa chỉ
CREATE OR ALTER PROCEDURE dbo.sp_customer_search
    @keyword NVARCHAR(150) = N''
AS
BEGIN
    SET NOCOUNT ON;

    SELECT customer_id, customer_name, customer_address, is_active
    FROM dbo.customers
    WHERE customer_name    LIKE N'%' + @keyword + N'%'
       OR customer_address LIKE N'%' + @keyword + N'%'
    ORDER BY customer_id DESC;
END
GO

-- 3. Thêm nhà cung cấp mới
CREATE OR ALTER PROCEDURE dbo.sp_supplier_create
    @supplier_name NVARCHAR(150)
AS
BEGIN
    SET NOCOUNT ON;

    INSERT INTO dbo.suppliers (supplier_name)
    VALUES (@supplier_name);
END
GO

-- 4. Thêm số điện thoại cho khách hàng hoặc nhà cung cấp
CREATE OR ALTER PROCEDURE dbo.sp_phone_add
    @phone       VARCHAR(20),
    @customer_id BIGINT = NULL,
    @supplier_id BIGINT = NULL
AS
BEGIN
    SET NOCOUNT ON;

    INSERT INTO dbo.phone_numbers (phone, customer_id, supplier_id)
    VALUES (@phone, @customer_id, @supplier_id);
END
GO

IF NOT EXISTS (SELECT 1 FROM dbo.schema_migrations WHERE version = 'nam_003')
    INSERT INTO dbo.schema_migrations (version, description)
    VALUES ('nam_003', N'Create basic stored procedures');
GO