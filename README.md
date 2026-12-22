---
Tên dự án: Hệ thống thương mại điện tử thu nhỏ
Ngày tạo: 21/12/2026
Lớp: 66KTPM2
CSDL: SQL Server
Ngôn ngữ dự án: PHP
---

# Bài tập lớn Hệ quản trị cơ sở dữ liệu

## Tên dự án: Hệ thống thương mại điện tử thu nhỏ (Mini Ecommerce)

### Thành viên dự án

- Đặng Huy Phong (Trưởng nhóm)
- Nguyễn Việt Quang
- Trần Đức Phú
- Đinh Tiến Giao
- Hoàng Bảo Nam
- Hoàng Minh Phong

## Yêu cầu môi trường

- **Git**
- **Docker** và **Docker Compose**
- **PHP** có cài driver kết nối SQL Server (`pdo_sqlsrv` hoặc `sqlsrv`) kèm Microsoft ODBC Driver 17/18
- Công cụ quản trị CSDL (DBeaver, DataGrip, SSMS, Azure Data Studio hoặc `sqlcmd`)

## Hướng dẫn chạy dự án

1. **Clone repository**

    ```bash
    git clone [https://github.com/Punssama/BTL_HQTCSDL_CNW](https://github.com/Punssama/BTL_HQTCSDL_CNW)
    cd BTL_HQTCSDL_CNW
    ```

2. **Khởi động SQL Server bằng Docker Compose**

    ```bash
    docker compose up -d
    ```

    Kiểm tra container đang chạy:

    ```bash
    docker compose ps
    ```

3. **Thông tin kết nối SQL Server (local mặc định)**

    | Thông số         | Giá trị                                             |
    | :--------------- | :-------------------------------------------------- |
    | Host             | `127.0.0.1`                                         |
    | Port             | `1433`                                              |
    | Database         | `ecomm_mini`                                            |
    | User             | `sa`                                                |
    | Password         | `Minh020099#`                                       |
    | Encryption / SSL | Bật `TrustServerCertificate=true` khi kết nối local |

    > Lưu ý: Thông tin trên chỉ dùng cho môi trường bài tập lớn chạy local. Nếu tự đổi mật khẩu hoặc port bằng file `.env`, không đẩy file `.env` lên Git.

4. **Khởi tạo CSDL và chạy migration**
    - Chạy file khởi tạo để tạo database `ecomm_mini` và bảng theo dõi `dbo.schema_migrations`:
        ```bash
        sqlcmd -S 127.0.0.1,1433 -U sa -P "Minh020099#" -C -i database/migrations/share_migration/01__init.sql
        ```
        _(Hoặc mở file `database/migrations/share_migration/01__init.sql` bằng DBeaver / DataGrip / SSMS và chạy trực tiếp.)_
    - Kiểm tra trạng thái migration:
        ```sql
        SELECT * FROM app_db.dbo.schema_migrations;
        ```
    - Tiếp tục chạy các file `.sql` trong thư mục migration của các thành viên theo đúng thứ tự phụ thuộc khóa ngoại (nếu có).

5. **Kết nối từ PHP (`pdo_sqlsrv`)**
    ```php
    $dsn = "sqlsrv:Server=127.0.0.1,1433;Database=ecomm_mini;Encrypt=true;TrustServerCertificate=true";
    $pdo = new PDO($dsn, "sa", "Minh020099#");
    ```
6. Hoặc sửa trong .env của Laravel
    ```.env
     DB_CONNECTION=sqlsrv
     DB_HOST=127.0.0.1
     DB_PORT=1433
     DB_DATABASE=ecomm_mini
     DB_USERNAME=sa
     DB_PASSWORD="Minh020099#"
     DB_ENCRYPT=yes
     DB_TRUST_SERVER_CERTIFICATE=true
    ```

## Quy định dự án

- **Quản lý schema bằng Git & Pull Request:** Mọi thay đổi bảng/cột/khóa ngoại đều phải viết thành file `.sql` và mở Pull Request để nhóm duyệt (không bấm sửa tay trên DB rồi bỏ qua Git).
- **Cấu trúc thư mục cá nhân:** Luôn tạo file SQL mới trong thư mục mang tên mình theo định dạng `số_thứ_tự__mục_đích.sql` (có đuôi `.sql`).
    > Ví dụ: `database/migrations/Phong/01__create_table_order.sql`
- **Thứ tự phụ thuộc khóa ngoại:** Nếu bảng của bạn tham chiếu khóa ngoại tới bảng của thành viên khác, hãy ghi rõ thứ tự file cần chạy trong mô tả Pull Request.
- **Không sửa migration đã merge:** Không chỉnh sửa trực tiếp `01__init.sql` hay các file `.sql` đã gộp vào nhánh chính; khi cần thêm/sửa/xóa cột hoặc bảng, hãy tạo một file migration mới.
- **Không đẩy file dump cá nhân đè lên repo:** Chỉ thêm các file migration riêng lẻ, không export toàn bộ database từ máy cá nhân để commit lên Git.
- **Kiểm tra trước khi push:** Test kỹ dữ liệu và chức năng trên máy local trước khi đẩy code; tuyệt đối không tự ý sửa các module không được phân công.

## Quy ước Commit

Cú pháp: `<type>(<scope>): <mô tả ngắn>`

| Tag        | Mục đích                                  | Ví dụ                                     |
| :--------- | :---------------------------------------- | :---------------------------------------- |
| `feat`     | Thêm tính năng hoặc bảng/migration mới    | `feat(db): add 01__create_table_order`    |
| `fix`      | Sửa lỗi code hoặc câu lệnh SQL            | `fix(db): fix foreign key order table`    |
| `chore`    | Cấu hình Docker, môi trường, việc phụ trợ | `chore(docker): add mssql compose file`   |
| `docs`     | Cập nhật tài liệu, README                 | `docs: update local setup guide`          |
| `refactor` | Tái cấu trúc code không đổi nghiệp vụ     | `refactor(order): split validation logic` |
| `style`    | Định dạng lại code, thụt lề               | `style: format php files`                 |
| `perf`     | Tối ưu truy vấn, index                    | `perf(sql): add index on orders`          |
| `test`     | Thêm hoặc sửa test                        | `test(auth): add login test cases`        |

## Lệnh Docker hữu ích

```bash
docker compose logs -f mssql   # Xem log SQL Server
docker compose down            # Dừng container (giữ nguyên dữ liệu)
docker compose down -v         # Dừng và xóa sạch volume dữ liệu (cẩn thận)
```
