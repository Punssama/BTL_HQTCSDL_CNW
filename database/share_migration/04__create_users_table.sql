USE [ecomm_mini];
GO

-- ==========================================================
-- 7. BẢNG NGƯỜI DÙNG ỨNG DỤNG (7 cột gọn nhẹ, đồng bộ schema)
-- ==========================================================
IF OBJECT_ID(N'dbo.users', N'U') IS NULL
BEGIN
    CREATE TABLE dbo.users (
        user_id            BIGINT IDENTITY(1,1) PRIMARY KEY,
        user_name          VARCHAR(100)  NOT NULL,
        user_password_hash VARCHAR(255)  NOT NULL,
        full_name          NVARCHAR(150) NOT NULL,
        email              VARCHAR(150)  NOT NULL,
        user_role          VARCHAR(50)   NOT NULL DEFAULT 'customer',
        is_active          BIT           NOT NULL DEFAULT 1,

        CONSTRAINT UQ_users_name  UNIQUE (user_name),
        CONSTRAINT UQ_users_email UNIQUE (email),
        CONSTRAINT CK_users_role  CHECK (user_role IN ('customer', 'admin', 'sales', 'warehouse', 'delivery'))
    );
END;
GO

-- Nếu bảng dbo.users đã tồn tại từ bản 11 cột trước đó, tự động rút gọn về đúng 7 cột
IF OBJECT_ID(N'dbo.users', N'U') IS NOT NULL
BEGIN
    IF COL_LENGTH(N'dbo.users', N'is_active') IS NULL
    BEGIN
        ALTER TABLE dbo.users ADD is_active BIT NOT NULL CONSTRAINT DF_users_is_active DEFAULT 1;
    END;

    IF COL_LENGTH(N'dbo.users', N'user_status') IS NOT NULL AND COL_LENGTH(N'dbo.users', N'deleted_at') IS NOT NULL
    BEGIN
        EXEC sp_executesql N'UPDATE dbo.users SET is_active = CASE WHEN user_status = ''active'' AND deleted_at IS NULL THEN 1 ELSE 0 END;';
    END;

    -- Gỡ các constraint/default liên quan tới 5 cột cần bỏ (user_code, user_status, created_at, updated_at, deleted_at)
    DECLARE @dropSql NVARCHAR(MAX) = N'';

    SELECT @dropSql += N'ALTER TABLE dbo.users DROP CONSTRAINT ' + QUOTENAME(dc.name) + N';'
    FROM sys.default_constraints dc
    INNER JOIN sys.columns c ON dc.parent_object_id = c.object_id AND dc.parent_column_id = c.column_id
    WHERE dc.parent_object_id = OBJECT_ID(N'dbo.users')
      AND c.name IN (N'user_code', N'user_status', N'created_at', N'updated_at', N'deleted_at');

    SELECT @dropSql += N'ALTER TABLE dbo.users DROP CONSTRAINT ' + QUOTENAME(cc.name) + N';'
    FROM sys.check_constraints cc
    WHERE cc.parent_object_id = OBJECT_ID(N'dbo.users')
      AND cc.name = N'CK_users_status';

    SELECT @dropSql += N'ALTER TABLE dbo.users DROP CONSTRAINT ' + QUOTENAME(kc.name) + N';'
    FROM sys.key_constraints kc
    WHERE kc.parent_object_id = OBJECT_ID(N'dbo.users')
      AND kc.name = N'UQ_users_code';

    IF @dropSql <> N'' EXEC sp_executesql @dropSql;

    IF COL_LENGTH(N'dbo.users', N'user_code')   IS NOT NULL ALTER TABLE dbo.users DROP COLUMN user_code;
    IF COL_LENGTH(N'dbo.users', N'user_status') IS NOT NULL ALTER TABLE dbo.users DROP COLUMN user_status;
    IF COL_LENGTH(N'dbo.users', N'created_at')  IS NOT NULL ALTER TABLE dbo.users DROP COLUMN created_at;
    IF COL_LENGTH(N'dbo.users', N'updated_at')  IS NOT NULL ALTER TABLE dbo.users DROP COLUMN updated_at;
    IF COL_LENGTH(N'dbo.users', N'deleted_at')  IS NOT NULL ALTER TABLE dbo.users DROP COLUMN deleted_at;

    -- Bỏ vai trò director cũ (nếu có) và cập nhật ràng buộc CK_users_role còn 5 vai trò
    UPDATE c
    SET c.user_id = NULL
    FROM dbo.customers c
    INNER JOIN dbo.users u ON c.user_id = u.user_id
    WHERE u.user_role = 'director';

    DELETE FROM dbo.users WHERE user_role = 'director';

    IF EXISTS (SELECT 1 FROM sys.check_constraints WHERE parent_object_id = OBJECT_ID(N'dbo.users') AND name = N'CK_users_role')
        ALTER TABLE dbo.users DROP CONSTRAINT CK_users_role;

    ALTER TABLE dbo.users
        ADD CONSTRAINT CK_users_role CHECK (user_role IN ('customer', 'admin', 'sales', 'warehouse', 'delivery'));
END;
GO

-- Liên kết tùy chọn từ customers -> users để khách hàng đăng ký web có hồ sơ khách hàng tương ứng
IF COL_LENGTH(N'dbo.customers', N'user_id') IS NULL
BEGIN
    ALTER TABLE dbo.customers ADD user_id BIGINT NULL;
    ALTER TABLE dbo.customers
        ADD CONSTRAINT FK_customers_users FOREIGN KEY (user_id) REFERENCES dbo.users(user_id);
END;
GO

-- Ghi lịch sử migration
IF NOT EXISTS (SELECT 1 FROM dbo.schema_migrations WHERE version = '004_create_users')
    INSERT INTO dbo.schema_migrations (version, description)
    VALUES ('004_create_users', N'Create compact 7-column dbo.users table for application-level auth & RBAC');
ELSE
    UPDATE dbo.schema_migrations
    SET description = N'Create compact 7-column dbo.users table for application-level auth & RBAC'
    WHERE version = '004_create_users';
GO
