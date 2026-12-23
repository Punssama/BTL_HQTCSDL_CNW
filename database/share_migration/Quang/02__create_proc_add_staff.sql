USE [ecomm_mini];
GO

-- Thêm nhân viên mới
CREATE OR ALTER PROCEDURE dbo.sp_AddStaff
    @staff_name    NVARCHAR(250),
    @department_id BIGINT,
    @manager_id    BIGINT = NULL
AS
BEGIN
    SET NOCOUNT ON;

    INSERT INTO dbo.staffs (staff_name, department_id, manager_id)
    VALUES (LTRIM(RTRIM(@staff_name)), @department_id, @manager_id);
END;
GO

IF NOT EXISTS (SELECT 1 FROM dbo.schema_migrations WHERE version = 'quang_002')
    INSERT INTO dbo.schema_migrations (version, description)
    VALUES ('quang_002', N'Create procedure sp_AddStaff');
GO
