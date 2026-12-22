CREATE TABLE purchase_receipts (
    purchase_receipt_id BIGINT IDENTITY(1,1) PRIMARY KEY,
    supplier_id BIGINT NOT NULL FOREIGN KEY REFERENCES suppliers(supplier_id),
    staff_id BIGINT NOT NULL FOREIGN KEY REFERENCES staffs(staff_id),
    purchase_date DATE NOT NULL
);
GO
