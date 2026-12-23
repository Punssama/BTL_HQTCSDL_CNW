USE [ecomm_mini];
GO

CREATE TABLE purchase_receipts (
    purchase_receipt_id BIGINT IDENTITY(1,1) PRIMARY KEY,
    supplier_id BIGINT NOT NULL FOREIGN KEY REFERENCES suppliers(supplier_id),
    staff_id BIGINT NOT NULL FOREIGN KEY REFERENCES staffs(staff_id),
    purchase_date DATE NOT NULL
);
GO

CREATE TABLE purchase_details (
    purchase_receipt_id BIGINT NOT NULL,
    product_id BIGINT NOT NULL,
    quantity INT NOT NULL DEFAULT 0 CHECK (quantity >= 0),
    price DECIMAL(18,2) NOT NULL CHECK (price >= 0),
    PRIMARY KEY (purchase_receipt_id, product_id),
    FOREIGN KEY (purchase_receipt_id) REFERENCES purchase_receipts(purchase_receipt_id),
    FOREIGN KEY (product_id) REFERENCES products(product_id)
);
GO
