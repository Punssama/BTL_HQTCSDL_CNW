<?php

namespace App\Http\Controllers;

use App\Services\RbacPolicy;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RbacController extends Controller
{
    public function index(Request $request)
    {
        $modules = config('rbac.modules', []);
        $roles = RbacPolicy::roles();

        $userCounts = DB::table('users')
            ->where('is_active', 1)
            ->select('user_role', DB::raw('COUNT(*) AS total'))
            ->groupBy('user_role')
            ->pluck('total', 'user_role')
            ->all();

        $testResults = $request->session()->get('rbac_test_results', []);

        return view('rbac.index', compact('modules', 'roles', 'userCounts', 'testResults'));
    }

    /**
     * Kiểm thử phân quyền tầng ứng dụng (Application-level RBAC) bằng RbacPolicy.
     * Không sử dụng phân quyền CSDL (SQL Server GRANT/DENY/EXECUTE AS USER).
     */
    public function runPolicyTests()
    {
        $cases = [
            ['id' => 1, 'role' => 'customer', 'module' => 'shop', 'action' => 'create', 'desc' => 'Khách hàng đặt mua hàng trên Storefront (/shop)', 'expected' => 'ALLOW'],
            ['id' => 2, 'role' => 'customer', 'module' => 'orders', 'action' => 'read', 'desc' => 'Khách hàng truy cập quản lý Đơn hàng nội bộ (/orders)', 'expected' => 'DENY'],
            ['id' => 3, 'role' => 'customer', 'module' => 'users', 'action' => 'read', 'desc' => 'Khách hàng truy cập Quản lý tài khoản (/users)', 'expected' => 'DENY'],
            ['id' => 4, 'role' => 'admin', 'module' => 'users', 'action' => 'delete', 'desc' => 'Admin khóa tài khoản người dùng (/users)', 'expected' => 'ALLOW'],
            ['id' => 5, 'role' => 'admin', 'module' => 'reports', 'action' => 'read', 'desc' => 'Admin xem Báo cáo tổng hợp (/reports)', 'expected' => 'ALLOW'],
            ['id' => 6, 'role' => 'sales', 'module' => 'orders', 'action' => 'create', 'desc' => 'Nhân viên bán hàng tạo đơn tại quầy POS (/orders/pos)', 'expected' => 'ALLOW'],
            ['id' => 7, 'role' => 'sales', 'module' => 'orders', 'action' => 'delete', 'desc' => 'Nhân viên bán hàng xóa đơn hàng (Bị chặn DELETE)', 'expected' => 'DENY'],
            ['id' => 8, 'role' => 'warehouse', 'module' => 'purchases', 'action' => 'create', 'desc' => 'Nhân viên kho tạo phiếu nhập hàng (/purchases)', 'expected' => 'ALLOW'],
            ['id' => 9, 'role' => 'warehouse', 'module' => 'ps', 'action' => 'read', 'desc' => 'Nhân viên kho xem Thanh toán & Vận đơn (/payments-shipments)', 'expected' => 'DENY'],
            ['id' => 10, 'role' => 'delivery', 'module' => 'ps', 'action' => 'delete', 'desc' => 'Nhân viên giao hàng xóa vận đơn / thanh toán (Bị chặn)', 'expected' => 'DENY'],
        ];

        $results = [];
        foreach ($cases as $c) {
            $allowed = RbacPolicy::can($c['role'], $c['module'], $c['action']);
            $actual = $allowed ? 'ALLOW' : 'DENY';

            $results[] = [
                'id' => $c['id'],
                'role' => $c['role'],
                'role_label' => RbacPolicy::roleInfo($c['role'])['short'] ?? $c['role'],
                'module' => $c['module'],
                'action' => strtoupper($c['action']),
                'desc' => $c['desc'],
                'expected' => $c['expected'],
                'actual' => $actual,
                'passed' => $actual === $c['expected'],
            ];
        }

        return redirect()->route('rbac.index')
            ->with('rbac_test_results', $results)
            ->with('success', 'Đã chạy xong 10 kịch bản kiểm thử Phân quyền Ứng dụng (RbacPolicy) cho 5 vai trò!');
    }
}
