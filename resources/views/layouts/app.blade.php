<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Mini Ecommerce') — HQTCSDL</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-900 antialiased min-h-screen">
    <div id="sidebar-backdrop" class="fixed inset-0 z-30 bg-slate-900/40 hidden lg:hidden" aria-hidden="true"></div>

    @php
        $currentRole = $activeRole ?? config('rbac.roles.admin');
        $currentRoleKey = $authSession['role'] ?? $currentRole['key'];
    @endphp

    <div class="flex min-h-screen">
        <!-- Sidebar (fixed) -->
        <aside id="app-sidebar"
            class="fixed inset-y-0 left-0 z-40 h-screen w-72 bg-slate-900 text-slate-200 flex flex-col transition-transform duration-200 -translate-x-full lg:translate-x-0">
            <div class="h-16 px-5 flex items-center gap-3 border-b border-slate-800">
                <div class="w-9 h-9 rounded-lg bg-indigo-500 flex items-center justify-center text-white shrink-0">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                </div>
                <div class="min-w-0">
                    <div class="font-semibold text-white text-sm leading-tight truncate">Mini Ecommerce</div>
                    <div class="text-xs text-slate-400 truncate">App RBAC · Session Auth</div>
                </div>
            </div>

            <nav aria-label="Điều hướng chính" class="flex-1 p-3 space-y-1 overflow-y-auto">
                @php
                    $navItems = [
                        ['route' => 'dashboard', 'module' => 'dashboard', 'label' => 'Tổng quan', 'tag' => 'KPI', 'icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6'],
                        ['route' => 'orders.pos', 'module' => 'orders', 'action' => 'create', 'label' => 'Bán hàng (NV POS)', 'tag' => 'POS', 'icon' => 'M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z'],
                        ['route' => 'reports.index', 'module' => 'reports', 'label' => 'Báo cáo tổng hợp', 'tag' => 'Admin', 'icon' => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z'],
                        ['route' => 'cs.index', 'module' => 'cs', 'label' => 'Khách hàng & NCC', 'tag' => 'Nam', 'icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z'],
                        ['route' => 'hr.index', 'module' => 'hr', 'label' => 'Phòng ban & Nhân sự', 'tag' => 'Quang', 'icon' => 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4'],
                        ['route' => 'products.index', 'module' => 'products', 'label' => 'Danh mục & Sản phẩm', 'tag' => 'Giao', 'icon' => 'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4'],
                        ['route' => 'orders.index', 'module' => 'orders', 'label' => 'Đơn hàng', 'tag' => 'Phong', 'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01'],
                        ['route' => 'purchases.index', 'module' => 'purchases', 'label' => 'Phiếu nhập hàng', 'tag' => 'Phú', 'icon' => 'M8 4H6a2 2 0 00-2 2v12a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-2m-4-1v8m0 0l3-3m-3 3L9 8m-5 5h2.586a1 1 0 01.707.293l2.414 2.414a1 1 0 00.707.293h3.172a1 1 0 00.707-.293l2.414-2.414a1 1 0 01.707-.293H20'],
                        ['route' => 'ps.index', 'module' => 'ps', 'label' => 'Thanh toán & Vận đơn', 'tag' => 'MPhong', 'icon' => 'M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0'],
                        ['route' => 'users.index', 'module' => 'users', 'label' => 'Tài khoản (Users)', 'tag' => 'Admin', 'icon' => 'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z'],
                        ['route' => 'rbac.index', 'module' => 'rbac', 'label' => 'Phân quyền & Session', 'tag' => 'App', 'icon' => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z'],
                    ];
                @endphp

                @foreach ($navItems as $item)
                    @php
                        $active = request()->routeIs($item['route']);
                        $requiredAction = $item['action'] ?? 'read';
                        $allowed = \App\Services\RbacPolicy::can($currentRoleKey, $item['module'], $requiredAction);
                    @endphp
                    <a href="{{ route($item['route']) }}"
                       @if ($active) aria-current="page" @endif
                       class="flex items-center justify-between gap-2 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors {{ $active ? 'bg-indigo-600 text-white shadow-sm' : ($allowed ? 'text-slate-300 hover:bg-slate-800 hover:text-white' : 'text-slate-500 hover:bg-slate-800/60') }}">
                        <span class="flex items-center gap-3 min-w-0">
                            <svg class="w-5 h-5 shrink-0 {{ $active ? 'text-white' : ($allowed ? 'text-slate-400' : 'text-slate-600') }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="{{ $item['icon'] }}" />
                            </svg>
                            <span class="truncate">{{ $item['label'] }}</span>
                        </span>
                        @if (!$allowed)
                            <span title="Vai trò hiện tại không có quyền" class="text-[11px] px-1.5 py-0.5 rounded bg-rose-950/70 text-rose-300 whitespace-nowrap">Khóa</span>
                        @else
                            <span class="text-[11px] px-1.5 py-0.5 rounded whitespace-nowrap {{ $active ? 'bg-indigo-500 text-indigo-50' : 'bg-slate-800 text-slate-400' }}">
                                {{ $item['tag'] }}
                            </span>
                        @endif
                    </a>
                @endforeach

                @if (\App\Services\RbacPolicy::can($currentRoleKey, 'shop', 'read'))
                    <div class="pt-2 mt-2 border-t border-slate-800">
                        <a href="{{ route('shop.index') }}"
                           class="flex items-center justify-between gap-2 px-3 py-2 rounded-lg text-xs font-medium text-sky-300 hover:bg-slate-800">
                            <span>Cửa hàng (Giao diện Khách)</span>
                            <span>↗</span>
                        </a>
                    </div>
                @endif
            </nav>

            <!-- Active Session Card in Sidebar -->
            <div class="p-4 border-t border-slate-800 text-xs space-y-2">
                <div class="flex items-center justify-between">
                    <span class="text-slate-400">Phiên Session hiện tại</span>
                    <a href="{{ route('rbac.index') }}" class="text-indigo-400 hover:text-indigo-300 font-medium">Chi tiết</a>
                </div>
                <div class="rounded-lg bg-slate-800/80 p-2.5 space-y-0.5">
                    <div class="font-semibold text-white truncate">{{ $authSession['full_name'] ?? 'Chưa đăng nhập' }}</div>
                    <div class="text-[11px] text-indigo-300 font-mono truncate">user: {{ $authSession['username'] ?? '—' }} · role: {{ $currentRoleKey }}</div>
                </div>
                <div class="flex items-center gap-2 text-slate-500 pt-1">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 shrink-0" aria-hidden="true"></span>
                    <span class="truncate">DB: <strong class="text-slate-300">ecomm_mini</strong> (App RBAC)</span>
                </div>
            </div>
        </aside>

        <!-- Main content -->
        <div class="flex-1 flex flex-col min-w-0 lg:pl-72">
            <header class="h-16 bg-white border-b border-slate-200 px-4 lg:px-8 flex items-center justify-between gap-3 sticky top-0 z-20">
                <div class="flex items-center gap-3 min-w-0">
                    <button id="mobile-menu-btn" type="button" aria-label="Mở menu điều hướng" aria-expanded="false"
                        class="lg:hidden inline-flex items-center justify-center w-10 h-10 rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-100 cursor-pointer">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                    <h1 class="text-base sm:text-lg font-bold text-slate-900 truncate">@yield('header', 'Tổng quan')</h1>
                </div>

                <!-- Session Identity & Logout -->
                <div class="flex items-center gap-2.5">
                    @if ($authSession)
                        <div class="hidden sm:flex items-center gap-2 px-3 py-1.5 rounded-xl bg-slate-100 border border-slate-200 text-xs">
                            <span class="font-mono font-semibold text-slate-900">{{ $authSession['username'] }}</span>
                            <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold border whitespace-nowrap {{ $currentRole['badge'] }}">
                                {{ $currentRole['short'] }} ({{ $currentRoleKey }})
                            </span>
                        </div>
                        <form action="{{ route('auth.logout') }}" method="POST">
                            @csrf
                            <button type="submit"
                                class="min-h-[38px] px-3.5 rounded-lg bg-slate-900 text-white text-xs font-medium hover:bg-slate-800 cursor-pointer whitespace-nowrap">
                                Đăng xuất
                            </button>
                        </form>
                    @else
                        <a href="{{ route('auth.login') }}" class="min-h-[38px] px-3.5 inline-flex items-center rounded-lg bg-indigo-600 text-white text-xs font-medium hover:bg-indigo-700">
                            Đăng nhập
                        </a>
                    @endif
                </div>
            </header>

            <main class="flex-1 p-4 lg:p-8 max-w-7xl w-full mx-auto space-y-6">
                @if (!($currentRole['can_write'] ?? true))
                    <div class="rounded-xl border border-amber-200 bg-amber-50 px-4 py-2.5 text-xs text-amber-900 flex items-center justify-between gap-2">
                        <span>Bạn đang đăng nhập ở chế độ <strong>Chỉ đọc (role: {{ $currentRoleKey }})</strong> — phân quyền tầng ứng dụng sẽ chặn mọi thao tác Thêm / Sửa / Xóa.</span>
                        <a href="{{ route('rbac.index') }}" class="font-semibold text-amber-800 underline whitespace-nowrap">Xem ma trận quyền</a>
                    </div>
                @endif

                <!-- Flash Messages -->
                <div aria-live="polite">
                    @if (session('success'))
                        <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800 flex items-start gap-3">
                            <svg class="w-5 h-5 text-emerald-600 shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span>{{ session('success') }}</span>
                        </div>
                    @endif

                    @if (session('error'))
                        <div role="alert" class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800 flex items-start gap-3">
                            <svg class="w-5 h-5 text-rose-600 shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <div>
                                <strong class="font-semibold">Phản hồi hệ thống:</strong>
                                <span>{{ session('error') }}</span>
                            </div>
                        </div>
                    @endif

                    @if ($errors->any())
                        <div role="alert" class="rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-900">
                            <p class="font-semibold mb-1">Vui lòng kiểm tra lại dữ liệu nhập:</p>
                            <ul class="list-disc pl-5 space-y-0.5">
                                @foreach ($errors->all() as $err)
                                    <li>{{ $err }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
