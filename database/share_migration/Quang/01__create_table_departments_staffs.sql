CREATE TABLE departments (
    department_id BIGINT IDENTITY(1,1) PRIMARY KEY,
    department_name VARCHAR(255) NOT NULL
);
GO

CREATE TABLE staffs (
    staff_id BIGINT IDENTITY(1,1) PRIMARY KEY,
    staff_name NVARCHAR(250) NOT NULL,
    department_id BIGINT NOT NULL FOREIGN KEY REFERENCES departments(deparment_id),
    manager_id BIGINT NOT NULL,
    is_active BIT DEFAULT 1
);
Go

