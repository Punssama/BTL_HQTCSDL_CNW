CREATE TABLE product_types (
    product_type_id INT IDENTITY(1,1) PRIMARY KEY,
    product_type_code VARCHAR(50) NOT NULL UNIQUE,
    product_type NVARCHAR(150) NOT NULL
);
GO
