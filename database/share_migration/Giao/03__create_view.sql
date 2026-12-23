CREATE OR ALTER VIEW dbo.vw_product_details
AS
SELECT
    p.product_id,
    p.product_code,
    p.product_name,
    pt.product_type,
    p.stock,
    p.price,
    p.is_active
FROM products p
JOIN product_types pt
    ON p.product_type_id = pt.product_type_id;
GO