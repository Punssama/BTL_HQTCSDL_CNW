<?php

namespace App\Http\Middleware;

use App\Services\RbacPolicy;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;

class CheckRoleAccess
{
    public function handle(Request $request, Closure $next): Response
    {
        $roles = RbacPolicy::roles();
        $username = $request->session()->get('username');
        $roleKey = $request->session()->get('role');

        $isAuthenticated = is_string($username) && $username !== '' && is_string($roleKey) && isset($roles[$roleKey]);

        $authSession = $isAuthenticated ? [
            'user_id' => $request->session()->get('auth_user_id'),
            'username' => $username,
            'role' => $roleKey,
            'full_name' => $request->session()->get('full_name', $username),
            'email' => $request->session()->get('email', ''),
            'logged_in_at' => $request->session()->get('logged_in_at'),
            'session_id' => $request->session()->getId(),
        ] : null;

        $activeRole = $isAuthenticated ? $roles[$roleKey] : null;

        // Chia sẻ thông tin phiên session & phân quyền ứng dụng tới mọi Blade view
        View::share('authSession', $authSession);
        View::share('activeRole', $activeRole);
        View::share('allRoles', $roles);

        $routeName = (string) optional($request->route())->getName();

        // Các route công khai: đăng nhập, đăng ký, đăng xuất, xem danh sách sản phẩm cửa hàng
        $publicRoutes = [
            'auth.login',
            'auth.login.post',
            'auth.register',
            'auth.register.post',
            'auth.logout',
            'shop.index',
        ];

        if ($routeName === '' || in_array($routeName, $publicRoutes, true)) {
            return $next($request);
        }

        // Chưa đăng nhập -> yêu cầu đăng nhập để tạo phiên session (username + role)
        if (! $isAuthenticated) {
            return redirect()->route('auth.login')->with(
                'error',
                'Vui lòng đăng nhập để tiếp tục. Hệ thống quản lý phiên bằng Session (username & role).'
            );
        }

        // Xác định phân hệ (module) từ tiền tố tên route
        $module = explode('.', $routeName)[0];
        $action = RbacPolicy::actionFromMethod($request->method());

        // Trường hợp đặc biệt: nút chạy bài test kiểm thử phân quyền ứng dụng (POST rbac.test)
        if ($routeName === 'rbac.test') {
            $action = 'read';
        }

        if (! RbacPolicy::can($roleKey, $module, $action)) {
            $moduleLabel = config("rbac.modules.{$module}", $module);
            $actionLabels = [
                'read' => 'Xem',
                'create' => 'Thêm / Tạo mới',
                'update' => 'Cập nhật',
                'delete' => 'Xóa',
            ];
            $actionLabel = $actionLabels[$action] ?? $action;

            $message = "Truy cập bị từ chối bởi Phân quyền Ứng dụng! Tài khoản \"{$username}\" (vai trò: {$activeRole['label']} / {$roleKey}) không có quyền [{$actionLabel}] trên phân hệ [{$moduleLabel}].";

            if ($request->isMethod('GET')) {
                return redirect()->route(RbacPolicy::homeRoute($roleKey))->with('error', $message);
            }

            return back()->with('error', $message);
        }

        return $next($request);
    }
}
