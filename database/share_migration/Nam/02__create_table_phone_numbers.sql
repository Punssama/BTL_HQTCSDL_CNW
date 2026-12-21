USE [ecomm_mini];
GO

-- =============================================
-- 1. Tạo bảng dbo.phone_numbers (Số điện thoại liên hệ)
-- =============================================
IF OBJECT_ID(N'dbo.phone_numbers', N'U') IS NULL
BEGIN
    CREATE TABLE dbo.phone_numbers (
        phone_number_id BIGINT IDENTITY(1,1) NOT NULL,
        phone           VARCHAR(20)          NOT NULL,
        staff_id        BIGINT               NULL,
        customer_id     BIGINT               NULL,
        supplier_id     BIGINT               NULL,

        CONSTRAINT PK_phone_numbers PRIMARY KEY CLUSTERED (phone_number_id),

        -- Khóa ngoại tới customers và suppliers
        CONSTRAINT FK_phone_numbers_customers
            FOREIGN KEY (customer_id) REFERENCES dbo.customers (customer_id),
        CONSTRAINT FK_phone_numbers_suppliers
            FOREIGN KEY (supplier_id) REFERENCES dbo.suppliers (supplier_id),

        -- Ràng buộc định dạng SĐT: 9-15 ký tự, chỉ gồm số (có thể bắt đầu bằng '+')
        CONSTRAINT CK_phone_numbers_format CHECK (
            LEN(phone) BETWEEN 9 AND 15
            AND (phone LIKE '[0-9]%' OR phone LIKE '+[0-9]%')
            AND SUBSTRING(phone, 2, 20) NOT LIKE '%[^0-9]%'
        ),

        -- Ràng buộc Exclusive Arc: mỗi dòng SĐT chỉ thuộc đúng 1 đối tượng
        CONSTRAINT CK_phone_numbers_single_owner CHECK (
            (CASE WHEN staff_id    IS NOT NULL THEN 1 ELSE 0 END) +
            (CASE WHEN customer_id IS NOT NULL THEN 1 ELSE 0 END) +
            (CASE WHEN supplier_id IS NOT NULL THEN 1 ELSE 0 END) = 1
        )
    );
END
GO

-- Tự động gắn khóa ngoại tới dbo.staffs khi bảng của Quang đã được tạo
IF OBJECT_ID(N'dbo.staffs', N'U') IS NOT NULL
   AND OBJECT_ID(N'dbo.FK_phone_numbers_staffs', N'F') IS NULL
BEGIN
    EXEC(N'
        ALTER TABLE dbo.phone_numbers
        ADD CONSTRAINT FK_phone_numbers_staffs
            FOREIGN KEY (staff_id) REFERENCES dbo.staffs (staff_id);
    ');
END
GO

-- =============================================
-- 2. Filtered Unique Indexes (Chống trùng SĐT trên cùng 1 đối tượng + tăng tốc JOIN)
-- =============================================
IF NOT EXISTS (
    SELECT 1 FROM sys.indexes
    WHERE name = N'UX_phone_numbers_customer_phone'
      AND object_id = OBJECT_ID(N'dbo.phone_numbers')
)
BEGIN
    CREATE UNIQUE NONCLUSTERED INDEX UX_phone_numbers_customer_phone
        ON dbo.phone_numbers (customer_id, phone)
        WHERE customer_id IS NOT NULL;
END
GO

IF NOT EXISTS (
    SELECT 1 FROM sys.indexes
    WHERE name = N'UX_phone_numbers_supplier_phone'
      AND object_id = OBJECT_ID(N'dbo.phone_numbers')
)
BEGIN
    CREATE UNIQUE NONCLUSTERED INDEX UX_phone_numbers_supplier_phone
        ON dbo.phone_numbers (supplier_id, phone)
        WHERE supplier_id IS NOT NULL;
END
GO

IF NOT EXISTS (
    SELECT 1 FROM sys.indexes
    WHERE name = N'UX_phone_numbers_staff_phone'
      AND object_id = OBJECT_ID(N'dbo.phone_numbers')
)
BEGIN
    CREATE UNIQUE NONCLUSTERED INDEX UX_phone_numbers_staff_phone
        ON dbo.phone_numbers (staff_id, phone)
        WHERE staff_id IS NOT NULL;
END
GO

-- =============================================
-- 3. Ghi nhận lịch sử migration
-- =============================================
IF NOT EXISTS (SELECT 1 FROM dbo.schema_migrations WHERE version = 'nam_002')
BEGIN
    INSERT INTO dbo.schema_migrations (version, description)
    VALUES ('nam_002', N'Create table phone_numbers with Exclusive Arc and filtered indexes');
END
GO