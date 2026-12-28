<?php

namespace App\Http\Controllers;

use App\Services\RbacPolicy;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserManagementController extends Controller
{
    public function index(Request $request)
    {
        $roleFilter = $request->query('role', '');
        $showInactive = $request->boolean('inactive');

        $query = DB::table('users')->orderByDesc('user_id');

        if (! $showInactive) {
            $query->where('is_active', 1);
        }
        if ($roleFilter !== '' && isset(RbacPolicy::roles()[$roleFilter])) {
            $query->where('user_role', $roleFilter);
        }

        $users = $query->get();

        return view('users.index', compact('users', 'roleFilter', 'showInactive'));
    }

    public function store(Request $request)
    {
        $validRoles = implode(',', array_keys(RbacPolicy::roles()));

        $data = $request->validate([
            'full_name' => 'required|string|max:150',
            'user_name' => ['required', 'string', 'min:3', 'max:100', 'regex:/^[A-Za-z0-9_.-]+$/'],
            'email' => 'required|email|max:150',
            'password' => 'required|string|min:6|max:255',
            'user_role' => "required|in:{$validRoles}",
            'is_active' => 'required|in:0,1',
        ]);

        try {
            DB::transaction(function () use ($data) {
                $userId = DB::table('users')->insertGetId([
                    'user_name' => trim($data['user_name']),
                    'user_password_hash' => Hash::make($data['password']),
                    'full_name' => trim($data['full_name']),
                    'email' => strtolower(trim($data['email'])),
                    'user_role' => $data['user_role'],
                    'is_active' => (int) $data['is_active'],
                ], 'user_id');

                if ($data['user_role'] === 'customer') {
                    DB::table('customers')->insert([
                        'user_id' => $userId,
                        'customer_name' => trim($data['full_name']),
                        'customer_address' => 'Chưa cập nhật địa chỉ',
                        'is_active' => 1,
                    ]);
                }
            });

            return back()->with('success', "Đã tạo tài khoản \"{$data['user_name']}\" với vai trò {$data['user_role']}.");
        } catch (QueryException $e) {
            return back()->withInput()->with('error', $this->sqlErrorMessage($e));
        }
    }

    public function update(Request $request, int $id)
    {
        $validRoles = implode(',', array_keys(RbacPolicy::roles()));

        $data = $request->validate([
            'full_name' => 'required|string|max:150',
            'email' => 'required|email|max:150',
            'user_role' => "required|in:{$validRoles}",
            'is_active' => 'required|in:0,1',
            'new_password' => 'nullable|string|min:6|max:255',
        ]);

        if ((int) $request->session()->get('auth_user_id') === $id && (int) $data['is_active'] === 0) {
            return back()->with('error', 'Không thể tự khóa tài khoản đang đăng nhập.');
        }

        $payload = [
            'full_name' => trim($data['full_name']),
            'email' => strtolower(trim($data['email'])),
            'user_role' => $data['user_role'],
            'is_active' => (int) $data['is_active'],
        ];

        if (! empty($data['new_password'])) {
            $payload['user_password_hash'] = Hash::make($data['new_password']);
        }

        try {
            DB::table('users')->where('user_id', $id)->update($payload);

            return back()->with('success', "Đã cập nhật tài khoản #{$id}.");
        } catch (QueryException $e) {
            return back()->with('error', $this->sqlErrorMessage($e));
        }
    }

    public function destroy(Request $request, int $id)
    {
        if ((int) $request->session()->get('auth_user_id') === $id) {
            return back()->with('error', 'Không thể tự khóa tài khoản đang đăng nhập.');
        }

        DB::table('users')->where('user_id', $id)->update([
            'is_active' => 0,
        ]);

        return back()->with('success', "Đã vô hiệu hóa (is_active = 0) tài khoản #{$id}.");
    }

    public function restore(int $id)
    {
        DB::table('users')->where('user_id', $id)->update([
            'is_active' => 1,
        ]);

        return back()->with('success', "Đã mở khóa (is_active = 1) tài khoản #{$id}.");
    }
}
