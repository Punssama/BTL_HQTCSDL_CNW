USE [ecomm_mini];
GO

-- Trigger: Chặn nhân viên tự quản lý chính mình hoặc gán quản lý đã nghỉ việc
CREATE OR ALTER TRIGGER dbo.trg_CheckStaffManager
ON dbo.staffs
AFTER INSERT, UPDATE
AS
BEGIN
    SET NOCOUNT ON;

    IF EXISTS (SELECT 1 FROM inserted WHERE manager_id = staff_id)
        THROW 50101, N'Nhân viên không thể tự làm quản lý của chính mình.', 1;

    IF (NOT EXISTS (SELECT 1 FROM deleted) OR UPDATE(manager_id))
       AND EXISTS (
           SELECT 1
           FROM inserted i
           INNER JOIN dbo.staffs m ON i.manager_id = m.staff_id
           WHERE m.is_active = 0
       )
        THROW 50102, N'Không thể chọn nhân viên đã nghỉ việc làm quản lý.', 1;
END;
GO

IF NOT EXISTS (SELECT 1 FROM dbo.schema_migrations WHERE version = 'quang_004')
    INSERT INTO dbo.schema_migrations (version, description)
    VALUES ('quang_004', N'Create trigger trg_CheckStaffManager');
GO
