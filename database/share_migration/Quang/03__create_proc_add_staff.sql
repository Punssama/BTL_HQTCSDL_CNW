CREATE OR ALTER PROCEDURE sp_AddStaff
    @staff_name NVARCHAR(250),
    @department_id BIGINT,
    @manager_id BIGINT = NULL
AS
BEGIN
    SET NOCOUNT ON;

    -- Kiểm tra phòng ban tồn tại
    IF NOT EXISTS (SELECT 1 FROM departments WHERE department_id = @department_id)
    BEGIN
        PRINT N'Lỗi: Mã phòng ban không tồn tại!';
        RETURN;
    END

    -- Kiểm tra mã quản lý tồn tại (nếu có truyền vào)
    IF @manager_id IS NOT NULL AND NOT EXISTS (SELECT 1 FROM staffs WHERE staff_id = @manager_id)
    BEGIN
        PRINT N'Lỗi: Mã người quản lý không tồn tại!';
        RETURN;
    END

    -- Thêm nhân viên mới
    INSERT INTO staffs (staff_name, department_id, manager_id, is_active)
    VALUES (@staff_name, @department_id, @manager_id, 1);

    PRINT N'Thêm nhân viên thành công!';
END;
GO
