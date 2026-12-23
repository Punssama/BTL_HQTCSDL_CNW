CREATE OR ALTER VIEW vw_StaffDepartmentInfo
AS
SELECT 
    s.staff_id,
    s.staff_name,
    d.department_id,
    d.department_name,
    s.manager_id,
    ISNULL(m.staff_name, N'Không có') AS manager_name,
    CASE 
        WHEN s.is_active = 1 THEN N'Đang làm việc'
        ELSE N'Đã nghỉ việc'
    END AS status_text
FROM staffs s
JOIN departments d ON s.department_id = d.department_id
LEFT JOIN staffs m ON s.manager_id = m.staff_id;
GO

--Chay Thu
SELECT * FROM vw_StaffDepartmentInfo