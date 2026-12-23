USE [ecomm_mini];
GO

CREATE OR ALTER PROCEDURE sp_DeactivateManagerAndReassign
    @old_manager_id BIGINT,
    @new_manager_id BIGINT
AS
BEGIN
    SET NOCOUNT ON;

    BEGIN TRY
        BEGIN TRANSACTION;

        -- 1. Hai mã quản lý phải khác nhau
        IF @old_manager_id = @new_manager_id
        BEGIN
            THROW 50003, N'Lỗi: Người quản lý cũ và mới phải khác nhau!', 1;
        END

        -- 2. Kiểm tra quản lý cũ tồn tại và đang làm việc
        IF NOT EXISTS (SELECT 1 FROM staffs WHERE staff_id = @old_manager_id AND is_active = 1)
        BEGIN
            THROW 50004, N'Lỗi: Quản lý cũ không tồn tại hoặc đã nghỉ việc!', 1;
        END

        -- 3. Kiểm tra quản lý mới tồn tại và đang làm việc
        IF NOT EXISTS (SELECT 1 FROM staffs WHERE staff_id = @new_manager_id AND is_active = 1)
        BEGIN
            THROW 50005, N'Lỗi: Quản lý mới không tồn tại hoặc đã nghỉ việc!', 1;
        END

        -- 4. Chuyển toàn bộ nhân viên cấp dưới sang quản lý mới
        UPDATE staffs
        SET manager_id = @new_manager_id
        WHERE manager_id = @old_manager_id;

        -- 5. Cập nhật trạng thái nghỉ việc cho quản lý cũ
        UPDATE staffs
        SET is_active = 0
        WHERE staff_id = @old_manager_id;

        -- Cả 2 bước đều thành công thì lưu vĩnh viễn
        COMMIT TRANSACTION;
        PRINT N'Giao tác thành công: Đã bàn giao nhân viên và cập nhật trạng thái nghỉ việc!';
    END TRY
    BEGIN CATCH
        IF @@TRANCOUNT > 0
            ROLLBACK TRANSACTION;

        THROW;
    END CATCH
END;
GO