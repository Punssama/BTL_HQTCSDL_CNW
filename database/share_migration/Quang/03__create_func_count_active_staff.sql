USE [ecomm_mini];
GO

-- Function: Đếm số nhân viên đang làm việc theo phòng ban
CREATE OR ALTER FUNCTION dbo.fn_CountActiveStaffByDept (@department_id BIGINT)
RETURNS INT
AS
BEGIN
    DECLARE @total INT;
    SELECT @total = COUNT(*)
    FROM dbo.staffs
    WHERE department_id = @department_id AND is_active = 1;
    RETURN ISNULL(@total, 0);
END;
GO

IF NOT EXISTS (SELECT 1 FROM dbo.schema_migrations WHERE version = 'quang_003')
    INSERT INTO dbo.schema_migrations (version, description)
    VALUES ('quang_003', N'Create function fn_CountActiveStaffByDept');
GO
