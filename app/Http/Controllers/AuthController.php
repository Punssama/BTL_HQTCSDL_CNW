<?php

namespace App\Http\Controllers;

use App\Services\RbacPolicy;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function loginForm(Request $request)
    {
        if ($request->session()->has('username') && $request->session()->has('role')) {
            return redirect()->route(RbacPolicy::homeRoute($request->session()->get('role')));
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'login' => 'required|string|max:150',
            'password' => 'required|string|max:255',
        ], [
            'login.required' => 'Vui lòng nhập tên đăng nhập hoặc email.',
            'password.required' => 'Vui lòng nhập mật khẩu.',
        ]);

        $login = trim($data['login']);

        $user = DB::table('users')
            ->where(function ($q) use ($login) {
                $q->where('user_name', $login)
                    ->orWhere('email', $login);
            })
            ->first();

        if (! $user || ! Hash::check($data['password'], $user->user_password_hash)) {
            return back()
                ->withInput($request->only('login'))
                ->with('error', 'Tên đăng nhập / email hoặc mật khẩu không chính xác.');
        }

        if (! (bool) $user->is_active) {
            return back()
                ->withInput($request->only('login'))
                ->with('error', "Tài khoản \"{$user->user_name}\" hiện đang bị khóa / ngừng hoạt động.");
        }

        $this->establishSession($request, $user);

        $roleInfo = RbacPolicy::roleInfo($user->user_role);
        $roleLabel = $roleInfo['label'] ?? $user->user_role;

        return redirect()
            ->route(RbacPolicy::homeRoute($user->user_role))
            ->with('success', "Đăng nhập thành công! Phiên Session đã lưu: username = {$user->user_name}, role = {$user->user_role} ({$roleLabel}).");
    }

    public function registerForm(Request $request)
    {
        if ($request->session()->has('username') && $request->session()->has('role')) {
            return redirect()->route(RbacPolicy::homeRoute($request->session()->get('role')));
        }

        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'full_name' => 'required|string|max:150',
            'user_name' => ['required', 'string', 'min:3', 'max:100', 'regex:/^[A-Za-z0-9_.-]+$/'],
            'email' => 'required|email|max:150',
            'phone' => 'nullable|string|max:20',
            'address' => 'required|string|max:255',
            'password' => 'required|string|min:6|max:255|confirmed',
        ], [
            'full_name.required' => 'Vui lòng nhập họ và tên.',
            'user_name.required' => 'Vui lòng nhập tên đăng nhập.',
            'user_name.regex' => 'Tên đăng nhập chỉ gồm chữ, số và ký tự _, ., - (không dấu cách).',
            'email.required' => 'Vui lòng nhập email.',
            'email.email' => 'Email không đúng định dạng.',
            'address.required' => 'Vui lòng nhập địa chỉ giao hàng mặc định.',
            'password.required' => 'Vui lòng nhập mật khẩu.',
            'password.min' => 'Mật khẩu phải có ít nhất 6 ký tự.',
            'password.confirmed' => 'Xác nhận mật khẩu không khớp.',
        ]);

        $userName = trim($data['user_name']);
        $email = strtolower(trim($data['email']));

        if (DB::table('users')->where('user_name', $userName)->exists()) {
            return back()->withInput()->with('error', "Tên đăng nhập \"{$userName}\" đã được sử dụng.");
        }

        if (DB::table('users')->where('email', $email)->exists()) {
            return back()->withInput()->with('error', "Email \"{$email}\" đã được đăng ký.");
        }

        try {
            $user = DB::transaction(function () use ($data, $userName, $email) {
                $userId = DB::table('users')->insertGetId([
                    'user_name' => $userName,
                    'user_password_hash' => Hash::make($data['password']),
                    'full_name' => trim($data['full_name']),
                    'email' => $email,
                    'user_role' => 'customer',
                    'is_active' => 1,
                ], 'user_id');

                $customerId = DB::table('customers')->insertGetId([
                    'user_id' => $userId,
                    'customer_name' => trim($data['full_name']),
                    'customer_address' => trim($data['address']),
                    'is_active' => 1,
                ], 'customer_id');

                $phone = trim((string) ($data['phone'] ?? ''));
                if ($phone !== '') {
                    DB::table('phone_numbers')->insert([
                        'phone' => $phone,
                        'customer_id' => $customerId,
                    ]);
                }

                return DB::table('users')->where('user_id', $userId)->first();
            });

            $this->establishSession($request, $user);

            return redirect()
                ->route('shop.index')
                ->with('success', "Đăng ký tài khoản thành công! Xin chào {$user->full_name} (username: {$user->user_name}, role: customer).");
        } catch (QueryException $e) {
            return back()->withInput()->with('error', $this->sqlErrorMessage($e));
        }
    }

    public function logout(Request $request)
    {
        $username = $request->session()->get('username');
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('auth.login')
            ->with('success', $username ? "Đã đăng xuất tài khoản \"{$username}\" và xóa phiên Session." : 'Đã đăng xuất.');
    }

    private function establishSession(Request $request, object $user): void
    {
        $request->session()->regenerate();
        $request->session()->put([
            'auth_user_id' => (int) $user->user_id,
            'username' => (string) $user->user_name,
            'role' => (string) $user->user_role,
            'full_name' => (string) $user->full_name,
            'email' => (string) $user->email,
            'logged_in_at' => now()->format('d/m/Y H:i:s'),
        ]);
    }
}
