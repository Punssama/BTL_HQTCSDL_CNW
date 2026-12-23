USE [ecomm_mini];
GO

-- 1. Bổ sung chỉ mục cho các khóa ngoại
IF NOT EXISTS (SELECT 1 FROM sys.indexes WHERE name = N'IX_payments_order_id' AND object_id = OBJECT_ID(N'dbo.payments'))
    CREATE INDEX IX_payments_order_id ON dbo.payments (order_id);
GO

IF NOT EXISTS (SELECT 1 FROM sys.indexes WHERE name = N'IX_shipments_order_id' AND object_id = OBJECT_ID(N'dbo.shipments'))
    CREATE INDEX IX_shipments_order_id ON dbo.shipments (order_id);
GO

IF NOT EXISTS (SELECT 1 FROM sys.indexes WHERE name = N'IX_shipments_staff_id' AND object_id = OBJECT_ID(N'dbo.shipments'))
    CREATE INDEX IX_shipments_staff_id ON dbo.shipments (staff_id);
GO

-- 2. Cập nhật View (đơn giản hóa, bỏ view cũ)
DROP VIEW IF EXISTS dbo.vw_payment_shipment_summary;
DROP VIEW IF EXISTS dbo.vw_delivery_queue;
GO

-- Xem thông tin thanh toán kèm thông tin đơn hàng
CREATE OR ALTER VIEW dbo.vw_payment_details
AS
SELECT
    p.payment_id,
    p.order_id,
    o.order_date,
    o.order_address,
    p.method,
    p.status,
    p.amount,
    p.paid_at,
    p.txn_ref,
    p.created_at
FROM dbo.payments p
JOIN dbo.orders o
    ON p.order_id = o.order_id;
GO

-- Xem thông tin vận đơn kèm đơn hàng và nhân viên giao hàng
CREATE OR ALTER VIEW dbo.vw_shipment_details
AS
SELECT
    s.shipment_id,
    s.order_id,
    o.order_date,
    o.order_address,
    s.staff_id,
    st.staff_name,
    s.status,
    s.shipped_at,
    s.description
FROM dbo.shipments s
JOIN dbo.orders o
    ON s.order_id = o.order_id
LEFT JOIN dbo.staffs st
    ON s.staff_id = st.staff_id;
GO

-- 3. Cập nhật Stored Procedure (đặt tên sp_<bảng>_<hành_động>, có kiểm tra đầu vào)
DROP PROCEDURE IF EXISTS dbo.sp_record_payment;
DROP PROCEDURE IF EXISTS dbo.sp_assign_shipment;
GO

-- Thêm giao dịch thanh toán mới
CREATE OR ALTER PROCEDURE dbo.sp_payment_create
    @order_id          BIGINT,
    @method            VARCHAR(30) = 'COD',
    @status            VARCHAR(30) = 'pending',
    @amount            DECIMAL(18,2),
    @txn_ref           VARCHAR(100) = NULL,
    @credit_card_last4 CHAR(4) = NULL
AS
BEGIN
    SET NOCOUNT ON;

    IF NOT EXISTS (SELECT 1 FROM dbo.orders WHERE order_id = @order_id)
        THROW 50011, N'Đơn hàng không tồn tại!', 1;

    IF @amount <= 0
        THROW 50012, N'Số tiền thanh toán phải lớn hơn 0!', 1;

    INSERT INTO dbo.payments (order_id, method, status, amount, paid_at, txn_ref, credit_card_last4)
    VALUES (
        @order_id,
        @method,
        @status,
        @amount,
        CASE WHEN @status = 'paid' THEN SYSDATETIME() ELSE NULL END,
        @txn_ref,
        @credit_card_last4
    );
END;
GO

-- Tạo vận đơn và phân công nhân viên giao hàng
CREATE OR ALTER PROCEDURE dbo.sp_shipment_create
    @order_id    BIGINT,
    @staff_id    BIGINT = NULL,
    @description NVARCHAR(255) = NULL
