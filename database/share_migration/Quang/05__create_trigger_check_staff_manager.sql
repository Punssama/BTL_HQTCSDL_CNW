USE [ecomm_mini];
GO

CREATE OR ALTER TRIGGER trg_CheckStaffManager
ON staffs
AFTER INSERT, UPDATE
AS
BEGIN
    SET NOCOUNT ON;

    -- 1. Không cho phép nhân viên tự quản lý chính mình
    IF EXISTS (
        SELECT 1
        FROM inserted
        WHERE manager_id IS NOT NULL
          AND manager_id = staff_id
    )
    BEGIN
        RAISERROR (N'Lỗi: Nhân viên không thể tự làm người quản lý của chính mình!', 16, 1);
        ROLLBACK TRANSACTION;
        RETURN;
    END

    -- 2. (Tùy chọn) Không cho phép chọn người đã nghỉ việc làm quản lý
    IF EXISTS (
        SELECT 1
        FROM inserted i
        JOIN staffs m ON i.manager_id = m.staff_id
        WHERE m.is_active = 0
    )
    BEGIN
        RAISERROR (N'Lỗi: Không thể chọn nhân viên đã nghỉ việc làm người quản lý!', 16, 1);
        ROLLBACK TRANSACTION;
        RETURN;
    END
END;
GO