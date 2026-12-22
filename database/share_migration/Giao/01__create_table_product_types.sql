CREATE TABLE product_types (
    product_type_id BIGINT IDENTITY(1,1)
        CONSTRAINT PK_product_types PRIMARY KEY,
        
    product_type NVARCHAR(150)
        NOT NULL
);
GO