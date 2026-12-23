USE [ecomm_mini];
GO

-- Trigger: Ngăn xóa danh mục đang có sản phẩm
CREATE OR ALTER TRIGGER dbo.trg_prevent_delete_product_type
ON dbo.product_types
INSTEAD OF DELETE
AS
BEGIN
    SET NOCOUNT ON;

    IF EXISTS (
        SELECT 1
        FROM dbo.products p
        INNER JOIN deleted d ON p.product_type_id = d.product_type_id
    )
        THROW 50003, N'Không thể xóa danh mục đang có sản phẩm.', 1;

    DELETE FROM dbo.product_types
    WHERE product_type_id IN (SELECT product_type_id FROM deleted);
END;
GO

IF NOT EXISTS (SELECT 1 FROM dbo.schema_migrations WHERE version = 'giao_004')
    INSERT INTO dbo.schema_migrations (version, description)
    VALUES ('giao_004', N'Create trigger trg_prevent_delete_product_type');
GO
