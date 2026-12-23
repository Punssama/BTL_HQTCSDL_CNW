USE [ecomm_mini];
GO

-- Dữ liệu mẫu (chỉ chèn nếu bảng chưa có dữ liệu)
IF NOT EXISTS (SELECT 1 FROM dbo.customers)
    INSERT INTO dbo.customers (customer_name, customer_address)
    VALUES
        (N'Nguyễn Minh Anh', N'175 Tây Sơn, Hà Nội'),
        (N'Trần Quốc Bảo',   N'28 Nguyễn Trãi, Hà Nội'),
        (N'Lê Thu Hà',       N'120 Cầu Giấy, Hà Nội');

IF NOT EXISTS (SELECT 1 FROM dbo.suppliers)
    INSERT INTO dbo.suppliers (supplier_name)
    VALUES
        (N'Công ty Công nghệ Việt Phát'),
        (N'Tổng kho Phụ kiện Miền Bắc');

IF NOT EXISTS (SELECT 1 FROM dbo.phone_numbers)
    INSERT INTO dbo.phone_numbers (phone, customer_id, supplier_id)
    VALUES
        ('0912345678', 1, NULL),
        ('0912000999', 1, NULL),
        ('0987654321', 2, NULL),
        ('02438556677', NULL, 1);
GO

IF NOT EXISTS (SELECT 1 FROM dbo.schema_migrations WHERE version = 'nam_006')
    INSERT INTO dbo.schema_migrations (version, description)
    VALUES ('nam_006', N'Seed sample data for customers, suppliers, and phone_numbers');
GO
