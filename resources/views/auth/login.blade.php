<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Đăng nhập — Mini Ecommerce</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-950 text-slate-900 min-h-screen flex items-center justify-center p-4">
    <main class="w-full max-w-5xl bg-white rounded-2xl shadow-2xl border border-slate-200 overflow-hidden grid grid-cols-1 lg:grid-cols-12">
        <!-- Left: Login Form -->
        <section class="lg:col-span-6 p-6 sm:p-8 flex flex-col justify-between">
            <div>
                <div class="flex items-center gap-3 mb-6">
                    <div class="w-10 h-10 rounded-xl bg-indigo-600 flex items-center justify-center text-white shrink-0">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-xl font-bold text-slate-900">Mini Ecommerce</h1>
                        <p class="text-xs text-slate-500">Đăng nhập bằng tài khoản ứng dụng (Session: username &amp; role)</p>
                    </div>
                </div>

                @if (session('success'))
                    <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs text-emerald-800">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div role="alert" class="mb-4 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs text-rose-800">
                        {{ session('error') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div role="alert" class="mb-4 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-xs text-amber-900">
                        <ul class="list-disc pl-4 space-y-0.5">
                            @foreach ($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('auth.login.post') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label for="login-input" class="block text-sm font-medium text-slate-700 mb-1">Tên đăng nhập hoặc Email *</label>
                        <input id="login-input" type="text" name="login" value="{{ old('login') }}" required autofocus
                            placeholder="VD: khachhang1, sales, admin..."
                            class="w-full min-h-[44px] rounded-xl border border-slate-300 px-3.5 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 outline-none">
                    </div>

                    <div>
                        <label for="password-input" class="block text-sm font-medium text-slate-700 mb-1">Mật khẩu *</label>
                        <input id="password-input" type="password" name="password" required
                            placeholder="Nhập mật khẩu..."
                            class="w-full min-h-[44px] rounded-xl border border-slate-300 px-3.5 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 outline-none">
                    </div>

                    <button type="submit"
                        class="w-full min-h-[46px] rounded-xl bg-indigo-600 text-white text-sm font-semibold hover:bg-indigo-700 transition-colors cursor-pointer">
                        Đăng nhập
                    </button>
                </form>

                <div class="mt-5 pt-5 border-t border-slate-200 flex flex-wrap items-center justify-between gap-2 text-xs">
                    <span class="text-slate-600">
                        Chưa có tài khoản mua hàng?
                        <a href="{{ route('auth.register') }}" class="font-semibold text-indigo-600 hover:text-indigo-700">Tạo tài khoản ngay →</a>
                    </span>
                    <a href="{{ route('shop.index') }}" class="font-medium text-slate-500 hover:text-slate-800">Xem cửa hàng</a>
                </div>
            </div>

            <p class="mt-6 text-[11px] text-slate-400">
                Xác thực qua bảng <code>dbo.users</code> (bcrypt hash) · Phân quyền hoàn toàn ở tầng ứng dụng.
            </p>
        </section>

        <!-- Right: Demo Accounts Quick-Fill -->
        <aside class="lg:col-span-6 bg-slate-900 text-slate-100 p-6 sm:p-8 flex flex-col justify-between">
            <div>
                <h2 class="text-base font-bold text-white">Tài khoản mẫu kiểm thử nhanh</h2>
                <p class="text-xs text-slate-400 mt-1">
                    Bấm vào một tài khoản bên dưới để điền sẵn vào form đăng nhập (mật khẩu mặc định: <code class="text-indigo-300">123456</code>).
                </p>

                @php
                    $demoAccounts = [
                        ['user' => 'khachhang1', 'role' => 'customer', 'title' => 'Khách hàng (Mua sắm Web)', 'desc' => 'Vào giao diện Storefront /shop, giỏ hàng & đơn hàng cá nhân', 'color' => 'border-sky-500/40 bg-sky-950/40 hover:border-sky-400'],
                        ['user' => 'sales', 'role' => 'sales', 'title' => 'Nhân viên Bán hàng (POS)', 'desc' => 'Vào quầy bán hàng /orders/pos, quản lý đơn & khách hàng', 'color' => 'border-emerald-500/40 bg-emerald-950/40 hover:border-emerald-400'],
                        ['user' => 'admin', 'role' => 'admin', 'title' => 'Quản trị hệ thống (Admin)', 'desc' => 'Toàn quyền quản trị, báo cáo, tài khoản dbo.users, nhân sự & kho', 'color' => 'border-indigo-500/40 bg-indigo-950/40 hover:border-indigo-400'],
                        ['user' => 'warehouse', 'role' => 'warehouse', 'title' => 'Nhân viên Kho', 'desc' => 'Quản lý sản phẩm, danh mục, NCC & phiếu nhập hàng', 'color' => 'border-amber-500/40 bg-amber-950/40 hover:border-amber-400'],
                        ['user' => 'delivery', 'role' => 'delivery', 'title' => 'Nhân viên Giao hàng', 'desc' => 'Xem đơn giao, cập nhật vận đơn & chốt thanh toán COD', 'color' => 'border-purple-500/40 bg-purple-950/40 hover:border-purple-400'],
                    ];
                @endphp

                <div class="mt-4 grid grid-cols-1 sm:grid-cols-2 gap-3">
                    @foreach ($demoAccounts as $acc)
                        <button type="button"
                            onclick="fillDemoAccount('{{ $acc['user'] }}', '123456')"
                            class="text-left rounded-xl border p-3.5 transition-all cursor-pointer {{ $acc['color'] }}">
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-semibold text-xs text-white">{{ $acc['title'] }}</span>
                                <span class="font-mono text-[10px] px-1.5 py-0.5 rounded bg-slate-800 text-slate-200">{{ $acc['role'] }}</span>
                            </div>
                            <div class="font-mono text-xs text-indigo-300 mt-1">{{ $acc['user'] }} / 123456</div>
                            <p class="text-[11px] text-slate-400 mt-1 leading-snug">{{ $acc['desc'] }}</p>
                        </button>
                    @endforeach
                </div>
            </div>

            <div class="mt-6 rounded-xl bg-slate-800/70 border border-slate-700 p-3.5 text-xs text-slate-300">
                <strong class="text-white">Cơ chế phân quyền mới:</strong>
                Sau khi đăng nhập, Laravel lưu <code>session('username')</code> và <code>session('role')</code>. Middleware <code>CheckRoleAccess</code> kiểm tra quyền trực tiếp theo ứng dụng, không dùng SQL Server Login/Role.
            </div>
        </aside>
    </main>

    <script>
        function fillDemoAccount(username, password) {
            document.getElementById('login-input').value = username;
            document.getElementById('password-input').value = password;
            document.getElementById('login-input').focus();
        }
    </script>
</body>
</html>
