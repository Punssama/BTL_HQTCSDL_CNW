USE [ecomm_mini];
GO

-- =============================================
-- 1. Sequence tự động sinh mã khách hàng / nhà cung cấp
-- =============================================
IF OBJECT_ID(N'dbo.seq_customer_code', N'SO') IS NULL
BEGIN
    CREATE SEQUENCE dbo.seq_customer_code
        AS BIGINT START WITH 1 INCREMENT BY 1;
END
GO

IF OBJECT_ID(N'dbo.seq_supplier_code', N'SO') IS NULL
BEGIN
    CREATE SEQUENCE dbo.seq_supplier_code
        AS BIGINT START WITH 1 INCREMENT BY 1;
END
GO

-- =============================================
-- 2. CUSTOMERS - Stored Procedures
-- =============================================

-- 2.1. Thêm khách hàng (kèm SĐT tùy chọn trong 1 Transaction)
CREATE OR ALTER PROCEDURE dbo.sp_customer_create
    @customer_code    VARCHAR(50)   = NULL,
    @customer_name    NVARCHAR(150),
    @customer_address NVARCHAR(255),
    @phone            VARCHAR(20)   = NULL
AS
BEGIN
    SET NOCOUNT ON;
    SET XACT_ABORT ON;

    SET @customer_code    = NULLIF(UPPER(LTRIM(RTRIM(@customer_code))), '');
    SET @customer_name    = LTRIM(RTRIM(@customer_name));
    SET @customer_address = LTRIM(RTRIM(@customer_address));
    SET @phone            = NULLIF(LTRIM(RTRIM(@phone)), '');

    IF @customer_name IS NULL OR LEN(@customer_name) = 0
        THROW 50001, N'Tên khách hàng không được để trống.', 1;

    IF @customer_address IS NULL OR LEN(@customer_address) = 0
        THROW 50002, N'Địa chỉ khách hàng không được để trống.', 1;

    BEGIN TRY
        BEGIN TRANSACTION;

        -- Tự sinh mã KH00001 nếu không truyền mã
        IF @customer_code IS NULL
        BEGIN
            DECLARE @next_val BIGINT;
            WHILE 1 = 1
            BEGIN
                SET @next_val = NEXT VALUE FOR dbo.seq_customer_code;
                SET @customer_code = 'KH' + RIGHT('00000' + CAST(@next_val AS VARCHAR(20)), 5);
                IF NOT EXISTS (SELECT 1 FROM dbo.customers WHERE customer_code = @customer_code)
                    BREAK;
            END
        END
        ELSE IF EXISTS (SELECT 1 FROM dbo.customers WHERE customer_code = @customer_code)
        BEGIN
            THROW 50003, N'Mã khách hàng đã tồn tại.', 1;
        END

        INSERT INTO dbo.customers (customer_code, customer_name, customer_address, is_active)
        VALUES (@customer_code, @customer_name, @customer_address, 1);

        DECLARE @new_customer_id BIGINT = SCOPE_IDENTITY();

        IF @phone IS NOT NULL
        BEGIN
            INSERT INTO dbo.phone_numbers (phone, customer_id)
            VALUES (@phone, @new_customer_id);
        END

        COMMIT TRANSACTION;

        SELECT customer_id, customer_code, customer_name, customer_address, is_active
        FROM dbo.customers
        WHERE customer_id = @new_customer_id;
    END TRY
    BEGIN CATCH
        IF @@TRANCOUNT > 0 ROLLBACK TRANSACTION;
        THROW;
    END CATCH
END
GO

-- 2.2. Cập nhật thông tin khách hàng
CREATE OR ALTER PROCEDURE dbo.sp_customer_update
    @customer_id      BIGINT,
    @customer_name    NVARCHAR(150),
    @customer_address NVARCHAR(255),
    @is_active        BIT = 1
