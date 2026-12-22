CREATE VIEW vw_StaffWithDepartment
As
Select 
	s.staff_id,
	s.staff_name,
	s.department_id,
	d.department_name,
	s.manager_id,
	s.is_active
From staffs s
join departments d 
	On s.department_id = d.deparment_id

--Lenh kiem tra
Select * From vw_StaffWithDepartment;