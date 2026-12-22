USE [ecomm_mini];
GO

-- Bảng Số điện thoại (liên kết với customers, suppliers và để sẵn staff_id)
IF OBJECT_ID(N'dbo.phone_numbers', N'U') IS NULL
CREATE TABLE dbo.phone_numbers (
    phone_number_id BIGINT IDENTITY(1,1) PRIMARY KEY,
    phone           VARCHAR(20) NOT NULL,
    staff_id        BIGINT      NULL,
    customer_id     BIGINT      NULL,
    supplier_id     BIGINT      NULL,

    CONSTRAINT FK_phone_customer FOREIGN KEY (customer_id) REFERENCES dbo.customers(customer_id),
    CONSTRAINT FK_phone_supplier FOREIGN KEY (supplier_id) REFERENCES dbo.suppliers(supplier_id)
);
GO

IF NOT EXISTS (SELECT 1 FROM dbo.schema_migrations WHERE version = 'nam_002')
    INSERT INTO dbo.schema_migrations (version, description)
    VALUES ('nam_002', N'Create phone_numbers table');
GO