AS
BEGIN
    SET NOCOUNT ON;

    SET @customer_name    = LTRIM(RTRIM(@customer_name));
    SET @customer_address = LTRIM(RTRIM(@customer_address));

    IF NOT EXISTS (SELECT 1 FROM dbo.customers WHERE customer_id = @customer_id)
        THROW 50004, N'Không tìm thấy khách hàng.', 1;

    IF @customer_name IS NULL OR LEN(@customer_name) = 0
        THROW 50001, N'Tên khách hàng không được để trống.', 1;

    IF @customer_address IS NULL OR LEN(@customer_address) = 0
        THROW 50002, N'Địa chỉ khách hàng không được để trống.', 1;

    UPDATE dbo.customers
    SET customer_name    = @customer_name,
        customer_address = @customer_address,
        is_active        = @is_active
    WHERE customer_id = @customer_id;

    SELECT customer_id, customer_code, customer_name, customer_address, is_active
    FROM dbo.customers
    WHERE customer_id = @customer_id;
END
GO

-- 2.3. Khóa / Mở khóa (xóa mềm / khôi phục) khách hàng
CREATE OR ALTER PROCEDURE dbo.sp_customer_set_active
    @customer_id BIGINT,
    @is_active   BIT
AS
BEGIN
    SET NOCOUNT ON;

    IF NOT EXISTS (SELECT 1 FROM dbo.customers WHERE customer_id = @customer_id)
        THROW 50004, N'Không tìm thấy khách hàng.', 1;

    UPDATE dbo.customers
    SET is_active = @is_active
    WHERE customer_id = @customer_id;
END
GO

-- 2.4. Tìm kiếm & phân trang khách hàng (kèm danh sách SĐT)
CREATE OR ALTER PROCEDURE dbo.sp_customer_search
    @keyword   NVARCHAR(150) = NULL,
    @is_active BIT           = NULL,
    @page      INT           = 1,
    @page_size INT           = 10
AS
BEGIN
    SET NOCOUNT ON;

    SET @keyword   = NULLIF(LTRIM(RTRIM(@keyword)), N'');
    IF @page IS NULL OR @page < 1 SET @page = 1;
    IF @page_size IS NULL OR @page_size < 1 SET @page_size = 10;

    DECLARE @offset INT = (@page - 1) * @page_size;

    SELECT
        c.customer_id,
        c.customer_code,
        c.customer_name,
        c.customer_address,
        c.is_active,
        COUNT(p.phone_number_id)    AS phone_count,
        STRING_AGG(p.phone, ', ')   AS phones,
        COUNT(*) OVER()             AS total_count
    FROM dbo.customers c
    LEFT JOIN dbo.phone_numbers p ON p.customer_id = c.customer_id
    WHERE (@is_active IS NULL OR c.is_active = @is_active)
      AND (
          @keyword IS NULL
          OR c.customer_code    LIKE N'%' + @keyword + N'%'
          OR c.customer_name    LIKE N'%' + @keyword + N'%'
          OR c.customer_address LIKE N'%' + @keyword + N'%'
          OR EXISTS (
              SELECT 1 FROM dbo.phone_numbers p2
              WHERE p2.customer_id = c.customer_id
                AND p2.phone LIKE N'%' + @keyword + N'%'
          )
      )
    GROUP BY
        c.customer_id,
        c.customer_code,
        c.customer_name,
        c.customer_address,
        c.is_active
    ORDER BY c.customer_id DESC
    OFFSET @offset ROWS FETCH NEXT @page_size ROWS ONLY;
END
GO

-- =============================================
-- 3. SUPPLIERS - Stored Procedures
-- =============================================

-- 3.1. Thêm nhà cung cấp (kèm SĐT tùy chọn trong 1 Transaction)
CREATE OR ALTER PROCEDURE dbo.sp_supplier_create
    @supplier_code VARCHAR(50)   = NULL,
    @supplier_name NVARCHAR(150),
    @phone         VARCHAR(20)   = NULL
