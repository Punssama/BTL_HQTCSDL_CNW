USE [ecomm_mini];
GO

-- View: Xem sản phẩm kèm tên danh mục
CREATE OR ALTER VIEW dbo.vw_product_details
AS
SELECT
    p.product_id,
    p.product_name,
    pt.product_type,
    p.stock,
    p.price,
    p.is_active
FROM dbo.products p
INNER JOIN dbo.product_types pt ON p.product_type_id = pt.product_type_id;
GO

IF NOT EXISTS (SELECT 1 FROM dbo.schema_migrations WHERE version = 'giao_001')
    INSERT INTO dbo.schema_migrations (version, description)
    VALUES ('giao_001', N'Create view vw_product_details');
GO
