USE [ecomm_mini];
GO

CREATE OR ALTER FUNCTION fn_CountActiveStaffByDept
(
    @department_id BIGINT
)
RETURNS INT
AS
BEGIN
    DECLARE @total INT;

    SELECT @total = COUNT(*)
    FROM staffs
    WHERE department_id = @department_id
      AND is_active = 1;

    RETURN ISNULL(@total, 0);
END;
GO