AS
BEGIN
    SET NOCOUNT ON;
    SET XACT_ABORT ON;

    SET @supplier_code = NULLIF(UPPER(LTRIM(RTRIM(@supplier_code))), '');
    SET @supplier_name = LTRIM(RTRIM(@supplier_name));
    SET @phone         = NULLIF(LTRIM(RTRIM(@phone)), '');

    IF @supplier_name IS NULL OR LEN(@supplier_name) = 0
        THROW 50011, N'Tên nhà cung cấp không được để trống.', 1;

    BEGIN TRY
        BEGIN TRANSACTION;

        -- Tự sinh mã NCC00001 nếu không truyền mã
        IF @supplier_code IS NULL
        BEGIN
            DECLARE @next_val BIGINT;
            WHILE 1 = 1
            BEGIN
                SET @next_val = NEXT VALUE FOR dbo.seq_supplier_code;
                SET @supplier_code = 'NCC' + RIGHT('00000' + CAST(@next_val AS VARCHAR(20)), 5);
                IF NOT EXISTS (SELECT 1 FROM dbo.suppliers WHERE supplier_code = @supplier_code)
                    BREAK;
            END
        END
        ELSE IF EXISTS (SELECT 1 FROM dbo.suppliers WHERE supplier_code = @supplier_code)
        BEGIN
            THROW 50012, N'Mã nhà cung cấp đã tồn tại.', 1;
        END

        INSERT INTO dbo.suppliers (supplier_code, supplier_name, is_active)
        VALUES (@supplier_code, @supplier_name, 1);

        DECLARE @new_supplier_id BIGINT = SCOPE_IDENTITY();

        IF @phone IS NOT NULL
        BEGIN
            INSERT INTO dbo.phone_numbers (phone, supplier_id)
            VALUES (@phone, @new_supplier_id);
        END

        COMMIT TRANSACTION;

        SELECT supplier_id, supplier_code, supplier_name, is_active
        FROM dbo.suppliers
        WHERE supplier_id = @new_supplier_id;
    END TRY
    BEGIN CATCH
        IF @@TRANCOUNT > 0 ROLLBACK TRANSACTION;
        THROW;
    END CATCH
END
GO

-- 3.2. Cập nhật nhà cung cấp
CREATE OR ALTER PROCEDURE dbo.sp_supplier_update
    @supplier_id   BIGINT,
    @supplier_name NVARCHAR(150),
    @is_active     BIT = 1
AS
BEGIN
    SET NOCOUNT ON;

    SET @supplier_name = LTRIM(RTRIM(@supplier_name));

    IF NOT EXISTS (SELECT 1 FROM dbo.suppliers WHERE supplier_id = @supplier_id)
        THROW 50013, N'Không tìm thấy nhà cung cấp.', 1;

    IF @supplier_name IS NULL OR LEN(@supplier_name) = 0
        THROW 50011, N'Tên nhà cung cấp không được để trống.', 1;

    UPDATE dbo.suppliers
    SET supplier_name = @supplier_name,
        is_active     = @is_active
    WHERE supplier_id = @supplier_id;

    SELECT supplier_id, supplier_code, supplier_name, is_active
    FROM dbo.suppliers
    WHERE supplier_id = @supplier_id;
END
GO

-- 3.3. Khóa / Mở khóa nhà cung cấp
CREATE OR ALTER PROCEDURE dbo.sp_supplier_set_active
    @supplier_id BIGINT,
    @is_active   BIT
AS
BEGIN
    SET NOCOUNT ON;

    IF NOT EXISTS (SELECT 1 FROM dbo.suppliers WHERE supplier_id = @supplier_id)
        THROW 50013, N'Không tìm thấy nhà cung cấp.', 1;

    UPDATE dbo.suppliers
    SET is_active = @is_active
    WHERE supplier_id = @supplier_id;
END
GO

-- 3.4. Tìm kiếm & phân trang nhà cung cấp (kèm danh sách SĐT)
CREATE OR ALTER PROCEDURE dbo.sp_supplier_search
    @keyword   NVARCHAR(150) = NULL,
    @is_active BIT           = NULL,
    @page      INT           = 1,
    @page_size INT           = 10
