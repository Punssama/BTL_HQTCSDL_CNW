IF DB_ID(N'ecomm_mini') IS NULL
BEGIN
    CREATE DATABASE [ecomm_mini]
    COLLATE Vietnamese_CI_AS;
END;
GO

USE [ecomm_mini];
GO

-- 0. Bảng theo dõi lịch sử migration
IF OBJECT_ID(N'dbo.schema_migrations', N'U') IS NULL
CREATE TABLE dbo.schema_migrations (
    version     VARCHAR(50)   NOT NULL PRIMARY KEY,
    description NVARCHAR(255) NOT NULL,
    applied_at  DATETIME2     NOT NULL DEFAULT SYSDATETIME()
);
GO

-- ==========================================================
-- 1. PHÒNG BAN & NHÂN VIÊN (Quang)
-- ==========================================================
IF OBJECT_ID(N'dbo.departments', N'U') IS NULL
CREATE TABLE dbo.departments (
    department_id   BIGINT IDENTITY(1,1) PRIMARY KEY,
    department_name NVARCHAR(255) NOT NULL
);
GO

IF OBJECT_ID(N'dbo.staffs', N'U') IS NULL
CREATE TABLE dbo.staffs (
    staff_id      BIGINT IDENTITY(1,1) PRIMARY KEY,
    staff_name    NVARCHAR(250) NOT NULL,
    department_id BIGINT        NOT NULL,
    manager_id    BIGINT        NULL,
    is_active     BIT           NOT NULL DEFAULT 1,

    CONSTRAINT FK_staffs_departments FOREIGN KEY (department_id) REFERENCES dbo.departments(department_id),
    CONSTRAINT FK_staffs_manager     FOREIGN KEY (manager_id)    REFERENCES dbo.staffs(staff_id)
);
GO

-- ==========================================================
-- 2. KHÁCH HÀNG, NHÀ CUNG CẤP & SỐ ĐIỆN THOẠI (Nam)
-- ==========================================================
IF OBJECT_ID(N'dbo.customers', N'U') IS NULL
CREATE TABLE dbo.customers (
    customer_id      BIGINT IDENTITY(1,1) PRIMARY KEY,
    user_id          BIGINT        NULL,
    customer_name    NVARCHAR(150) NOT NULL,
    customer_address NVARCHAR(255) NOT NULL,
    is_active        BIT           NOT NULL DEFAULT 1
);
GO

IF OBJECT_ID(N'dbo.suppliers', N'U') IS NULL
CREATE TABLE dbo.suppliers (
    supplier_id   BIGINT IDENTITY(1,1) PRIMARY KEY,
    supplier_name NVARCHAR(150) NOT NULL,
    is_active     BIT           NOT NULL DEFAULT 1
);
GO

IF OBJECT_ID(N'dbo.phone_numbers', N'U') IS NULL
CREATE TABLE dbo.phone_numbers (
    phone_number_id BIGINT IDENTITY(1,1) PRIMARY KEY,
    phone           VARCHAR(20) NOT NULL,
    staff_id        BIGINT      NULL,
    customer_id     BIGINT      NULL,
    supplier_id     BIGINT      NULL,

    CONSTRAINT FK_phone_staff    FOREIGN KEY (staff_id)    REFERENCES dbo.staffs(staff_id),
    CONSTRAINT FK_phone_customer FOREIGN KEY (customer_id) REFERENCES dbo.customers(customer_id),
    CONSTRAINT FK_phone_supplier FOREIGN KEY (supplier_id) REFERENCES dbo.suppliers(supplier_id)
);
GO

-- ==========================================================
-- 3. DANH MỤC & SẢN PHẨM (Giao)
-- ==========================================================
IF OBJECT_ID(N'dbo.product_types', N'U') IS NULL
CREATE TABLE dbo.product_types (
    product_type_id BIGINT IDENTITY(1,1) PRIMARY KEY,
    product_type    NVARCHAR(150) NOT NULL
);
GO

IF OBJECT_ID(N'dbo.products', N'U') IS NULL
CREATE TABLE dbo.products (
    product_id      BIGINT IDENTITY(1,1) PRIMARY KEY,
    product_type_id BIGINT        NOT NULL,
    product_name    NVARCHAR(200) NOT NULL,
    stock           INT           NOT NULL DEFAULT 0 CHECK (stock >= 0),
    price           DECIMAL(18,2) NOT NULL CHECK (price >= 0),
    is_active       BIT           NOT NULL DEFAULT 1,

    CONSTRAINT FK_products_product_types FOREIGN KEY (product_type_id) REFERENCES dbo.product_types(product_type_id)
);
GO

-- ==========================================================
-- 4. ĐƠN HÀNG & CHI TIẾT ĐƠN HÀNG (Phong)
-- ==========================================================
IF OBJECT_ID(N'dbo.orders', N'U') IS NULL
CREATE TABLE dbo.orders (
    order_id      BIGINT IDENTITY(1,1) PRIMARY KEY,
    customer_id   BIGINT        NOT NULL,
    staff_id      BIGINT        NOT NULL,
    order_address NVARCHAR(255) NOT NULL,
    order_date    DATETIME2(0)  NOT NULL DEFAULT SYSDATETIME(),

    CONSTRAINT FK_orders_customers FOREIGN KEY (customer_id) REFERENCES dbo.customers(customer_id),
    CONSTRAINT FK_orders_staffs    FOREIGN KEY (staff_id)    REFERENCES dbo.staffs(staff_id)
);
GO

