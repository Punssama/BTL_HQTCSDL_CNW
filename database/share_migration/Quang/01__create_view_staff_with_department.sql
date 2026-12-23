USE [ecomm_mini];
GO

-- View: Xem thông tin nhân viên kèm phòng ban và quản lý
CREATE OR ALTER VIEW dbo.vw_StaffDepartmentInfo
AS
SELECT
    s.staff_id,
    s.staff_name,
    d.department_id,
    d.department_name,
    s.manager_id,
    ISNULL(m.staff_name, N'Không có') AS manager_name,
    CASE WHEN s.is_active = 1 THEN N'Đang làm việc' ELSE N'Đã nghỉ việc' END AS status_text
FROM dbo.staffs s
INNER JOIN dbo.departments d ON s.department_id = d.department_id
LEFT JOIN dbo.staffs m ON s.manager_id = m.staff_id;
GO

IF NOT EXISTS (SELECT 1 FROM dbo.schema_migrations WHERE version = 'quang_001')
    INSERT INTO dbo.schema_migrations (version, description)
    VALUES ('quang_001', N'Create view vw_StaffDepartmentInfo');
GO