AS
BEGIN
    SET NOCOUNT ON;

    SET @keyword = NULLIF(LTRIM(RTRIM(@keyword)), N'');
    IF @page IS NULL OR @page < 1 SET @page = 1;
    IF @page_size IS NULL OR @page_size < 1 SET @page_size = 10;

    DECLARE @offset INT = (@page - 1) * @page_size;

    SELECT
        s.supplier_id,
        s.supplier_code,
        s.supplier_name,
        s.is_active,
        COUNT(p.phone_number_id)  AS phone_count,
        STRING_AGG(p.phone, ', ') AS phones,
        COUNT(*) OVER()           AS total_count
    FROM dbo.suppliers s
    LEFT JOIN dbo.phone_numbers p ON p.supplier_id = s.supplier_id
    WHERE (@is_active IS NULL OR s.is_active = @is_active)
      AND (
          @keyword IS NULL
          OR s.supplier_code LIKE N'%' + @keyword + N'%'
          OR s.supplier_name LIKE N'%' + @keyword + N'%'
          OR EXISTS (
              SELECT 1 FROM dbo.phone_numbers p2
              WHERE p2.supplier_id = s.supplier_id
                AND p2.phone LIKE N'%' + @keyword + N'%'
          )
      )
    GROUP BY
        s.supplier_id,
        s.supplier_code,
        s.supplier_name,
        s.is_active
    ORDER BY s.supplier_id DESC
    OFFSET @offset ROWS FETCH NEXT @page_size ROWS ONLY;
END
GO

-- =============================================
-- 4. PHONE_NUMBERS - Stored Procedures
-- =============================================

-- 4.1. Thêm số điện thoại cho customer / supplier / staff
CREATE OR ALTER PROCEDURE dbo.sp_phone_add
    @owner_type VARCHAR(20),
    @owner_id   BIGINT,
    @phone      VARCHAR(20)
AS
BEGIN
    SET NOCOUNT ON;

    SET @owner_type = LOWER(LTRIM(RTRIM(@owner_type)));
    SET @phone      = LTRIM(RTRIM(@phone));

    IF @owner_type = 'customer'
    BEGIN
        IF NOT EXISTS (SELECT 1 FROM dbo.customers WHERE customer_id = @owner_id AND is_active = 1)
            THROW 50021, N'Khách hàng không tồn tại hoặc đã bị khóa.', 1;

        INSERT INTO dbo.phone_numbers (phone, customer_id)
        VALUES (@phone, @owner_id);
    END
    ELSE IF @owner_type = 'supplier'
    BEGIN
        IF NOT EXISTS (SELECT 1 FROM dbo.suppliers WHERE supplier_id = @owner_id AND is_active = 1)
            THROW 50022, N'Nhà cung cấp không tồn tại hoặc đã bị khóa.', 1;

        INSERT INTO dbo.phone_numbers (phone, supplier_id)
        VALUES (@phone, @owner_id);
    END
    ELSE IF @owner_type = 'staff'
    BEGIN
        IF OBJECT_ID(N'dbo.staffs', N'U') IS NULL
            THROW 50023, N'Bảng staffs chưa được khởi tạo.', 1;

        INSERT INTO dbo.phone_numbers (phone, staff_id)
        VALUES (@phone, @owner_id);
    END
    ELSE
    BEGIN
        THROW 50024, N'owner_type không hợp lệ (chỉ nhận customer, supplier hoặc staff).', 1;
    END

    SELECT phone_number_id, phone, staff_id, customer_id, supplier_id
    FROM dbo.phone_numbers
    WHERE phone_number_id = SCOPE_IDENTITY();
END
GO

-- 4.2. Xóa số điện thoại
CREATE OR ALTER PROCEDURE dbo.sp_phone_delete
    @phone_number_id BIGINT
AS
BEGIN
    SET NOCOUNT ON;

    IF NOT EXISTS (SELECT 1 FROM dbo.phone_numbers WHERE phone_number_id = @phone_number_id)
        THROW 50025, N'Không tìm thấy số điện thoại cần xóa.', 1;

    DELETE FROM dbo.phone_numbers
    WHERE phone_number_id = @phone_number_id;
END
GO

-- =============================================
-- 5. Ghi nhận lịch sử migration
-- =============================================
IF NOT EXISTS (SELECT 1 FROM dbo.schema_migrations WHERE version = 'nam_003')
BEGIN
    INSERT INTO dbo.schema_migrations (version, description)
    VALUES ('nam_003', N'Create sequences and stored procedures for customers, suppliers, phone_numbers');
END
GO