-- 1. Ngăn xóa danh mục đang có sản phẩm
CREATE OR ALTER TRIGGER dbo.trg_prevent_delete_product_type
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
        THROW 50003, N'Không thể xóa danh mục đang có sản phẩm!', 1;
    END;

    DELETE FROM product_types
    WHERE product_type_id IN (
        SELECT product_type_id FROM deleted
    );
END;
GO