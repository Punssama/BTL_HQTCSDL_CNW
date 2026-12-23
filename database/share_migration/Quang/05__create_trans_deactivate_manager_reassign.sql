USE [ecomm_mini];
GO

-- Transaction: Bàn giao nhân viên sang quản lý mới và cho quản lý cũ nghỉ việc
CREATE OR ALTER PROCEDURE dbo.sp_DeactivateManagerAndReassign
    @old_manager_id BIGINT,
    @new_manager_id BIGINT
AS
BEGIN
    SET NOCOUNT ON;
    SET XACT_ABORT ON;

    BEGIN TRY
        BEGIN TRANSACTION;

        IF @old_manager_id = @new_manager_id
            THROW 50103, N'Quản lý cũ và mới phải khác nhau.', 1;

        IF NOT EXISTS (SELECT 1 FROM dbo.staffs WHERE staff_id = @old_manager_id AND is_active = 1)
            THROW 50104, N'Quản lý cũ không tồn tại hoặc đã nghỉ việc.', 1;

        IF NOT EXISTS (SELECT 1 FROM dbo.staffs WHERE staff_id = @new_manager_id AND is_active = 1)
            THROW 50105, N'Quản lý mới không tồn tại hoặc đã nghỉ việc.', 1;

        DECLARE @old_parent_id BIGINT = (SELECT manager_id FROM dbo.staffs WHERE staff_id = @old_manager_id);

        -- Nếu quản lý mới đang dưới quyền quản lý cũ, nâng lên cấp trên của quản lý cũ
        UPDATE dbo.staffs
        SET manager_id = CASE WHEN @old_parent_id = @new_manager_id THEN NULL ELSE @old_parent_id END
        WHERE staff_id = @new_manager_id AND manager_id = @old_manager_id;

        -- Chuyển các nhân viên cấp dưới còn lại sang quản lý mới
        UPDATE dbo.staffs
        SET manager_id = @new_manager_id
        WHERE manager_id = @old_manager_id AND staff_id <> @new_manager_id;

        -- Cho quản lý cũ nghỉ việc
        UPDATE dbo.staffs
        SET is_active = 0
        WHERE staff_id = @old_manager_id;

        COMMIT TRANSACTION;
    END TRY
    BEGIN CATCH
        IF @@TRANCOUNT > 0 ROLLBACK TRANSACTION;
        THROW;
    END CATCH;
END;
GO

IF NOT EXISTS (SELECT 1 FROM dbo.schema_migrations WHERE version = 'quang_005')
    INSERT INTO dbo.schema_migrations (version, description)
    VALUES ('quang_005', N'Create transaction procedure sp_DeactivateManagerAndReassign');
GO
