<?php

namespace App\Http\Controllers;

use Illuminate\Database\QueryException;

abstract class Controller
{
    /**
     * Trích xuất thông báo lỗi thân thiện (tiếng Việt) từ SQL Server QueryException.
     */
    protected function sqlErrorMessage(QueryException $e): string
    {
        $raw = $e->errorInfo[2] ?? $e->getMessage();

        // Lọc bỏ tiền tố [Microsoft][ODBC Driver XX for SQL Server][SQL Server]
        $cleaned = preg_replace('/^(\[[^\]]+\])+/', '', (string) $raw);
        // Lọc bỏ phần (Connection: sqlsrv, SQL: ...)
        $cleaned = preg_replace('/\s*\(Connection:.*$/s', '', (string) $cleaned);
        $cleaned = trim((string) $cleaned);

        if (str_contains($cleaned, 'REFERENCE constraint') || str_contains($cleaned, 'FOREIGN KEY')) {
            return 'Không thể thực hiện do ràng buộc khóa ngoại (dữ liệu đang được tham chiếu ở bảng khác).';
        }
        if (str_contains($cleaned, 'PRIMARY KEY') || str_contains($cleaned, 'UNIQUE KEY')) {
            return 'Dữ liệu bị trùng khóa chính hoặc giá trị duy nhất đã tồn tại.';
        }
        if (str_contains($cleaned, 'CHECK constraint')) {
            return 'Dữ liệu vi phạm ràng buộc kiểm tra (CHECK) của CSDL.';
        }

        return $cleaned !== '' ? $cleaned : 'Có lỗi xảy ra khi thao tác với SQL Server.';
    }
}
