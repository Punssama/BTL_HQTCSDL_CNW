USE [ecomm_mini];
GO

-- Transaction: Thêm khách hàng mới kèm số điện thoại liên hệ đầu tiên trong cùng 1 giao tác
CREATE OR ALTER PROCEDURE dbo.sp_customer_create_with_phone
    @customer_name    NVARCHAR(150),
    @customer_address NVARCHAR(255),
    @phone            VARCHAR(20)
AS
BEGIN
    SET NOCOUNT ON;
    SET XACT_ABORT ON;

    BEGIN TRY
        BEGIN TRANSACTION;

        -- Bước 1: Kiểm tra dữ liệu đầu vào
        IF LTRIM(RTRIM(ISNULL(@phone, ''))) = ''
            THROW 50001, N'Số điện thoại không được để trống.', 1;

        -- Bước 2: Thêm khách hàng mới vào bảng customers
        INSERT INTO dbo.customers (customer_name, customer_address)
        VALUES (@customer_name, @customer_address);

        DECLARE @new_customer_id BIGINT = SCOPE_IDENTITY();

        -- Bước 3: Thêm số điện thoại liên kết vào bảng phone_numbers
        INSERT INTO dbo.phone_numbers (phone, customer_id)
        VALUES (LTRIM(RTRIM(@phone)), @new_customer_id);

        COMMIT TRANSACTION;
    END TRY
    BEGIN CATCH
        IF @@TRANCOUNT > 0
            ROLLBACK TRANSACTION;
        THROW;
    END CATCH
END
GO

IF NOT EXISTS (SELECT 1 FROM dbo.schema_migrations WHERE version = 'nam_005')
    INSERT INTO dbo.schema_migrations (version, description)
    VALUES ('nam_005', N'Create transaction procedure sp_customer_create_with_phone');
GO