IF OBJECT_ID(N'dbo.order_details', N'U') IS NULL
CREATE TABLE dbo.order_details (
    order_id   BIGINT        NOT NULL,
    product_id BIGINT        NOT NULL,
    quantity   INT           NOT NULL CHECK (quantity > 0),
    price      DECIMAL(18,2) NOT NULL CHECK (price >= 0),

    PRIMARY KEY (order_id, product_id),
    CONSTRAINT FK_order_details_orders   FOREIGN KEY (order_id)   REFERENCES dbo.orders(order_id) ON DELETE CASCADE,
    CONSTRAINT FK_order_details_products FOREIGN KEY (product_id) REFERENCES dbo.products(product_id)
);
GO

-- ==========================================================
-- 5. PHIẾU NHẬP HÀNG & CHI TIẾT PHIẾU NHẬP (Phú)
-- ==========================================================
IF OBJECT_ID(N'dbo.purchase_receipts', N'U') IS NULL
CREATE TABLE dbo.purchase_receipts (
    purchase_receipt_id BIGINT IDENTITY(1,1) PRIMARY KEY,
    supplier_id         BIGINT NOT NULL,
    staff_id            BIGINT NOT NULL,
    purchase_date       DATE   NOT NULL DEFAULT CAST(SYSDATETIME() AS DATE),

    CONSTRAINT FK_purchase_receipts_suppliers FOREIGN KEY (supplier_id) REFERENCES dbo.suppliers(supplier_id),
    CONSTRAINT FK_purchase_receipts_staffs    FOREIGN KEY (staff_id)    REFERENCES dbo.staffs(staff_id)
);
GO

IF OBJECT_ID(N'dbo.purchase_details', N'U') IS NULL
CREATE TABLE dbo.purchase_details (
    purchase_receipt_id BIGINT        NOT NULL,
    product_id          BIGINT        NOT NULL,
    quantity            INT           NOT NULL CHECK (quantity > 0),
    price               DECIMAL(18,2) NOT NULL CHECK (price >= 0),

    PRIMARY KEY (purchase_receipt_id, product_id),
    CONSTRAINT FK_purchase_details_receipts FOREIGN KEY (purchase_receipt_id) REFERENCES dbo.purchase_receipts(purchase_receipt_id) ON DELETE CASCADE,
    CONSTRAINT FK_purchase_details_products FOREIGN KEY (product_id)          REFERENCES dbo.products(product_id)
);
GO

-- ==========================================================
-- 6. THANH TOÁN & VẬN CHUYỂN (MPhong)
-- ==========================================================
IF OBJECT_ID(N'dbo.payments', N'U') IS NULL
CREATE TABLE dbo.payments (
    payment_id        BIGINT IDENTITY(1,1) PRIMARY KEY,
    order_id          BIGINT        NOT NULL,
    method            VARCHAR(30)   NOT NULL DEFAULT 'COD'     CHECK (method IN ('COD', 'credit_card', 'online_banking')),
    status            VARCHAR(30)   NOT NULL DEFAULT 'pending' CHECK (status IN ('pending', 'paid', 'failed', 'refunded')),
    amount            DECIMAL(18,2) NOT NULL CHECK (amount > 0),
    paid_at           DATETIME2(0)  NULL,
    txn_ref           VARCHAR(100)  NULL,
    credit_card_last4 CHAR(4)       NULL,
    created_at        DATETIME2(0)  NOT NULL DEFAULT SYSDATETIME(),

    CONSTRAINT FK_payments_orders FOREIGN KEY (order_id) REFERENCES dbo.orders(order_id)
);
GO

IF OBJECT_ID(N'dbo.shipments', N'U') IS NULL
CREATE TABLE dbo.shipments (
    shipment_id BIGINT IDENTITY(1,1) PRIMARY KEY,
    order_id    BIGINT        NOT NULL,
    staff_id    BIGINT        NULL,
    status      VARCHAR(30)   NOT NULL DEFAULT 'shipping' CHECK (status IN ('shipping', 'delivered', 'returned', 'cancelled')),
    shipped_at  DATETIME2(0)  NULL,
    description NVARCHAR(255) NULL,

    CONSTRAINT FK_shipments_orders FOREIGN KEY (order_id) REFERENCES dbo.orders(order_id),
    CONSTRAINT FK_shipments_staffs FOREIGN KEY (staff_id) REFERENCES dbo.staffs(staff_id)
);
GO

-- ==========================================================
-- 7. NGƯỜI DÙNG ỨNG DỤNG (Application-level Auth & RBAC)
-- ==========================================================
IF OBJECT_ID(N'dbo.users', N'U') IS NULL
CREATE TABLE dbo.users (
    user_id            BIGINT IDENTITY(1,1) PRIMARY KEY,
    user_name          VARCHAR(100)  NOT NULL,
    user_password_hash VARCHAR(255)  NOT NULL,
    full_name          NVARCHAR(150) NOT NULL,
    email              VARCHAR(150)  NOT NULL,
    user_role          VARCHAR(50)   NOT NULL DEFAULT 'customer',
    is_active          BIT           NOT NULL DEFAULT 1,

    CONSTRAINT UQ_users_name  UNIQUE (user_name),
    CONSTRAINT UQ_users_email UNIQUE (email),
    CONSTRAINT CK_users_role  CHECK (user_role IN ('customer', 'admin', 'sales', 'warehouse', 'delivery'))
);
GO

IF NOT EXISTS (SELECT 1 FROM sys.foreign_keys WHERE name = N'FK_customers_users')
    ALTER TABLE dbo.customers
        ADD CONSTRAINT FK_customers_users FOREIGN KEY (user_id) REFERENCES dbo.users(user_id);
GO

-- Ghi lịch sử migration khởi tạo toàn bộ CSDL
IF NOT EXISTS (SELECT 1 FROM dbo.schema_migrations WHERE version = '001')
    INSERT INTO dbo.schema_migrations (version, description)
    VALUES ('001', N'Init database ecomm_mini, schema_migrations and all 14 tables');
GO
