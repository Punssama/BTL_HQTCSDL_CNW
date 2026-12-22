USE [ecomm_mini];
GO

IF OBJECT_ID(N'dbo.payments', N'U') IS NULL
BEGIN
    CREATE TABLE dbo.payments (
        payment_id        BIGINT IDENTITY(1,1) PRIMARY KEY,
        order_id          BIGINT        NOT NULL,
        method            VARCHAR(30)   NOT NULL DEFAULT 'COD' CHECK (method IN ('COD', 'credit_card', 'online_banking')),
        status            VARCHAR(30)   NOT NULL DEFAULT 'pending' CHECK (status IN ('pending', 'paid', 'failed', 'refunded')),
        amount            DECIMAL(18,2) NOT NULL CHECK (amount > 0),
        paid_at           DATETIME2(0)  NULL,
        txn_ref           VARCHAR(100)  NULL,
        credit_card_last4 CHAR(4)       NULL,
        created_at        DATETIME2(0)  NOT NULL DEFAULT SYSDATETIME(),
        CONSTRAINT FK_payments_orders FOREIGN KEY (order_id) REFERENCES dbo.orders (order_id)
    );
END;
GO

IF OBJECT_ID(N'dbo.shipments', N'U') IS NULL
BEGIN
    CREATE TABLE dbo.shipments (
        shipment_id BIGINT IDENTITY(1,1) PRIMARY KEY,
        order_id    BIGINT        NOT NULL,
        staff_id    BIGINT        NULL,
        status      VARCHAR(30)   NOT NULL DEFAULT 'shipping' CHECK (status IN ('shipping', 'delivered', 'returned', 'cancelled')),
        shipped_at  DATETIME2(0)  NULL,
        description NVARCHAR(255) NULL,
        CONSTRAINT FK_shipments_orders FOREIGN KEY (order_id) REFERENCES dbo.orders (order_id),
        CONSTRAINT FK_shipments_staffs FOREIGN KEY (staff_id) REFERENCES dbo.staffs (staff_id)
    );
END;
GO

IF NOT EXISTS (SELECT 1 FROM dbo.schema_migrations WHERE version = 'mphong_001')
    INSERT INTO dbo.schema_migrations (version, description)
    VALUES ('mphong_001', N'Create tables payments and shipments');
GO
