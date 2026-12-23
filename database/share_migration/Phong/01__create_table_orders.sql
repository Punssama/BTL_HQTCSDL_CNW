USE ecomm_mini
CREATE TABLE orders (
    order_id BIGINT IDENTITY (1, 1) PRIMARY KEY,
    customer_id BIGINT NOT NULL,
    staff_id BIGINT NOT NULL,
    order_address NVARCHAR (255) NOT NULL,
    order_date DATETIME2 DEFAULT CURRENT_TIMESTAMP
)
--thêm quan hệ
ALTER TABLE orders ADD CONSTRAINT Fk_orders_staffs FOREIGN KEY (staff_id) REFERENCES staffs(staff_id)
ALTER TABLE orders ADD CONSTRAINT Fk_orders_customers FOREIGN KEY (customer_id) REFERENCES dbo.customers(customer_id)

CREATE TABLE order_detail
(
    order_id BIGINT FOREIGN KEY REFERENCES orders(order_id),
    prod_id INT  FOREIGN KEY REFERENCES products(product_id) ON DELETE CASCADE ,
    quantity INT NOT NULL CHECK (quantity >= 0),
    price decimal(18,2) NOT NULL CHECK (price >= 0)
)

