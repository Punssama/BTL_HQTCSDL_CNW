CREATE TABLE products (
    product_id BIGINT IDENTITY(1,1) PRIMARY KEY,
    product_type_id INT NOT NULL FOREIGN KEY REFERENCES product_types(product_type_id),
    product_name NVARCHAR(200) NOT NULL,
    stock INT NOT NULL DEFAULT 0,
    price DECIMAL(18,2) NOT NULL,
    is_active BIT DEFAULT 1
);