AS
BEGIN
    SET NOCOUNT ON;

    IF NOT EXISTS (SELECT 1 FROM dbo.orders WHERE order_id = @order_id)
        THROW 50013, N'Đơn hàng không tồn tại!', 1;

    IF @staff_id IS NOT NULL AND NOT EXISTS (SELECT 1 FROM dbo.staffs WHERE staff_id = @staff_id)
        THROW 50014, N'Nhân viên giao hàng không tồn tại!', 1;

    INSERT INTO dbo.shipments (order_id, staff_id, status, shipped_at, description)
    VALUES (@order_id, @staff_id, 'shipping', SYSDATETIME(), @description);
END;
GO

-- Cập nhật trạng thái vận đơn
CREATE OR ALTER PROCEDURE dbo.sp_shipment_update_status
    @shipment_id BIGINT,
    @status      VARCHAR(30),
    @description NVARCHAR(255) = NULL
AS
BEGIN
    SET NOCOUNT ON;

    IF NOT EXISTS (SELECT 1 FROM dbo.shipments WHERE shipment_id = @shipment_id)
        THROW 50015, N'Vận đơn không tồn tại!', 1;

    UPDATE dbo.shipments
    SET status      = @status,
        description = ISNULL(@description, description)
    WHERE shipment_id = @shipment_id;
END;
GO

-- 4. Cập nhật Function
DROP FUNCTION IF EXISTS dbo.fn_get_shipments_by_staff;
GO

-- Tính tổng số tiền đã thanh toán (paid) của một đơn hàng
CREATE OR ALTER FUNCTION dbo.fn_total_paid_by_order (@order_id BIGINT)
RETURNS DECIMAL(18,2)
AS
BEGIN
    DECLARE @total DECIMAL(18,2);

    SELECT @total = SUM(amount)
    FROM dbo.payments
    WHERE order_id = @order_id
      AND status = 'paid';

    RETURN ISNULL(@total, 0);
END;
GO

-- Đếm số lượng vận đơn của một nhân viên giao hàng
CREATE OR ALTER FUNCTION dbo.fn_count_shipments_by_staff (@staff_id BIGINT)
RETURNS INT
AS
BEGIN
    DECLARE @total INT;

    SELECT @total = COUNT(*)
    FROM dbo.shipments
    WHERE staff_id = @staff_id;

    RETURN ISNULL(@total, 0);
END;
GO

-- 5. Cập nhật Trigger (bổ sung TRIGGER_NESTLEVEL tránh đệ quy)
DROP TRIGGER IF EXISTS dbo.trg_payments_audit_status;
DROP TRIGGER IF EXISTS dbo.trg_shipments_audit_status;
GO

-- Tự điền paid_at khi paid & chặn chuyển ngược từ paid về pending/failed
CREATE OR ALTER TRIGGER dbo.trg_payments_check_status
ON dbo.payments
AFTER INSERT, UPDATE
AS
BEGIN
    SET NOCOUNT ON;
    IF TRIGGER_NESTLEVEL() > 1 RETURN;

    IF EXISTS (
        SELECT 1
        FROM deleted d
        JOIN inserted i ON i.payment_id = d.payment_id
        WHERE d.status = 'paid' AND i.status IN ('pending', 'failed')
    )
        THROW 50021, N'Không thể chuyển thanh toán đã hoàn tất (paid) về pending hoặc failed!', 1;

    UPDATE p
    SET p.paid_at = SYSDATETIME()
    FROM dbo.payments p
    JOIN inserted i ON i.payment_id = p.payment_id
    WHERE i.status = 'paid' AND p.paid_at IS NULL;
END;
GO

-- Tự điền shipped_at & chặn vận đơn đã kết thúc quay lại shipping
CREATE OR ALTER TRIGGER dbo.trg_shipments_check_status
ON dbo.shipments
AFTER INSERT, UPDATE
AS
BEGIN
    SET NOCOUNT ON;
    IF TRIGGER_NESTLEVEL() > 1 RETURN;

    IF EXISTS (
        SELECT 1
        FROM deleted d
        JOIN inserted i ON i.shipment_id = d.shipment_id
        WHERE d.status IN ('delivered', 'returned', 'cancelled') AND i.status = 'shipping'
    )
        THROW 50022, N'Không thể chuyển vận đơn đã kết thúc quay lại trạng thái shipping!', 1;

    UPDATE s
    SET s.shipped_at = SYSDATETIME()
    FROM dbo.shipments s
    JOIN inserted i ON i.shipment_id = s.shipment_id
    WHERE i.status IN ('shipping', 'delivered') AND s.shipped_at IS NULL;
