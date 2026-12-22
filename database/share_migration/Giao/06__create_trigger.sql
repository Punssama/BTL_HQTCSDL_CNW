
-- 1. Ghi nhận lịch sử thay đổi giá sản phẩm

CREATE TABLE product_price_logs (
    log_id BIGINT IDENTITY(1,1) PRIMARY KEY,
    product_id BIGINT NOT NULL,
    old_price DECIMAL(18,2),
    new_price DECIMAL(18,2),
    changed_at DATETIME2 DEFAULT SYSDATETIME()
);
GO


CREATE OR ALTER TRIGGER trg_log_product_price
ON products
AFTER UPDATE
AS
BEGIN
    INSERT INTO product_price_logs
        (product_id, old_price, new_price)
    SELECT
        i.product_id,
        d.price,
        i.price
    FROM inserted i
    JOIN deleted d
        ON i.product_id = d.product_id
    WHERE i.price <> d.price;
END;
GO


-- 2. Không cho xóa danh mục đang có sản phẩm

CREATE OR ALTER TRIGGER trg_prevent_delete_product_type
ON product_types
INSTEAD OF DELETE
AS
BEGIN
    IF EXISTS (
        SELECT 1
        FROM products p
        JOIN deleted d
            ON p.product_type_id = d.product_type_id
    )
    BEGIN
        THROW 50001, N'Không thể xóa danh mục đang có sản phẩm!', 1;
    END;

    DELETE FROM product_types
    WHERE product_type_id IN (
        SELECT product_type_id FROM deleted
    );
END;
GO
