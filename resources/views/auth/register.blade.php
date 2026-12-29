<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Đăng ký tài khoản — Mini Ecommerce</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-950 text-slate-900 min-h-screen flex items-center justify-center p-4">
    <main class="w-full max-w-xl bg-white rounded-2xl shadow-2xl border border-slate-200 overflow-hidden">
        <div class="bg-slate-900 text-white px-6 py-5 flex items-center justify-between gap-4">
            <div>
                <h1 class="text-lg font-bold">Tạo tài khoản Khách hàng</h1>
                <p class="text-xs text-slate-400 mt-0.5">Đăng ký để mua sắm trực tuyến &amp; theo dõi đơn hàng trên Mini Ecommerce</p>
            </div>
            <a href="{{ route('auth.login') }}" class="text-xs font-medium text-indigo-300 hover:text-white whitespace-nowrap">← Đăng nhập</a>
        </div>

        <div class="p-6 sm:p-8">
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

            <form action="{{ route('auth.register.post') }}" method="POST" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="reg-fullname" class="block text-sm font-medium text-slate-700 mb-1">Họ và tên *</label>
                        <input id="reg-fullname" type="text" name="full_name" value="{{ old('full_name') }}" required autofocus
                            placeholder="Nguyễn Văn A"
                            class="w-full min-h-[42px] rounded-xl border border-slate-300 px-3.5 text-sm">
                    </div>
                    <div>
                        <label for="reg-username" class="block text-sm font-medium text-slate-700 mb-1">Tên đăng nhập *</label>
                        <input id="reg-username" type="text" name="user_name" value="{{ old('user_name') }}" required
                            placeholder="nguyenvana"
                            class="w-full min-h-[42px] rounded-xl border border-slate-300 px-3.5 text-sm font-mono">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="reg-email" class="block text-sm font-medium text-slate-700 mb-1">Email *</label>
                        <input id="reg-email" type="email" name="email" value="{{ old('email') }}" required
                            placeholder="nguyenvana@gmail.com"
                            class="w-full min-h-[42px] rounded-xl border border-slate-300 px-3.5 text-sm">
                    </div>
                    <div>
                        <label for="reg-phone" class="block text-sm font-medium text-slate-700 mb-1">Số điện thoại</label>
                        <input id="reg-phone" type="text" name="phone" value="{{ old('phone') }}"
                            placeholder="0912345678"
                            class="w-full min-h-[42px] rounded-xl border border-slate-300 px-3.5 text-sm">
                    </div>
                </div>

                <div>
                    <label for="reg-address" class="block text-sm font-medium text-slate-700 mb-1">Địa chỉ giao hàng mặc định *</label>
                    <input id="reg-address" type="text" name="address" value="{{ old('address') }}" required
                        placeholder="Số nhà, đường, quận/huyện, tỉnh/thành phố"
                        class="w-full min-h-[42px] rounded-xl border border-slate-300 px-3.5 text-sm">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="reg-password" class="block text-sm font-medium text-slate-700 mb-1">Mật khẩu *</label>
                        <input id="reg-password" type="password" name="password" required minlength="6"
                            placeholder="Tối thiểu 6 ký tự"
                            class="w-full min-h-[42px] rounded-xl border border-slate-300 px-3.5 text-sm">
                    </div>
                    <div>
                        <label for="reg-password-confirm" class="block text-sm font-medium text-slate-700 mb-1">Nhập lại mật khẩu *</label>
                        <input id="reg-password-confirm" type="password" name="password_confirmation" required minlength="6"
                            placeholder="Nhập lại mật khẩu"
                            class="w-full min-h-[42px] rounded-xl border border-slate-300 px-3.5 text-sm">
                    </div>
                </div>

                <div class="rounded-xl bg-sky-50 border border-sky-200 px-3.5 py-2.5 text-xs text-sky-900">
                    Tài khoản mới được lưu vào bảng <code>dbo.users</code> (vai trò <code>customer</code>, <code>is_active = 1</code>) kèm hồ sơ <code>dbo.customers</code> và tự động đăng nhập vào phiên Session.
                </div>

                <button type="submit"
                    class="w-full min-h-[46px] rounded-xl bg-indigo-600 text-white text-sm font-semibold hover:bg-indigo-700 transition-colors cursor-pointer">
                    Tạo tài khoản &amp; Bắt đầu mua sắm
                </button>
            </form>
        </div>
    </main>
</body>
</html>