END;
GO

-- 6. Cập nhật Transaction xác nhận giao hàng COD thành công & chốt thanh toán
CREATE OR ALTER PROCEDURE dbo.sp_complete_cod_delivery
    @shipment_id BIGINT,
    @description NVARCHAR(255) = N'Giao hàng COD thành công'
AS
BEGIN
    SET NOCOUNT ON;
    SET XACT_ABORT ON;

    BEGIN TRY
        BEGIN TRANSACTION;

        DECLARE @order_id BIGINT;
        DECLARE @ship_status VARCHAR(30);

        -- Bước 1: Kiểm tra vận đơn tồn tại và đang ở trạng thái shipping
        SELECT @order_id = order_id, @ship_status = status
        FROM dbo.shipments
        WHERE shipment_id = @shipment_id;

        IF @order_id IS NULL
            THROW 50031, N'Vận đơn không tồn tại.', 1;

        IF @ship_status <> 'shipping'
            THROW 50032, N'Chỉ xác nhận được vận đơn đang ở trạng thái shipping.', 1;

        -- Bước 2: Cập nhật vận đơn sang delivered
        UPDATE dbo.shipments
        SET status      = 'delivered',
            shipped_at  = ISNULL(shipped_at, SYSDATETIME()),
            description = @description
        WHERE shipment_id = @shipment_id;

        -- Bước 3: Cập nhật thanh toán COD đang pending của đơn hàng sang paid
        UPDATE dbo.payments
        SET status  = 'paid',
            paid_at = SYSDATETIME()
        WHERE order_id = @order_id
          AND method = 'COD'
          AND status = 'pending';

        IF @@ROWCOUNT = 0
            THROW 50033, N'Không tìm thấy thanh toán COD đang pending cho đơn hàng này.', 1;

        COMMIT TRANSACTION;
    END TRY
    BEGIN CATCH
        IF @@TRANCOUNT > 0
            ROLLBACK TRANSACTION;

        THROW;
    END CATCH
END;
GO

-- 7. Cập nhật phân quyền cho 6 role theo đối tượng mới
GRANT SELECT ON dbo.vw_payment_details TO role_admin;
GRANT SELECT ON dbo.vw_shipment_details TO role_admin;
GRANT EXECUTE ON dbo.sp_payment_create TO role_admin;
GRANT EXECUTE ON dbo.sp_shipment_create TO role_admin;
GRANT EXECUTE ON dbo.sp_shipment_update_status TO role_admin;
GRANT EXECUTE ON dbo.sp_complete_cod_delivery TO role_admin;
GRANT EXECUTE ON dbo.fn_total_paid_by_order TO role_admin;
GRANT EXECUTE ON dbo.fn_count_shipments_by_staff TO role_admin;

GRANT SELECT ON dbo.vw_payment_details TO role_sales;
GRANT SELECT ON dbo.vw_shipment_details TO role_sales;
GRANT EXECUTE ON dbo.sp_payment_create TO role_sales;
GRANT EXECUTE ON dbo.fn_total_paid_by_order TO role_sales;

GRANT SELECT ON dbo.vw_shipment_details TO role_delivery;
GRANT EXECUTE ON dbo.sp_shipment_create TO role_delivery;
GRANT EXECUTE ON dbo.sp_shipment_update_status TO role_delivery;
GRANT EXECUTE ON dbo.sp_complete_cod_delivery TO role_delivery;
GRANT EXECUTE ON dbo.fn_count_shipments_by_staff TO role_delivery;

GRANT SELECT ON dbo.vw_payment_details TO role_auditor;
GRANT SELECT ON dbo.vw_shipment_details TO role_auditor;
GRANT EXECUTE ON dbo.fn_total_paid_by_order TO role_auditor;
GRANT EXECUTE ON dbo.fn_count_shipments_by_staff TO role_auditor;
GO

-- 8. Ghi nhận lịch sử migration
IF NOT EXISTS (SELECT 1 FROM dbo.schema_migrations WHERE version = 'mphong_008')
    INSERT INTO dbo.schema_migrations (version, description)
    VALUES ('mphong_008', N'Add indexes and standardize views, procedures, functions, triggers, transaction');
GO
