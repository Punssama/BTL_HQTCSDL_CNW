CREATE TABLE products (
    product_id BIGINT IDENTITY(1,1)
        CONSTRAINT PK_products PRIMARY KEY,
    product_code VARCHAR(50) NOT NULL UNIQUE,
    product_type_id BIGINT NOT NULL,
    product_name NVARCHAR(200) NOT NULL,
    stock INT NOT NULL DEFAULT 0,
    price DECIMAL(18,2) NOT NULL,
    is_active BIT NOT NULL DEFAULT 1,

    CONSTRAINT FK_products_product_types
        FOREIGN KEY (product_type_id)
        REFERENCES product_types(product_type_id),

    CONSTRAINT CK_products_stock
        CHECK (stock >= 0),

    CONSTRAINT CK_products_price
        CHECK (price >= 0)
);
GO

-- Tạo chỉ mục cho khóa ngoại
CREATE INDEX IX_products_product_type_id
ON products(product_type_id);
GO
